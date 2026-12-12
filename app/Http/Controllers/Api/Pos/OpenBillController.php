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

class OpenBillController extends Controller
{
    use FormatsPosPayloads;

    public function getOpenBills(Request $request)
    {
        $search = $request->input('search');
        $query = Transaction::with(['details.product', 'user'])
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->whereNull('order_source')
                  ->orWhere('order_source', '!=', 'self_order');
            })
            ->orderBy('created_at', 'desc');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhere('table_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }
        $openBills = $query->get()->map(function ($bill) {

            return [
                'id' => $bill->id,
                'invoice_number' => $bill->invoice_number,
                'table_number' => $bill->table_number,
                'customer_name' => $bill->customer_name,
                'total' => (float) $bill->total,
                'subtotal' => (float) $bill->subtotal,
                'order_type' => $bill->order_type ?? 'dine_in',
                'items_count' => $bill->details->sum('quantity'),
                'created_at' => $bill->created_at->format('Y-m-d H:i:s'),
                'time' => $bill->created_at->format('H:i'),
                'date' => $bill->created_at->format('d M Y'),
                'time_ago' => $bill->created_at->diffForHumans(),
                'details' => $bill->details->map(function ($d) {

                    return [
                        'id' => $d->id,
                        'product_id' => $d->product_id,
                        'name' => $d->product?->name ?? 'Menu',
                        'quantity' => (int) $d->quantity,
                        'price' => (float) $d->price,
                        'subtotal' => (float) $d->subtotal,
                        'notes' => $d->notes,
                        'addons' => $d->addons ?? [],
                    ];
                }),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $openBills,
        ]);
    }

    /**
     * Save / Hold Current Order as Open Bill.
     */

    public function saveOpenBill(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_type' => 'required|in:dine_in,take_away',
            'table_number' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:100',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'customer_phone' => 'nullable|string|max:30',
            'discount_percent' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0',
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
        ]);
        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Data Open Bill tidak valid.',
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
        $tableNumber = $request->input('table_number');
        $customerName = $request->input('customer_name');
        if (empty($tableNumber) && empty($customerName)) {

            return response()->json([
                'success' => false,
                'message' => 'Silakan pilih Nomor Meja atau isi Nama Pelanggan untuk Simpan Bill.',
            ], 422);
        }
        $activeShift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->first();
        DB::beginTransaction();
        try {
            $discountPercent = (float) $request->input('discount_percent', 0);
            $taxPercent = (float) $request->input('tax_percent', 0);
            $items = $request->input('items', []);
            $openBillId = $request->input('open_bill_id');
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += ((float) $item['price'] * (int) $item['quantity']);
            }
            $discountAmount = round(($subtotal * $discountPercent) / 100);
            $taxConfig = \App\Services\TaxService::getConfig();
            if ($taxConfig['enabled']) {
                $taxCalc = \App\Services\TaxService::calculate((float) $subtotal, $discountAmount, 0, $taxConfig);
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
                $total = max(0, (float) $subtotal - $discountAmount + $taxAmount);
            }
            $shiftId = $activeShift?->id;
            if ($openBillId) {
                $transaction = Transaction::find($openBillId);
                if (!$transaction || $transaction->status !== 'pending') {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Bill tidak ditemukan atau sudah selesai.',
                    ], 404);
                }
                $transaction->update([
                    'subtotal' => $subtotal,
                    'discount' => $discountAmount,
                    'tax' => $taxAmount,
                    'tax_name' => $taxName,
                    'tax_rate' => $taxRate,
                    'tax_mode' => $taxMode,
                    'total' => $total,
                    'order_type' => $request->input('order_type', 'dine_in'),
                    'table_number' => $tableNumber,
                    'customer_name' => $customerName,
                    'customer_id' => $request->input('customer_id'),
                    'customer_phone' => $request->input('customer_phone'),
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);
                $transaction->details()->delete();
            } else {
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
                    'paid' => 0,
                    'change' => 0,
                    'payment_method' => 'cash',
                    'order_type' => $request->input('order_type', 'dine_in'),
                    'table_number' => $tableNumber,
                    'customer_name' => $customerName,
                    'customer_id' => $request->input('customer_id'),
                    'customer_phone' => $request->input('customer_phone'),
                    'status' => 'pending',
                    'payment_status' => 'unpaid',
                ]);
            }
            foreach ($items as $item) {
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
                TransactionDetail::create([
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
            }
            DB::commit();
            $identifier = $transaction->table_number ? 'Meja ' . $transaction->table_number : ($transaction->customer_name ?: $transaction->invoice_number);

            return response()->json([
                'success' => true,
                'message' => "Pesanan {$identifier} berhasil disimpan (Open Bill).",
                'data' => [
                    'id' => $transaction->id,
                    'invoice_number' => $transaction->invoice_number,
                    'table_number' => $transaction->table_number,
                    'customer_name' => $transaction->customer_name,
                    'total' => (float) $transaction->total,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan Open Bill: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get specific Open Bill detail for resuming into cart.
     */

    public function getOpenBillDetail($id)
    {
        $transaction = Transaction::with(['details.product'])->find($id);
        if (!$transaction || $transaction->status !== 'pending') {

            return response()->json([
                'success' => false,
                'message' => 'Open Bill tidak ditemukan atau sudah selesai dibayar.',
            ], 404);
        }
        $items = $transaction->details->map(function ($d) {

            return [
                'id' => $d->id,
                'product_id' => $d->product_id,
                'name' => $d->product?->name ?? 'Menu',
                'price' => (float) $d->price,
                'harga_beli' => (float) $d->harga_beli,
                'quantity' => (int) $d->quantity,
                'subtotal' => (float) $d->subtotal,
                'notes' => $d->notes ?? '',
                'addons' => $d->addons ?? [],
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $transaction->id,
                'invoice_number' => $transaction->invoice_number,
                'order_type' => $transaction->order_type,
                'table_number' => $transaction->table_number,
                'customer_name' => $transaction->customer_name,
                'customer_id' => $transaction->customer_id,
                'customer_phone' => $transaction->customer_phone,
                'customer' => $transaction->customer ? [
                    'id' => $transaction->customer->id,
                    'name' => $transaction->customer->name,
                    'phone' => $transaction->customer->phone,
                    'points_balance' => (int) $transaction->customer->points_balance,
                ] : null,
                'subtotal' => (float) $transaction->subtotal,
                'discount' => (float) $transaction->discount,
                'tax' => (float) $transaction->tax,
                'total' => (float) $transaction->total,
                'items' => $items,
            ],
        ]);
    }

    /**
     * Cancel / Void Open Bill.
     */

    public function cancelOpenBill(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }
        $transaction = Transaction::find($id);
        if (!$transaction || $transaction->status !== 'pending') {

            return response()->json([
                'success' => false,
                'message' => 'Open Bill tidak ditemukan.',
            ], 404);
        }
        $transaction->update([
            'status' => 'cancelled',
            'payment_status' => 'failed',
            'cancelled_reason' => 'Dibatalkan Kasir via Mobile POS (Void Open Bill)',
            'cancelled_by' => $user->id,
            'cancelled_at' => now(),
        ]);
        if ($transaction->shift) {
            $transaction->shift->recalculateTotals();
        }
        $freshTx = $transaction->fresh(['details.product', 'user', 'shift', 'cancelledBy']);
        if ($freshTx) {
            app(\App\Services\TelegramService::class)->sendVoidNotification($freshTx);
        }

        return response()->json([
            'success' => true,
            'message' => "Bill {$transaction->invoice_number} berhasil dibatalkan.",
        ]);
    }

    /**
     * Today's Transactions History for Current Cashier.
     */
}
