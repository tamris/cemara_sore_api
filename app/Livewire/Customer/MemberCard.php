<?php

namespace App\Livewire\Customer;

use App\Models\Customer;
use App\Models\Setting;
use App\Models\SpinPrize;
use App\Services\LoyaltyService;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.customer')]
#[Title('Kartu Member & Spin Wheel - Cemara Sore')]
class MemberCard extends Component
{
    public $phone = '';
    public $customer = null;
    public $histories = [];
    public $vouchers = [];
    public $searched = false;
    public $setting = null;
    public $activeTab = 'spin'; // spin | vouchers | history
    public $spinError = '';
    public $spinSessionExpiresAt = null; // Unix timestamp jika sesi 5 menit aktif
    public $spinCodeInput = '';
    public $spinCodeError = '';

    public function mount()
    {
        $this->setting = LoyaltyService::getSetting();
        $phoneParam = request()->query('phone', '');

        if (!empty($phoneParam)) {
            $this->phone = $phoneParam;
            $this->checkPoints();
        }
    }

    public function checkPoints()
    {
        $this->spinError = '';

        $rateKey = 'member-lookup:' . request()->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 12)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $this->addError('phone', "Terlalu banyak percobaan. Silakan tunggu {$seconds} detik.");
            return;
        }
        RateLimiter::hit($rateKey, 60);

        $this->validate([
            'phone' => 'required|min:8|max:20',
        ], [
            'phone.required' => 'Silakan masukkan nomor WhatsApp Anda.',
            'phone.min' => 'Nomor WhatsApp minimal 8 digit.',
        ]);

        $this->searched = true;
        $normalized = LoyaltyService::normalizePhone($this->phone);

        $this->customer = Customer::where('phone', $normalized)
            ->orWhere('phone', trim($this->phone))
            ->first();

        $this->refreshCustomerData();
    }

    public function switchAccount()
    {
        $this->customer = null;
        $this->histories = [];
        $this->vouchers = [];
        $this->searched = false;
        $this->spinError = '';
        $this->spinSessionExpiresAt = null;
        $this->spinCodeInput = '';
        $this->spinCodeError = '';
        $this->phone = '';
    }

    public function syncSpinSessionState(): void
    {
        if (!$this->customer) {
            $this->spinSessionExpiresAt = null;
            return;
        }

        $sessionKey = "member_spin_session.{$this->customer->id}";
        $sessionId = session($sessionKey);
        if (!$sessionId) {
            $this->spinSessionExpiresAt = null;
            return;
        }

        $active = LoyaltyService::getActiveUnlockedSpinSession($this->customer, (int) $sessionId);
        if ($active) {
            $this->spinSessionExpiresAt = $active->expires_at->timestamp;
        } else {
            session()->forget($sessionKey);
            $this->spinSessionExpiresAt = null;
        }
    }

    /**
     * Verifikasi kode 6 digit dari kasir untuk membuka sesi spin selama 5 menit
     */
    public function unlockSpinSession(?string $code = null): array
    {
        $this->spinCodeError = '';
        $this->spinError = '';

        if (!$this->customer) {
            return ['success' => false, 'message' => 'Silakan masuk dengan nomor WhatsApp terlebih dahulu.'];
        }

        $rateKey = 'spin-unlock:' . request()->ip() . ':' . $this->customer->id;
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            $msg = "Terlalu banyak percobaan kode salah. Coba lagi dalam {$seconds} detik.";
            $this->spinCodeError = $msg;
            return ['success' => false, 'message' => $msg];
        }

        $rawCode = $code !== null ? $code : (string) $this->spinCodeInput;
        $result = LoyaltyService::unlockSpinSession($this->customer, $rawCode);

        if (!$result['success']) {
            RateLimiter::hit($rateKey, 300);
            $this->spinCodeError = $result['message'];
            return ['success' => false, 'message' => $result['message']];
        }

        RateLimiter::clear($rateKey);
        session()->put("member_spin_session.{$this->customer->id}", $result['session']->id);
        $this->spinSessionExpiresAt = $result['expires_at_ts'];
        $this->spinCodeInput = '';
        $this->spinCodeError = '';

        return [
            'success' => true,
            'expiresAtTs' => $result['expires_at_ts'],
            'message' => $result['message'],
        ];
    }

    public function refreshCustomerData(): void
    {
        if (!$this->customer) {
            $this->histories = [];
            $this->vouchers = [];
            return;
        }

        $this->customer->refresh();

        $this->histories = $this->customer->pointHistories()
            ->with('transaction:id,invoice_number')
            ->latest()
            ->take(15)
            ->get();

        $this->vouchers = $this->customer->vouchers()
            ->with(['product:id,name,price', 'transaction:id,invoice_number'])
            ->orderByRaw("CASE WHEN status = 'active' AND (expires_at IS NULL OR expires_at > ?) THEN 0 WHEN status = 'used' THEN 1 ELSE 2 END", [now()])
            ->latest()
            ->take(20)
            ->get();

        $this->syncSpinSessionState();
    }

    /**
     * Eksekusi Spin Wheel secara atomic di server dan kembalikan payload animasi ke Alpine
     */
    public function spin(): array
    {
        $this->spinError = '';
        if (!$this->customer) {
            return ['success' => false, 'message' => 'Silakan masuk dengan nomor WhatsApp terlebih dahulu.'];
        }

        $ipKey = 'member-spin-ip:' . request()->ip();
        $custKey = 'member-spin-cust:' . $this->customer->id;
        if (RateLimiter::tooManyAttempts($ipKey, 6) || RateLimiter::tooManyAttempts($custKey, 6)) {
            $seconds = max(RateLimiter::availableIn($ipKey), RateLimiter::availableIn($custKey));
            $msg = "Terlalu cepat memutar Spin Wheel. Tunggu {$seconds} detik lagi.";
            $this->spinError = $msg;
            return ['success' => false, 'message' => $msg];
        }
        RateLimiter::hit($ipKey, 60);
        RateLimiter::hit($custKey, 60);

        $sessionKey = "member_spin_session.{$this->customer->id}";
        $sessionId = session($sessionKey);

        $result = LoyaltyService::spinWheel($this->customer, $this->setting, $sessionId ? (int) $sessionId : null);

        if (!$result['success']) {
            if (!empty($result['requires_code'])) {
                session()->forget($sessionKey);
                $this->spinSessionExpiresAt = null;
            }
            $this->spinError = $result['message'];
            return [
                'success' => false,
                'requiresCode' => !empty($result['requires_code']),
                'message' => $result['message'],
            ];
        }

        $this->refreshCustomerData();

        $voucher = $result['voucher'];
        return [
            'success' => true,
            'prizeIndex' => $result['prize_index'],
            'totalSlices' => $result['total_slices'],
            'prizeName' => $result['prize']->name,
            'benefitLabel' => $voucher->benefit_label,
            'voucherCode' => $voucher->code,
            'expiresAt' => $voucher->expires_at ? $voucher->expires_at->format('d M Y') : '-',
            'balanceAfter' => $result['balance_after'],
        ];
    }

    public function render()
    {
        $prizes = SpinPrize::with('product:id,name,price')
            ->where('is_active', true)
            ->where('weight', '>', 0)
            ->where(function ($q) {
                $q->whereNull('stock')->orWhere('stock', '>', 0);
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $spinCost = LoyaltyService::getSpinCostPoints($this->setting);
        $minSpend = max(0, (int) ($this->setting->point_spend_per_point ?? 25000));
        $activeVoucherCount = collect($this->vouchers)->filter(fn ($v) => $v->isRedeemable())->count();

        return view('livewire.customer.member-card', [
            'prizes' => $prizes,
            'spinCost' => $spinCost,
            'minSpend' => $minSpend,
            'activeVoucherCount' => $activeVoucherCount,
        ]);
    }
}
