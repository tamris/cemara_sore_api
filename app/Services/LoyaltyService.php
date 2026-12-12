<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerPointHistory;
use App\Models\MemberVoucher;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SpinPrize;
use App\Models\SpinSession;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class LoyaltyService
{
    public const SPIN_SESSION_TTL_MINUTES = 5;
    /**
     * Normalisasi nomor telepon ke format standar (08xxx)
     */
    public static function normalizePhone(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        // Hapus karakter non-digit selain tanda tambah
        $cleaned = preg_replace('/[^0-9+]/', '', trim($phone));

        // Ubah +62 atau 62 menjadi 0
        if (str_starts_with($cleaned, '+62')) {
            $cleaned = '0' . substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '62')) {
            $cleaned = '0' . substr($cleaned, 2);
        }

        return $cleaned;
    }

    /**
     * Dapatkan instance pengaturan cafe
     */
    public static function getSetting(): Setting
    {
        return Setting::first() ?? new Setting([
            'point_enabled' => true,
            'point_spend_per_point' => 25000,
            'point_exchange_rate' => 1000,
            'point_min_redeem' => 10,
            'spin_cost_points' => 10,
            'voucher_expiry_days' => 14,
        ]);
    }

    /**
     * Biaya poin untuk 1x putar Spin Wheel
     */
    public static function getSpinCostPoints(?Setting $setting = null): int
    {
        $setting = $setting ?? self::getSetting();
        return max(1, (int) ($setting->spin_cost_points ?? 10));
    }

    /**
     * Masa berlaku voucher hasil Spin Wheel (hari)
     */
    public static function getVoucherExpiryDays(?Setting $setting = null): int
    {
        $setting = $setting ?? self::getSetting();
        return max(1, (int) ($setting->voucher_expiry_days ?? 14));
    }

    /**
     * Hitung poin yang didapatkan dari subtotal belanja (Flat 1 Poin jika mencapai minimal belanja)
     */
    public static function calculateEarnedPoints(float $subtotal, ?Setting $setting = null): int
    {
        $setting = $setting ?? self::getSetting();

        if (!($setting->point_enabled ?? true)) {
            return 0;
        }

        $minSpend = max(0, (int) ($setting->point_spend_per_point ?? 25000));
        if ($minSpend === 0) {
            return $subtotal > 0 ? 1 : 0;
        }

        return $subtotal >= $minSpend ? 1 : 0;
    }

    /**
     * Hitung nilai rupiah dari sejumlah poin
     */
    public static function calculatePointValue(int $points, ?Setting $setting = null): float
    {
        $setting = $setting ?? self::getSetting();
        $exchangeRate = max(1, (int) ($setting->point_exchange_rate ?? 1000));

        return (float) ($points * $exchangeRate);
    }

    /**
     * Cari atau buat pelanggan baru berdasarkan nomor telepon (Atomic & Race-Condition Safe)
     */
    public static function findOrCreateCustomer(string $phone, ?string $name = null): Customer
    {
        $normalized = self::normalizePhone($phone);
        $customer = Customer::firstOrCreate(
            ['phone' => $normalized],
            [
                'name' => !empty($name) ? trim($name) : 'Pelanggan',
                'points_balance' => 0,
            ]
        );

        // Jangan menimpa nama member lama yang sudah tercatat kecuali masih default/kosong
        if (!empty($name) && (empty($customer->name) || $customer->name === 'Pelanggan')) {
            $customer->update(['name' => trim($name)]);
        }

        return $customer;
    }

    /**
     * Tambahkan poin ke saldo customer dengan pencatatan mutasi (Atomic Row Locking)
     */
    public static function addPoints(
        Customer $customer,
        int $points,
        ?Transaction $transaction = null,
        string $description = 'Poin dari belanja'
    ): CustomerPointHistory {
        return DB::transaction(function () use ($customer, $points, $transaction, $description) {
            $lockedCustomer = Customer::where('id', $customer->id)->lockForUpdate()->first();
            if (!$lockedCustomer) {
                throw new \Exception('Data customer tidak ditemukan.');
            }

            $lockedCustomer->increment('points_balance', $points);
            $lockedCustomer->refresh();
            $customer->points_balance = $lockedCustomer->points_balance;

            return CustomerPointHistory::create([
                'customer_id' => $lockedCustomer->id,
                'transaction_id' => $transaction?->id,
                'type' => 'earn',
                'points' => $points,
                'balance_after' => $lockedCustomer->points_balance,
                'description' => $description,
            ]);
        });
    }

    /**
     * Tukar / gunakan poin customer dengan pencatatan mutasi (Atomic Row Locking)
     */
    public static function redeemPoints(
        Customer $customer,
        int $points,
        ?Transaction $transaction = null,
        string $description = 'Tukar poin untuk potongan belanja'
    ): CustomerPointHistory {
        return DB::transaction(function () use ($customer, $points, $transaction, $description) {
            $lockedCustomer = Customer::where('id', $customer->id)->lockForUpdate()->first();
            if (!$lockedCustomer || $lockedCustomer->points_balance < $points) {
                throw new \Exception('Saldo poin tidak mencukupi.');
            }

            $lockedCustomer->decrement('points_balance', $points);
            $lockedCustomer->refresh();
            $customer->points_balance = $lockedCustomer->points_balance;

            return CustomerPointHistory::create([
                'customer_id' => $lockedCustomer->id,
                'transaction_id' => $transaction?->id,
                'type' => 'redeem',
                'points' => -$points,
                'balance_after' => $lockedCustomer->points_balance,
                'description' => $description,
            ]);
        });
    }

    /**
     * Generate token unik 1x pakai untuk QR klaim struk
     */
    public static function generateClaimToken(): string
    {
        do {
            $token = strtoupper(bin2hex(random_bytes(8))); // 16 karakter acak kriptografis
        } while (Transaction::where('claim_token', $token)->exists());

        return $token;
    }

    /**
     * Dapatkan URL lengkap untuk QR klaim poin struk
     */
    public static function getClaimUrl(string $token): string
    {
        $baseUrl = config('app.customer_url');

        if (empty($baseUrl)) {
            $baseUrl = config('app.url');
        }

        // Jika baseUrl kosong atau masih localhost/127.0.0.1,
        // coba deteksi otomatis host aktif jika request datang dari browser/klien
        $isLocalhost = empty($baseUrl) 
            || str_contains($baseUrl, 'localhost') 
            || str_contains($baseUrl, '127.0.0.1');

        if ($isLocalhost && request()->hasHeader('host')) {
            $currentHost = request()->getHost();
            if (!str_contains($currentHost, 'localhost') && !str_contains($currentHost, '127.0.0.1')) {
                $baseUrl = request()->getSchemeAndHttpHost();
            }
        }

        if (empty($baseUrl)) {
            $baseUrl = url('/');
        }

        return rtrim($baseUrl, '/') . '/claim/' . $token;
    }

    /**
     * Klaim poin dari struk belanja mandiri oleh pelanggan
     */
    public static function claimReceipt(string $claimToken, string $phone, ?string $name = null): array
    {
        $normalizedPhone = self::normalizePhone($phone);

        if (empty($normalizedPhone)) {
            return [
                'success' => false,
                'message' => 'Nomor WhatsApp wajib diisi.',
            ];
        }

        return DB::transaction(function () use ($claimToken, $normalizedPhone, $name) {
            // Kunci baris transaksi dengan lockForUpdate untuk mencegah race condition (double claim)
            $transaction = Transaction::where('claim_token', $claimToken)
                ->lockForUpdate()
                ->first();

            if (!$transaction) {
                return [
                    'success' => false,
                    'message' => 'Kode struk tidak valid atau tidak ditemukan.',
                ];
            }

            // Wajib transaksi selesai & sudah dibayar (tolak struk void/cancelled atau pending)
            if ($transaction->status !== 'completed' || $transaction->payment_status !== 'paid') {
                return [
                    'success' => false,
                    'message' => 'Struk ini tidak berlaku untuk klaim poin karena transaksi belum selesai atau telah dibatalkan.',
                ];
            }

            // Cek apakah sudah pernah diklaim
            if ($transaction->points_claimed_at !== null || $transaction->customer_id !== null) {
                $claimedTime = $transaction->points_claimed_at 
                    ? $transaction->points_claimed_at->format('d/m/Y H:i') 
                    : 'sebelumnya';
                return [
                    'success' => false,
                    'message' => "Struk ini sudah pernah diklaim pada {$claimedTime}.",
                ];
            }

            // Cek batas kedaluwarsa klaim (24 jam)
            if ($transaction->created_at && $transaction->created_at->diffInHours(now()) > 24) {
                return [
                    'success' => false,
                    'message' => 'Masa klaim poin untuk struk ini sudah kedaluwarsa (maksimal 24 jam).',
                ];
            }

            // Hitung poin jika belum diset
            $pointsEarned = $transaction->points_earned > 0 
                ? $transaction->points_earned 
                : self::calculateEarnedPoints((float) $transaction->subtotal);

            if ($pointsEarned <= 0) {
                return [
                    'success' => false,
                    'message' => 'Transaksi ini tidak memenuhi syarat untuk mendapatkan poin.',
                ];
            }

            $isNew = !Customer::where('phone', $normalizedPhone)->exists();
            $customer = self::findOrCreateCustomer($normalizedPhone, $name);

            // Update transaksi
            $transaction->update([
                'customer_id' => $customer->id,
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'points_earned' => $pointsEarned,
                'points_claimed_at' => now(),
            ]);

            // Tambahkan poin ke member
            self::addPoints(
                $customer,
                $pointsEarned,
                $transaction,
                "Klaim poin struk #{$transaction->invoice_number}"
            );

            return [
                'success' => true,
                'is_new_customer' => $isNew,
                'message' => "Berhasil klaim +{$pointsEarned} Poin!",
                'customer' => $customer,
                'points_earned' => $pointsEarned,
                'balance_now' => $customer->points_balance,
                'invoice_number' => $transaction->invoice_number,
            ];
        });
    }

    /**
     * Cabut poin & batalkan claim_token secara atomic & idempotent saat transaksi di-Void
     */
    public static function reversePointsForVoidTransaction(Transaction $transaction, ?int $actorId = null): void
    {
        DB::transaction(function () use ($transaction, $actorId) {
            $lockedTx = Transaction::where('id', $transaction->id)->lockForUpdate()->first();
            if (!$lockedTx) {
                return;
            }

            // 1. Hapus claim_token agar QR struk batal tidak pernah bisa diklaim lagi
            if (!empty($lockedTx->claim_token)) {
                $lockedTx->claim_token = null;
                $lockedTx->save();
            }

            // 2. Cabut poin yang pernah masuk dari transaksi ini (idempotent)
            if (!$lockedTx->customer_id || (int) $lockedTx->points_earned <= 0) {
                return;
            }

            $alreadyReversed = CustomerPointHistory::where('transaction_id', $lockedTx->id)
                ->where('type', 'void_reversal')
                ->exists();

            if ($alreadyReversed) {
                return;
            }

            $lockedCustomer = Customer::where('id', $lockedTx->customer_id)->lockForUpdate()->first();
            if (!$lockedCustomer) {
                return;
            }

            $pointsToRevoke = min((int) $lockedCustomer->points_balance, (int) $lockedTx->points_earned);
            if ($pointsToRevoke > 0) {
                $lockedCustomer->decrement('points_balance', $pointsToRevoke);
                $lockedCustomer->refresh();
            }

            CustomerPointHistory::create([
                'customer_id' => $lockedCustomer->id,
                'transaction_id' => $lockedTx->id,
                'type' => 'void_reversal',
                'points' => -$pointsToRevoke,
                'balance_after' => (int) $lockedCustomer->points_balance,
                'description' => "Pembatalan (Void) nota #{$lockedTx->invoice_number}" . ($actorId ? " oleh staff #{$actorId}" : ''),
            ]);
        });
    }

    /**
     * Generate kode voucher unik 6 karakter acak kriptografis (misal: VCR-7K2M9P)
     */
    public static function generateVoucherCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIdx = strlen($alphabet) - 1;

        do {
            $suffix = '';
            for ($i = 0; $i < 6; $i++) {
                $suffix .= $alphabet[random_int(0, $maxIdx)];
            }
            $code = 'VCR-' . $suffix;
        } while (MemberVoucher::where('code', $code)->exists());

        return $code;
    }

    /**
     * Generate kode 6 digit sesi Spin Wheel dari kasir (aktif selama 5 menit, terikat ke member)
     */
    public static function generateSpinSession(Customer $customer, ?User $staff = null, int $ttlMinutes = self::SPIN_SESSION_TTL_MINUTES): SpinSession
    {
        $ttlMinutes = max(1, min(30, $ttlMinutes));

        return DB::transaction(function () use ($customer, $staff, $ttlMinutes) {
            // Nonaktifkan sesi aktif sebelumnya milik member ini agar tidak menumpuk
            SpinSession::where('customer_id', $customer->id)
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->update(['revoked_at' => now()]);

            $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            $session = SpinSession::create([
                'customer_id' => $customer->id,
                'generated_by' => $staff?->id,
                'code' => $code,
                'expires_at' => now()->addMinutes($ttlMinutes),
            ]);

            Log::info('[SECURITY_AUDIT] Spin session generated', [
                'spin_session_id' => $session->id,
                'customer_id' => $customer->id,
                'generated_by' => $staff?->id,
                'expires_at' => $session->expires_at->toIso8601String(),
            ]);

            return $session;
        });
    }

    /**
     * Batalkan semua sesi spin aktif milik member
     */
    public static function revokeActiveSpinSessions(Customer $customer, ?User $staff = null): int
    {
        $count = SpinSession::where('customer_id', $customer->id)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->update(['revoked_at' => now()]);

        if ($count > 0) {
            Log::info('[SECURITY_AUDIT] Spin session revoked', [
                'customer_id' => $customer->id,
                'revoked_by' => $staff?->id,
                'count' => $count,
            ]);
        }

        return $count;
    }

    /**
     * Verifikasi & buka kunci sesi spin 5 menit menggunakan kode 6 digit dari kasir
     */
    public static function unlockSpinSession(Customer $customer, string $code): array
    {
        $cleanCode = preg_replace('/\D/', '', trim($code));
        if (strlen($cleanCode) !== 6) {
            return [
                'success' => false,
                'message' => 'Masukkan 6 digit kode spin dari kasir.',
            ];
        }

        return DB::transaction(function () use ($customer, $cleanCode) {
            $session = SpinSession::where('customer_id', $customer->id)
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$session || !hash_equals((string) $session->code, $cleanCode)) {
                Log::warning('[SECURITY_AUDIT] Invalid spin session code attempt', [
                    'customer_id' => $customer->id,
                    'has_active_session' => (bool) $session,
                ]);

                return [
                    'success' => false,
                    'message' => 'Kode spin tidak valid atau sudah kedaluwarsa. Minta kode baru ke kasir.',
                ];
            }

            if ($session->unlocked_at === null) {
                $session->unlocked_at = now();
                $session->save();
            }

            Log::info('[SECURITY_AUDIT] Spin session unlocked', [
                'spin_session_id' => $session->id,
                'customer_id' => $customer->id,
                'expires_at' => $session->expires_at->toIso8601String(),
            ]);

            return [
                'success' => true,
                'message' => 'Sesi spin aktif! Kamu bisa memutar roda selama masa aktif berlangsung.',
                'session' => $session,
                'expires_at_ts' => $session->expires_at->timestamp,
            ];
        });
    }

    /**
     * Ambil sesi spin yang sudah terbuka & masih aktif untuk member
     */
    public static function getActiveUnlockedSpinSession(Customer $customer, ?int $sessionId = null): ?SpinSession
    {
        $query = SpinSession::where('customer_id', $customer->id)
            ->whereNull('revoked_at')
            ->whereNotNull('unlocked_at')
            ->where('expires_at', '>', now());

        if ($sessionId !== null) {
            $query->where('id', $sessionId);
        }

        return $query->latest('id')->first();
    }

    /**
     * Putar Spin Wheel (100% dapat hadiah, wajib sesi kasir aktif + atomic row lock + cooldown lock + validasi stok hadiah)
     */
    public static function spinWheel(Customer $customer, ?Setting $setting = null, ?int $spinSessionId = null): array
    {
        $setting = $setting ?? self::getSetting();

        if (!($setting->point_enabled ?? true)) {
            return [
                'success' => false,
                'message' => 'Program loyalty sedang tidak aktif.',
            ];
        }

        if ($spinSessionId === null) {
            return [
                'success' => false,
                'message' => 'Sesi spin belum aktif. Minta kode 6 digit ke kasir terlebih dahulu.',
                'requires_code' => true,
            ];
        }

        $spinCost = self::getSpinCostPoints($setting);
        $expiryDays = self::getVoucherExpiryDays($setting);

        // Cooldown lock singkat per member untuk cegah double-submit / retry race
        $lock = Cache::lock('spin_wheel_customer_' . $customer->id, 4);
        if (!$lock->get()) {
            return [
                'success' => false,
                'message' => 'Spin sedang diproses. Tunggu beberapa detik sebelum memutar lagi.',
            ];
        }

        try {
            return DB::transaction(function () use ($customer, $spinCost, $expiryDays, $spinSessionId) {
                // Validasi sesi spin aktif & terikat ke member secara atomic di server
                $lockedSession = SpinSession::where('id', $spinSessionId)
                    ->where('customer_id', $customer->id)
                    ->whereNull('revoked_at')
                    ->whereNotNull('unlocked_at')
                    ->where('expires_at', '>', now())
                    ->lockForUpdate()
                    ->first();

                if (!$lockedSession) {
                    return [
                        'success' => false,
                        'message' => 'Sesi spin sudah berakhir atau belum dibuka. Minta kode 6 digit baru ke kasir.',
                        'requires_code' => true,
                    ];
                }

                $lockedCustomer = Customer::where('id', $customer->id)->lockForUpdate()->first();
                if (!$lockedCustomer) {
                    return [
                        'success' => false,
                        'message' => 'Data member tidak ditemukan.',
                    ];
                }

                if ($lockedCustomer->points_balance < $spinCost) {
                    return [
                        'success' => false,
                        'message' => "Poin belum cukup. Butuh {$spinCost} poin untuk 1x putar (saldo kamu: {$lockedCustomer->points_balance} poin).",
                    ];
                }

                // Ambil hadiah aktif yang masih memiliki stok (stock NULL = unlimited) & kunci barisnya
                $prizes = SpinPrize::with('product')
                    ->where('is_active', true)
                    ->where('weight', '>', 0)
                    ->where(function ($q) {
                        $q->whereNull('stock')->orWhere('stock', '>', 0);
                    })
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                if ($prizes->isEmpty()) {
                    return [
                        'success' => false,
                        'message' => 'Semua kuota hadiah Spin Wheel sedang habis. Silakan hubungi kasir.',
                    ];
                }

                $totalWeight = (int) $prizes->sum('weight');
                $roll = random_int(1, max(1, $totalWeight));
                $cumulative = 0;
                $wonPrize = $prizes->first();
                $wonIndex = 0;

                foreach ($prizes as $idx => $prize) {
                    $cumulative += (int) $prize->weight;
                    if ($roll <= $cumulative) {
                        $wonPrize = $prize;
                        $wonIndex = $idx;
                        break;
                    }
                }

                // Kurangi stok hadiah secara atomic jika hadiah memiliki kuota terbatas
                if ($wonPrize->stock !== null) {
                    $updatedRows = SpinPrize::where('id', $wonPrize->id)
                        ->where('stock', '>', 0)
                        ->decrement('stock');

                    if ($updatedRows === 0) {
                        throw new \RuntimeException('Kuota hadiah baru saja habis. Silakan putar ulang.');
                    }
                }

                // Potong poin member secara atomic dengan conditional guard
                $deducted = Customer::where('id', $lockedCustomer->id)
                    ->where('points_balance', '>=', $spinCost)
                    ->decrement('points_balance', $spinCost);

                if ($deducted === 0) {
                    throw new \RuntimeException('Saldo poin tidak mencukupi.');
                }

                $lockedCustomer->refresh();
                $customer->points_balance = $lockedCustomer->points_balance;

                $code = self::generateVoucherCode();
                $expiresAt = now()->addDays($expiryDays)->endOfDay();

                $voucher = MemberVoucher::create([
                    'customer_id' => $lockedCustomer->id,
                    'spin_prize_id' => $wonPrize->id,
                    'code' => $code,
                    'title' => $wonPrize->name,
                    'type' => $wonPrize->type,
                    'product_id' => $wonPrize->product_id,
                    'value' => $wonPrize->value,
                    'status' => 'active',
                    'expires_at' => $expiresAt,
                ]);

                CustomerPointHistory::create([
                    'customer_id' => $lockedCustomer->id,
                    'transaction_id' => null,
                    'type' => 'redeem',
                    'points' => -$spinCost,
                    'balance_after' => $lockedCustomer->points_balance,
                    'description' => "Spin Wheel: {$wonPrize->name} ({$code})",
                ]);

                $lockedSession->increment('spins_count');

                return [
                    'success' => true,
                    'message' => "Selamat! Kamu mendapatkan {$wonPrize->name}!",
                    'prize' => $wonPrize,
                    'prize_index' => $wonIndex,
                    'total_slices' => $prizes->count(),
                    'voucher' => $voucher->load('product'),
                    'balance_after' => $lockedCustomer->points_balance,
                ];
            });
        } catch (\RuntimeException $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * Validasi & hitung nominal potongan dari kode voucher digital di Kasir POS
     */
    public static function validateVoucherCode(string $code, array $cart = [], float $subtotal = 0, ?int $expectedCustomerId = null, bool $forUpdate = false): array
    {
        $normalized = strtoupper(trim($code));
        if ($normalized === '') {
            return ['valid' => false, 'message' => 'Masukkan kode voucher terlebih dahulu.'];
        }

        $query = MemberVoucher::with(['customer', 'product'])->where('code', $normalized);
        if ($forUpdate) {
            $query->lockForUpdate();
        }
        $voucher = $query->first();

        if (!$voucher) {
            return ['valid' => false, 'message' => "Kode voucher '{$normalized}' tidak ditemukan."];
        }

        if ($voucher->status === 'used') {
            $usedTime = $voucher->used_at ? $voucher->used_at->format('d/m/Y H:i') : 'sebelumnya';
            return ['valid' => false, 'message' => "Voucher '{$normalized}' sudah pernah digunakan pada {$usedTime}."];
        }

        if ($voucher->status === 'expired' || $voucher->isExpired()) {
            if ($voucher->status === 'active') {
                $voucher->update(['status' => 'expired']);
            }
            return ['valid' => false, 'message' => "Voucher '{$normalized}' sudah kedaluwarsa."];
        }

        if ($expectedCustomerId !== null && (int) $voucher->customer_id !== $expectedCustomerId) {
            $ownerName = $voucher->customer?->name ?? 'member lain';
            return [
                'valid' => false,
                'message' => "Voucher '{$normalized}' adalah milik {$ownerName}. Cocokkan atau ganti member di POS terlebih dahulu.",
            ];
        }

        $discountAmount = 0.0;
        $needsProductId = null;

        if ($voucher->type === 'discount_nominal') {
            $discountAmount = min((float) $voucher->value, max(0, $subtotal));
        } elseif ($voucher->type === 'discount_percent') {
            $pct = max(0, min(100, (float) $voucher->value));
            $discountAmount = round(max(0, $subtotal) * ($pct / 100));
        } elseif ($voucher->type === 'free_product') {
            $targetProductId = $voucher->product_id;
            $matchedPrice = null;

            foreach ($cart as $item) {
                $itemProductId = (int) ($item['id'] ?? $item['product_id'] ?? 0);
                if ($itemProductId === (int) $targetProductId) {
                    $matchedPrice = (float) ($item['base_price'] ?? $item['price'] ?? 0);
                    break;
                }
            }

            if ($matchedPrice === null && $targetProductId) {
                $product = $voucher->product ?? Product::find($targetProductId);
                if ($product) {
                    $needsProductId = $product->id;
                    $matchedPrice = (float) $product->price;
                }
            }

            $discountAmount = (float) ($matchedPrice ?? 0);
        } elseif ($voucher->type === 'merchandise') {
            $discountAmount = 0.0;
        }

        return [
            'valid' => true,
            'voucher' => $voucher,
            'code' => $voucher->code,
            'title' => $voucher->title,
            'type' => $voucher->type,
            'customer_name' => $voucher->customer?->name ?? 'Member',
            'customer_phone' => $voucher->customer?->phone ?? '',
            'customer_id' => $voucher->customer_id,
            'discount_amount' => round(max(0, $discountAmount)),
            'needs_product_id' => $needsProductId,
        ];
    }

    /**
     * Kunci & tandai voucher sebagai terpakai secara atomic saat transaksi selesai
     */
    public static function markVoucherUsed(MemberVoucher $voucher, Transaction $transaction, ?int $cashierId = null): MemberVoucher
    {
        return DB::transaction(function () use ($voucher, $transaction, $cashierId) {
            $locked = MemberVoucher::where('id', $voucher->id)->lockForUpdate()->first();
            if (!$locked || !$locked->isRedeemable()) {
                throw new \Exception("Voucher '{$voucher->code}' sudah tidak berlaku atau telah digunakan.");
            }

            $locked->update([
                'status' => 'used',
                'used_at' => now(),
                'used_by_user_id' => $cashierId,
                'used_in_transaction_id' => $transaction->id,
            ]);

            return $locked->fresh();
        });
    }
}
