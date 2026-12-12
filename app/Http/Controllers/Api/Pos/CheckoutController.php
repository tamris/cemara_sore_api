<?php

namespace App\Http\Controllers\Api\Pos;

use App\Http\Controllers\Api\Pos\Concerns\FormatsPosPayloads;
use App\Http\Controllers\Controller;
use App\Models\Addon;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\HppCalculationService;
use App\Services\ReceiptPrintService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    use FormatsPosPayloads;

    public function checkout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => 'required|in:dine_in,take_away,delivery',
            'table_number' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'redeem_points' => 'nullable|integer|min:0',
            'voucher_code' => 'nullable|string|max:32',
            'payment_method' => 'required|in:cash,qris,transfer,debit',
            'discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'paid' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.notes' => 'nullable|string|max:255',
            'items.*.addons' => 'nullable|array',
            'items.*.addons.*.id' => 'required_with:items.*.addons|integer',
            'items.*.addons.*.name' => 'required_with:items.*.addons|string|max:100',
            'items.*.addons.*.price' => 'required_with:items.*.addons|numeric|min:0',
            'open_bill_id' => 'nullable|integer|exists:transactions,id',
            'offline_id' => 'nullable|string|max:64',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data transaksi tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }

        // Cashier shift check (optional for admin, required for cashier)
        $activeShift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->first();
        if (in_array($user->role, ['kasir', 'cashier']) && !$activeShift) {
            return response()->json([
                'success' => false,
                'message' => 'Shift kasir belum dibuka. Silakan buka shift terlebih dahulu.',
                'require_shift' => true,
            ], 403);
        }
        DB::beginTransaction();
        try {
            $orderType = $request->input('order_type', 'dine_in');
            $tableNumber = $orderType === 'dine_in' ? $request->input('table_number') : null;
            $customerName = $request->input('customer_name');
            $rawPhone = $request->input('customer_phone');
            $customerPhone = !empty($rawPhone) ? \App\Services\LoyaltyService::normalizePhone($rawPhone) : null;
            $customerId = $request->input('customer_id');
            $redeemPoints = (int) $request->input('redeem_points', 0);
            $paymentMethod = $request->input('payment_method', 'cash');
            $discountPercent = (float) $request->input('discount_percent', 0);
            $taxPercent = (float) $request->input('tax_percent', 0);
            $paid = (float) $request->input('paid');
            $items = $request->input('items', []);
            $openBillId = $request->input('open_bill_id');

            // 1. Loyalty & Membership Processing
            $setting = Setting::first();
            $pointEnabled = (bool) ($setting->point_enabled ?? true);
            $taxConfig = \App\Services\TaxService::getConfig($setting);

            // Hitung Subtotal secara otoritatif dari harga DB (abaikan manipulasi price dari client)
            $productIds = array_values(array_unique(array_filter(array_column($items, 'id'))));
            $productsById = Product::whereIn('id', $productIds)->get()->keyBy('id');
            $allAddonIds = [];
            foreach ($items as $it) {
                if (!empty($it['addons']) && is_array($it['addons'])) {
                    foreach ($it['addons'] as $ad) {
                        if (!empty($ad['id'])) {
                            $allAddonIds[] = (int) $ad['id'];
                        }
                    }
                }
            }
            $addonsById = !empty($allAddonIds)
                ? Addon::whereIn('id', array_unique($allAddonIds))->get()->keyBy('id')
                : collect();
            $subtotal = 0;
            $resolvedItems = [];
            foreach ($items as $item) {
                $product = $productsById->get($item['id']);
                if (!$product) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk tidak ditemukan di katalog.',
                    ], 422);
                }
                $unitBasePrice = \App\Services\TaxService::applyDisplayPrice((float) $product->price, $taxConfig);
                $addonPriceSum = 0.0;
                $addonCostSum = 0.0;
                $verifiedAddons = [];
                if (!empty($item['addons']) && is_array($item['addons'])) {
                    foreach ($item['addons'] as $ad) {
                        $addonModel = isset($ad['id']) ? $addonsById->get((int) $ad['id']) : null;
                        if ($addonModel) {
                            $addonPriceSum += (float) $addonModel->price;
                            $addonCostSum += (float) ($addonModel->harga_beli ?? 0);
                            $verifiedAddons[] = [
                                'id' => $addonModel->id,
                                'name' => $addonModel->name,
                                'price' => (float) $addonModel->price,
                            ];
                        }
                    }
                }
                $itemQty = max(1, (int) $item['quantity']);
                $itemPrice = $unitBasePrice + $addonPriceSum;
                $itemSubtotal = $itemPrice * $itemQty;
                $subtotal += $itemSubtotal;
                $resolvedItems[] = [
                    'product' => $product,
                    'quantity' => $itemQty,
                    'price' => $itemPrice,
                    'unit_cost' => (float) ($product->harga_beli ?? 0) + $addonCostSum,
                    'subtotal' => $itemSubtotal,
                    'notes' => $item['notes'] ?? null,
                    'addons' => $verifiedAddons,
                ];
            }
            $customerModel = null;
            if ($customerId) {
                $customerModel = \App\Models\Customer::find($customerId);
                if ($customerModel) {
                    $customerPhone = $customerModel->phone;
                    $customerName = $customerName ?: $customerModel->name;
                }
            } elseif (!empty($customerPhone)) {
                $customerModel = \App\Services\LoyaltyService::findOrCreateCustomer($customerPhone, $customerName);
                $customerId = $customerModel->id;
                $customerName = $customerModel->name;
            }

            // Penukaran poin langsung di POS dinonaktifkan (wajib lewat Spin Wheel -> Voucher Digital)
            if ($redeemPoints > 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Penukaran poin langsung di POS telah dinonaktifkan. Gunakan voucher digital hasil Spin Wheel.',
                ], 422);
            }
            $pointsRedeemed = 0;
            $pointsDiscountAmount = 0;

            // Validasi & kunci Voucher Digital Spin Wheel jika digunakan (atomic lockForUpdate)
            $voucherCode = trim((string) $request->input('voucher_code', ''));
            $appliedVoucher = null;
            $voucherDiscountAmount = 0.0;
            if ($voucherCode !== '') {
                $voucherResult = \App\Services\LoyaltyService::validateVoucherCode(
                    $voucherCode,
                    $items,
                    (float) $subtotal,
                    $customerId ? (int) $customerId : null,
                    true
                );
                if (!$voucherResult['valid']) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => $voucherResult['message'] ?? 'Voucher tidak valid atau sudah digunakan.',
                    ], 422);
                }
                $appliedVoucher = $voucherResult['voucher'];
                $voucherDiscountAmount = (float) ($voucherResult['discount_amount'] ?? 0);
            }

            $discountAmount = round(($subtotal * max(0, min(100, $discountPercent))) / 100) + $voucherDiscountAmount;
            if ($taxConfig['enabled']) {
                $taxCalc = \App\Services\TaxService::calculate((float) $subtotal, $discountAmount, $pointsDiscountAmount, $taxConfig);
                $taxAmount = $taxCalc['tax_amount'];
                $taxName = $taxAmount > 0 ? $taxCalc['name'] : null;
                $taxRate = $taxCalc['rate'];
                $taxMode = $taxCalc['mode'];
                $total = $taxCalc['total'];
            } else {
                $taxAmount = round(($subtotal * $taxPercent) / 100);
                $taxName = $taxAmount > 0 ? ($taxConfig['name'] ?: 'Pajak') : null;
                $taxRate = $taxPercent;
                $taxMode = 'exclude';
                $total = max(0, (float) $subtotal - $discountAmount - $pointsDiscountAmount + $taxAmount);
            }
            if ($paid < $total && $paymentMethod === 'cash') {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Jumlah uang yang dibayarkan kurang dari total tagihan (Rp ' . number_format($total, 0, ',', '.') . ').',
                ], 422);
            }
            $change = $paymentMethod === 'cash' ? max(0, $paid - $total) : 0;
            $shiftId = $activeShift?->id;

            // Hitung poin perolehan & generate claim token jika pembeli non-member
            $pointsEarned = 0;
            $claimToken = null;
            if ($pointEnabled) {
                // Poin dihitung dari nilai uang riil yang dibayar pelanggan (setelah diskon promo & potongan poin)
                $netPayable = max(0, (float) $subtotal - $discountAmount - $pointsDiscountAmount);
                $pointsEarned = 0;
                if ($netPayable > 0) {
                    $pointsEarned = \App\Services\LoyaltyService::calculateEarnedPoints($netPayable, $setting);
                }
                if (empty($customerPhone) && $pointsEarned > 0) {
                    $claimToken = \App\Services\LoyaltyService::generateClaimToken();
                }
            }
            $isFromOpenBill = !empty($openBillId);
            if ($openBillId) {
                // Update existing Open Bill to Completed
                $transaction = Transaction::find($openBillId);
                if (!$transaction || $transaction->status !== 'pending') {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Bill pesanan tidak ditemukan atau sudah selesai dibayar.',
                    ], 404);
                }
                $transaction->update([
                    'user_id' => $user->id,
                    'shift_id' => $shiftId,
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'tax' => $taxAmount,
                    'tax_name' => $taxName,
                    'tax_rate' => $taxRate,
                    'tax_mode' => $taxMode,
                    'total' => $total,
                    'paid' => $paid,
                    'change' => $change,
                    'payment_method' => $paymentMethod,
                    'order_type' => $orderType,
                    'table_number' => $tableNumber,
                    'customer_id' => $customerId,
                    'customer_name' => $customerName,
                    'customer_phone' => $customerPhone,
                    'points_earned' => $pointsEarned,
                    'points_redeemed' => $pointsRedeemed,
                    'points_discount_amount' => $pointsDiscountAmount,
                    'claim_token' => $claimToken,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                    'created_at' => now(),
                ]);
                $transaction->created_at = now();
                $transaction->save();
                $transaction->details()->delete();
            } else {
                // Create brand new transaction
                $transaction = Transaction::create([
                    'user_id' => $user->id,
                    'shift_id' => $shiftId,
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'tax' => $taxAmount,
                    'tax_name' => $taxName,
                    'tax_rate' => $taxRate,
                    'tax_mode' => $taxMode,
                    'total' => $total,
                    'paid' => $paid,
                    'change' => $change,
                    'payment_method' => $paymentMethod,
                    'order_type' => $orderType,
                    'table_number' => $tableNumber,
                    'customer_id' => $customerId,
                    'customer_name' => $customerName,
                    'customer_phone' => $customerPhone,
                    'points_earned' => $pointsEarned,
                    'points_redeemed' => $pointsRedeemed,
                    'points_discount_amount' => $pointsDiscountAmount,
                    'claim_token' => $claimToken,
                    'status' => 'completed',
                    'payment_status' => 'paid',
                ]);
            }

            // Insert details & compute profit (menggunakan harga otoritatif dari DB)
            foreach ($resolvedItems as $rItem) {
                $itemPrice = $rItem['price'];
                $itemQty = $rItem['quantity'];
                $unitCost = $rItem['unit_cost'];
                $itemSubtotal = $rItem['subtotal'];
                $itemProfit = ($itemPrice - $unitCost) * $itemQty;
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $rItem['product']->id,
                    'quantity' => $itemQty,
                    'price' => $itemPrice,
                    'harga_beli' => $unitCost,
                    'subtotal' => $itemSubtotal,
                    'profit' => $itemProfit,
                    'notes' => $rItem['notes'],
                    'addons' => !empty($rItem['addons']) ? $rItem['addons'] : null,
                ]);
            }

            // 2. Eksekusi mutasi poin customer member (1 poin flat jika eligible)
            if ($customerModel && $pointsEarned > 0) {
                \App\Services\LoyaltyService::addPoints(
                    $customerModel,
                    $pointsEarned,
                    $transaction,
                    "Poin transaksi kasir #{$transaction->invoice_number}"
                );
            }

            // 3. Tandai voucher digital sebagai USED secara atomik agar tidak bisa dipakai ulang
            if ($appliedVoucher) {
                \App\Services\LoyaltyService::markVoucherUsed(
                    $appliedVoucher,
                    $transaction,
                    $user->id
                );
            }
            DB::commit();
            if ($activeShift) {
                $activeShift->recalculateTotals();
            }
            $freshTransaction = Transaction::with(['details.product', 'user', 'shift'])->find($transaction->id);

            // Deduct Ingredient Stock
            app(\App\Services\IngredientService::class)->deductStockForTransaction($freshTransaction);

            // Kirim notifikasi transaksi baru ke Telegram (Background Job)
            app(\App\Services\TelegramService::class)->sendTransactionNotification($freshTransaction, $isFromOpenBill);
            $receiptPayload = $this->buildCustomerReceiptPayload($freshTransaction);
            $claimUrl = null;
            if ($claimToken) {
                $claimUrl = \App\Services\LoyaltyService::getClaimUrl($claimToken);
            }

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil diproses.',
                'data' => [
                    'transaction_id' => $freshTransaction->id,
                    'invoice_number' => $freshTransaction->invoice_number,
                    'subtotal' => (float) $freshTransaction->subtotal,
                    'discount' => (float) $freshTransaction->discount,
                    'tax' => (float) $freshTransaction->tax,
                    'points_discount' => (float) ($freshTransaction->points_discount_amount ?? 0),
                    'total' => (float) $freshTransaction->total,
                    'paid' => (float) $freshTransaction->paid,
                    'change' => (float) $freshTransaction->change,
                    'payment_method' => $freshTransaction->payment_method,
                    'customer' => $customerModel ? [
                        'id' => $customerModel->id,
                        'name' => $customerModel->name,
                        'phone' => $customerModel->phone,
                        'points_balance' => (int) $customerModel->points_balance,
                    ] : null,
                    'loyalty' => [
                        'points_earned' => (int) $pointsEarned,
                        'points_redeemed' => (int) $pointsRedeemed,
                        'points_discount_amount' => (float) $pointsDiscountAmount,
                        'claim_token' => $claimToken,
                        'claim_url' => $claimUrl,
                    ],
                    'created_at' => $freshTransaction->created_at->format('Y-m-d H:i:s'),
                ],
                'receipt_payload' => $receiptPayload,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get Open Bills list.
     */

    public function syncOffline(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transactions' => 'required|array|min:1',
            'transactions.*.offline_id' => 'required|string',
            'transactions.*.order_type' => 'required|in:dine_in,take_away,delivery',
            'transactions.*.payment_method' => 'required|in:cash,qris,transfer,debit',
            'transactions.*.paid' => 'required|numeric',
            'transactions.*.created_at' => 'required|string',
            'transactions.*.items' => 'required|array|min:1',
            'transactions.*.open_bill_id' => 'nullable|integer',
        ]);
        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Format data transaksi offline tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }
        $offlineList = $request->input('transactions', []);
        $syncedResults = [];
        $activeShift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->first();
        DB::beginTransaction();
        try {
            foreach ($offlineList as $offTx) {
                $offlineId = $offTx['offline_id'] ?? null;
                if ($offlineId) {
                    $existing = Transaction::where('order_token', $offlineId)->first();
                    if ($existing) {
                        $syncedResults[] = [
                            'offline_id' => $offlineId,
                            'server_id' => $existing->id,
                            'invoice_number' => $existing->invoice_number,
                            'status' => 'already_synced',
                        ];
                        continue;
                    }
                }
                $subtotal = 0;
                foreach ($offTx['items'] as $item) {
                    $subtotal += ((float) $item['price'] * (int) $item['quantity']);
                }
                $discountPercent = (float) ($offTx['discount_percent'] ?? 0);
                $taxPercent = (float) ($offTx['tax_percent'] ?? 0);
                $discountAmount = ($subtotal * $discountPercent) / 100;
                $taxAmount = ($subtotal * $taxPercent) / 100;
                $total = $subtotal - $discountAmount + $taxAmount;
                $paid = (float) $offTx['paid'];
                $change = $offTx['payment_method'] === 'cash' ? max(0, $paid - $total) : 0;
                $realCreatedAt = !empty($offTx['created_at'])
                    ? \Carbon\Carbon::parse($offTx['created_at'])
                    : now();
                $txShiftId = null;
                $requestedShiftId = isset($offTx['shift_id']) ? (int) $offTx['shift_id'] : null;
                if ($requestedShiftId && $requestedShiftId > 0) {
                    $matchedShift = CashierShift::find($requestedShiftId);
                    if ($matchedShift) {
                        $txShiftId = $matchedShift->id;
                    }
                }
                if (!$txShiftId && $activeShift) {
                    $activeStart = $activeShift->start_time ? \Carbon\Carbon::parse($activeShift->start_time) : null;
                    if (!$activeStart || $realCreatedAt->greaterThanOrEqualTo($activeStart->subSeconds(10))) {
                        $txShiftId = $activeShift->id;
                    }
                }
                $openBillId = $offTx['open_bill_id'] ?? null;
                $openBill = $openBillId ? Transaction::find($openBillId) : null;
                if ($openBill && $openBill->status === 'pending') {
                    $openBill->update([
                        'user_id' => $user->id,
                        'shift_id' => $txShiftId,
                        'order_token' => $offlineId,
                        'subtotal' => $subtotal,
                        'discount' => $discountAmount,
                        'tax' => $taxAmount,
                        'total' => $total,
                        'paid' => $paid,
                        'change' => $change,
                        'payment_method' => $offTx['payment_method'],
                        'order_type' => $offTx['order_type'],
                        'table_number' => $offTx['table_number'] ?? null,
                        'customer_name' => $offTx['customer_name'] ?? null,
                        'status' => 'completed',
                        'payment_status' => 'paid',
                        'created_at' => $realCreatedAt,
                    ]);
                    $openBill->created_at = $realCreatedAt;
                    $openBill->save();
                    $openBill->details()->delete();
                    $transaction = $openBill;
                } else {
                    $transaction = Transaction::create([
                        'user_id' => $user->id,
                        'shift_id' => $txShiftId,
                        'order_token' => $offlineId,
                        'subtotal' => $subtotal,
                        'discount' => $discountAmount,
                        'tax' => $taxAmount,
                        'total' => $total,
                        'paid' => $paid,
                        'change' => $change,
                        'payment_method' => $offTx['payment_method'],
                        'order_type' => $offTx['order_type'],
                        'table_number' => $offTx['table_number'] ?? null,
                        'customer_name' => $offTx['customer_name'] ?? null,
                        'status' => 'completed',
                        'payment_status' => 'paid',
                        'created_at' => $realCreatedAt,
                    ]);
                    $transaction->created_at = $realCreatedAt;
                    $transaction->save();
                }
                foreach ($offTx['items'] as $item) {
                    $product = Product::find($item['id']);
                    $hargaBeli = $product ? (float) ($product->harga_beli ?? 0) : 0;
                    $itemPrice = (float) $item['price'];
                    $itemQty = (int) $item['quantity'];
                    $totalAddonCost = 0;
                    if (!empty($item['addons'])) {
                        $addonIds = array_column($item['addons'], 'id');
                        $totalAddonCost = (float) Addon::whereIn('id', $addonIds)->sum('harga_beli');
                    }
                    $unitCost = $hargaBeli + $totalAddonCost;
                    $detail = TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['id'],
                        'quantity' => $itemQty,
                        'price' => $itemPrice,
                        'harga_beli' => $unitCost,
                        'subtotal' => $itemPrice * $itemQty,
                        'profit' => ($itemPrice - $unitCost) * $itemQty,
                        'notes' => $item['notes'] ?? null,
                        'addons' => !empty($item['addons']) ? $item['addons'] : null,
                    ]);
                    $detail->created_at = $realCreatedAt;
                    $detail->save();
                }
                $syncedResults[] = [
                    'offline_id' => $offTx['offline_id'],
                    'server_id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'status' => 'synced',
                ];
            }
            DB::commit();

            // Deduct stock & kirim notifikasi Telegram untuk transaksi offline yang tersinkronisasi
            foreach ($syncedResults as $res) {
                if (!empty($res['server_id']) && ($res['status'] ?? '') === 'synced') {
                    $tx = Transaction::with(['details.product', 'user', 'shift'])->find($res['server_id']);
                    if ($tx && $tx->status === 'completed') {
                        app(\App\Services\IngredientService::class)->deductStockForTransaction($tx);
                        app(\App\Services\TelegramService::class)->sendTransactionNotification($tx);
                    }
                }
            }
            if ($activeShift) {
                $activeShift->recalculateTotals();
            }

            return response()->json([
                'success' => true,
                'message' => count($syncedResults) . ' transaksi offline berhasil disinkronisasi ke server.',
                'synced_count' => count($syncedResults),
                'results' => $syncedResults,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal sinkronisasi transaksi offline: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper: Format Shift Data response.
     */
}
