<?php

namespace App\Http\Controllers\Api\Pos\Concerns;

use App\Models\CashierShift;
use App\Models\Setting;
use App\Models\Transaction;
use App\Services\ReceiptPrintService;

trait FormatsPosPayloads
{
    protected function formatShiftData(CashierShift $shift): array
    {

        return [
            'id' => $shift->id,
            'user_id' => $shift->user_id,
            'status' => $shift->status,
            'start_time' => $shift->start_time?->format('Y-m-d H:i:s'),
            'end_time' => $shift->end_time?->format('Y-m-d H:i:s'),
            'starting_cash' => (float) $shift->starting_cash,
            'cash_sales' => (float) $shift->cash_sales,
            'qris_sales' => (float) $shift->qris_sales,
            'transfer_sales' => (float) $shift->transfer_sales,
            'total_cash_in' => (float) ($shift->total_cash_in ?? 0),
            'total_cash_out' => (float) ($shift->total_cash_out ?? 0),
            'non_cash_sales' => (float) ($shift->qris_sales + $shift->transfer_sales),
            'total_sales' => (float) $shift->total_sales,
            'total_transactions' => (int) $shift->total_transactions,
            'expected_cash' => (float) $shift->expected_cash,
            'actual_cash' => !is_null($shift->actual_cash) ? (float) $shift->actual_cash : null,
            'difference' => !is_null($shift->difference) ? (float) $shift->difference : 0,
            'notes' => $shift->notes ?? '',
        ];
    }

    /**
     * Helper: Build Customer Receipt Payload for 58mm Printer (ESC/POS compatible).
     */

    protected function buildCustomerReceiptPayload(Transaction $transaction): array
    {
        $setting = Setting::first();
        $items = $transaction->details->map(function ($d) {

            return [
                'name' => $d->product?->name ?? 'Menu',
                'quantity' => (int) $d->quantity,
                'price' => (float) $d->price,
                'subtotal' => (float) $d->subtotal,
                'notes' => $d->notes ?? '',
                'addons' => $d->addons ?? [],
            ];
        })->toArray();

        // Native ESC/POS Binary Base64 for Bluetooth Thermal Printers
        $escposRaw = ReceiptPrintService::buildTransactionEscPos($transaction, $setting);
        $escposBase64 = base64_encode($escposRaw);
        $claimUrl = null;
        if (empty($transaction->customer_phone) && !empty($transaction->claim_token) && $transaction->points_earned > 0) {
            $claimUrl = \App\Services\LoyaltyService::getClaimUrl($transaction->claim_token);
        }

        return [
            'header' => [
                'shop_name' => $setting->shop_name ?? 'POS Cafe',
                'address' => $setting->address ?? '',
                'phone' => $setting->phone ?? '',
            ],
            'transaction_id' => $transaction->id,
            'invoice_number' => $transaction->invoice_number,
            'order_number' => $transaction->order_number,
            'date' => $transaction->created_at->format('d/m/Y H:i'),
            'cashier_name' => $transaction->user?->name ?? 'Kasir',
            'order_type' => strtoupper(str_replace('_', ' ', $transaction->order_type)),
            'table_number' => $transaction->table_number ? 'Meja ' . $transaction->table_number : null,
            'customer_name' => $transaction->customer_name ?? null,
            'customer_phone' => $transaction->customer_phone ?? null,
            'items' => $items,
            'summary' => [
                'subtotal' => (float) $transaction->subtotal,
                'discount' => (float) $transaction->discount,
                'tax' => (\App\Services\TaxService::getConfig($setting)['show_on_receipt'] ?? false)
                    ? (float) $transaction->tax
                    : 0.0,
                'tax_label' => (\App\Services\TaxService::getConfig($setting)['name'] ?? 'Pajak'),
                'show_tax_on_receipt' => (bool) (\App\Services\TaxService::getConfig($setting)['show_on_receipt'] ?? false),
                'points_discount' => (float) ($transaction->points_discount_amount ?? 0),
                'total' => (float) $transaction->total,
                'payment_method' => strtoupper($transaction->payment_method),
                'paid' => (float) $transaction->paid,
                'change' => (float) $transaction->change,
            ],
            'loyalty' => [
                'customer_id' => $transaction->customer_id,
                'customer_name' => $transaction->customer_name,
                'customer_phone' => $transaction->customer_phone,
                'points_earned' => (int) $transaction->points_earned,
                'points_redeemed' => (int) $transaction->points_redeemed,
                'points_discount_amount' => (float) $transaction->points_discount_amount,
                'claim_token' => $transaction->claim_token,
                'claim_url' => $claimUrl,
            ],
            'footer' => [
                'message' => $setting->receipt_footer ?? 'Terima Kasih Atas Kunjungannya!',
                'wifi_name' => $setting->wifi_name ?? '',
                'wifi_password' => $setting->wifi_password ?? '',
            'point_enabled' => (bool) ($setting->point_enabled ?? true),
            'point_spend_per_point' => (int) ($setting->point_spend_per_point ?? 10000),
            'point_exchange_rate' => (int) ($setting->point_exchange_rate ?? 1000),
            'point_min_redeem' => (int) ($setting->point_min_redeem ?? 5),
            ],
            'paper_width' => 58,
            'escpos_base64' => $escposBase64,
            'rawbt_base64' => $escposBase64,
        ];
    }

    /**
     * Helper: Build Shift Report Receipt Payload for 58mm Printer.
     */

    protected function buildShiftReportReceipt(CashierShift $shift): array
    {
        $setting = Setting::first();

        return [
            'type' => 'SHIFT_REPORT',
            'header' => [
                'shop_name' => $setting->shop_name ?? 'POS Cafe',
                'title' => 'REKAP TUTUP SHIFT KASIR',
            ],
            'cashier_name' => $shift->user?->name ?? 'Kasir',
            'start_time' => $shift->start_time?->format('d/m/Y H:i'),
            'end_time' => $shift->end_time?->format('d/m/Y H:i'),
            'summary' => [
                'starting_cash' => (float) $shift->starting_cash,
                'cash_sales' => (float) $shift->cash_sales,
                'qris_sales' => (float) $shift->qris_sales,
                'transfer_sales' => (float) $shift->transfer_sales,
                'non_cash_sales' => (float) ($shift->qris_sales + $shift->transfer_sales),
                'total_sales' => (float) $shift->total_sales,
                'total_transactions' => (int) $shift->total_transactions,
                'total_cash_in' => (float) ($shift->total_cash_in ?? 0),
                'total_cash_out' => (float) ($shift->total_cash_out ?? 0),
                'expected_cash' => (float) $shift->expected_cash,
                'actual_cash' => (float) $shift->actual_cash,
                'difference' => (float) $shift->difference,
            ],
            'notes' => $shift->notes ?? '',
            'paper_width' => 58,
        ];
    }

    /**
     * Get Menu & Category Availability List.
     */
}
