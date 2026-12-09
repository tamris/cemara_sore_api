<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Transaction;

class TaxService
{
    public static function getConfig(?Setting $setting = null): array
    {
        $setting = $setting ?? Setting::first();

        $enabled = (bool) ($setting->tax_enabled ?? false);
        $name = trim((string) ($setting->tax_name ?? 'PB1'));
        if ($name === '') {
            $name = 'PB1';
        }
        $rate = max(0, min(100, (float) ($setting->tax_rate ?? 10)));
        $mode = ($setting->tax_mode ?? 'exclude') === 'include' ? 'include' : 'exclude';
        $showOnReceipt = (bool) ($setting->show_tax_receipt ?? true);

        return [
            'enabled' => $enabled,
            'name' => $name,
            'rate' => $rate,
            'mode' => $mode,
            'show_on_receipt' => $showOnReceipt,
        ];
    }

    /**
     * Hitung harga tampil/jual produk saat mode pajak = 'include' (Langsung ke Harga Produk).
     * Otomatis menambah tarif pajak & dibulatkan ke atas kelipatan Rp 500 tanpa mengubah harga dasar di DB.
     */
    public static function applyDisplayPrice(float $basePrice, ?array $config = null): float
    {
        $config = $config ?? self::getConfig();

        $enabled = (bool) ($config['enabled'] ?? false);
        $rate = max(0, min(100, (float) ($config['rate'] ?? 0)));
        $mode = ($config['mode'] ?? 'exclude') === 'include' ? 'include' : 'exclude';

        if (!$enabled || $mode !== 'include' || $rate <= 0 || $basePrice <= 0) {
            return $basePrice;
        }

        // Gunakan pembulatan 2 desimal sebelum ceil agar bebas error floating-point (misal 25000 * 1.10 = 27500.000000000004)
        $raw = round(($basePrice * (100 + $rate)) / 100, 2);

        return (float) (ceil($raw / 500) * 500);
    }

    /**
     * Hitung pajak & grand total secara konsisten untuk mode exclude maupun include.
     */
    public static function calculate(
        float $subtotal,
        float $discountAmount = 0,
        float $pointsDiscountAmount = 0,
        ?array $config = null
    ): array {
        $config = $config ?? self::getConfig();

        $enabled = (bool) ($config['enabled'] ?? false);
        $name = trim((string) ($config['name'] ?? 'PB1')) ?: 'PB1';
        $rate = max(0, min(100, (float) ($config['rate'] ?? 0)));
        $mode = ($config['mode'] ?? 'exclude') === 'include' ? 'include' : 'exclude';

        $netBeforeTax = max(0.0, $subtotal - $discountAmount - $pointsDiscountAmount);

        if (!$enabled || $rate <= 0 || $netBeforeTax <= 0) {
            return [
                'enabled' => $enabled,
                'name' => $name,
                'rate' => 0.0,
                'mode' => $mode,
                'dpp' => $netBeforeTax,
                'tax_amount' => 0.0,
                'total' => $netBeforeTax,
            ];
        }

        if ($mode === 'include') {
            // Harga produk sudah termasuk pajak -> Total Bayar tidak bertambah, pajak diekstrak dari total
            $taxAmount = round(($netBeforeTax * $rate) / (100 + $rate));
            $dpp = max(0.0, $netBeforeTax - $taxAmount);
            $total = $netBeforeTax;
        } else {
            // Mode exclude -> Pajak ditambahkan di atas subtotal bersih saat checkout
            $dpp = $netBeforeTax;
            $taxAmount = round(($netBeforeTax * $rate) / 100);
            $total = $netBeforeTax + $taxAmount;
        }

        return [
            'enabled' => true,
            'name' => $name,
            'rate' => $rate,
            'mode' => $mode,
            'dpp' => $dpp,
            'tax_amount' => $taxAmount,
            'total' => $total,
        ];
    }

    public static function formatRate(float $rate): string
    {
        if (abs($rate - round($rate)) < 0.001) {
            return (string) (int) round($rate);
        }

        return rtrim(rtrim(number_format($rate, 2, ',', '.'), '0'), ',');
    }

    /**
     * Format baris pajak untuk struk (browser & thermal). Mengembalikan null jika
     * toggle tampilkan pajak di struk dimatikan atau transaksi tidak punya pajak.
     */
    public static function formatReceiptLine(Transaction $transaction, ?Setting $setting = null): ?array
    {
        $setting = $setting ?? Setting::first();
        $showOnReceipt = (bool) ($setting->show_tax_receipt ?? true);

        if (!$showOnReceipt) {
            return null;
        }

        $rawTax = (float) ($transaction->tax ?? 0);
        if ($rawTax <= 0) {
            return null;
        }

        // Backward-compat untuk data lama yang menyimpan angka persen (<= 100) di kolom tax
        $taxRate = (float) ($transaction->tax_rate ?? 0);
        if ($taxRate <= 0 && $rawTax <= 100 && (float) $transaction->subtotal > 0) {
            $taxRate = $rawTax;
            $taxNominal = round(((float) $transaction->subtotal * $rawTax) / 100);
        } else {
            $taxNominal = $rawTax;
        }

        $taxName = trim((string) ($transaction->tax_name ?? ''));
        if ($taxName === '') {
            $taxName = trim((string) ($setting->tax_name ?? 'Pajak')) ?: 'Pajak';
        }

        $mode = ($transaction->tax_mode ?? 'exclude') === 'include' ? 'include' : 'exclude';
        $rateSuffix = $taxRate > 0 ? ' (' . self::formatRate($taxRate) . '%)' : '';

        if ($mode === 'include') {
            return [
                'label' => "Termasuk {$taxName}{$rateSuffix}",
                'amount' => $taxNominal,
                'prefix' => '',
                'mode' => 'include',
            ];
        }

        return [
            'label' => "{$taxName}{$rateSuffix}",
            'amount' => $taxNominal,
            'prefix' => '+',
            'mode' => 'exclude',
        ];
    }
}
