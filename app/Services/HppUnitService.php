<?php

namespace App\Services;

class HppUnitService
{
    public const WEIGHT_UNITS = ['gram' => 1.0, 'kg' => 1000.0];
    public const VOLUME_UNITS = ['ml' => 1.0, 'liter' => 1000.0];
    public const COUNT_UNITS = ['pcs' => 1.0, 'sachet' => 1.0];
    public const CONTAINER_UNITS = ['pack', 'botol', 'kaleng', 'dus'];

    public static function normalizeUnit(?string $unit): string
    {
        $u = strtolower(trim((string) $unit));

        return match ($u) {
            'g', 'gr', 'gram', 'grams' => 'gram',
            'kg', 'kilogram', 'kilo' => 'kg',
            'ml', 'mililiter', 'milliliter', 'cc' => 'ml',
            'l', 'lt', 'ltr', 'liter', 'litre' => 'liter',
            'pc', 'pcs', 'buah', 'butir', 'lembar', 'biji', 'unit' => 'pcs',
            'sachet', 'sct', 'sch', 'bungkus', 'bks' => 'sachet',
            'pack', 'pak' => 'pack',
            'botol', 'btl' => 'botol',
            'kaleng', 'klg', 'can' => 'kaleng',
            'dus', 'box', 'karton' => 'dus',
            default => $u ?: 'gram',
        };
    }

    public static function dimension(string $unit): string
    {
        $u = self::normalizeUnit($unit);

        if (isset(self::WEIGHT_UNITS[$u])) {
            return 'weight';
        }
        if (isset(self::VOLUME_UNITS[$u])) {
            return 'volume';
        }
        if ($u === 'pcs') {
            return 'pcs';
        }
        if ($u === 'sachet') {
            return 'sachet';
        }
        if (in_array($u, self::CONTAINER_UNITS, true)) {
            return 'container';
        }

        return 'unknown';
    }

    public static function label(string $unit): string
    {
        return match (self::normalizeUnit($unit)) {
            'gram' => 'Gram (gr)',
            'kg' => 'Kg',
            'ml' => 'Mililiter (ml)',
            'liter' => 'Liter',
            'pcs' => 'Pcs',
            'sachet' => 'Sachet',
            'pack' => 'Pack',
            'botol' => 'Botol',
            'kaleng' => 'Kaleng',
            'dus' => 'Dus',
            default => ucfirst($unit),
        };
    }

    /**
     * Auto-pilih satuan takaran yang cocok saat user mengganti satuan beli.
     * Mengembalikan null untuk satuan kemasan ambigu (pack/botol/kaleng/dus) agar warning tampil.
     */
    public static function recommendedTakaranForBuyUnit(string $buyUnit): ?string
    {
        return match (self::normalizeUnit($buyUnit)) {
            'kg', 'gram' => 'gram',
            'liter', 'ml' => 'ml',
            'pcs' => 'pcs',
            'sachet' => 'sachet',
            default => null,
        };
    }

    /**
     * Auto-pilih satuan beli default yang cocok saat user mengganti satuan takaran.
     */
    public static function recommendedBuyUnitForTakaran(string $takaranUnit): string
    {
        return match (self::normalizeUnit($takaranUnit)) {
            'gram', 'kg' => 'kg',
            'ml', 'liter' => 'liter',
            'pcs' => 'pcs',
            'sachet' => 'sachet',
            default => 'kg',
        };
    }

    /**
     * Validasi kecocokan satuan takaran & satuan beli, sekaligus hitung multiplier konversi.
     */
    public static function evaluate(string $takaranUnit, string $buyUnit): array
    {
        $u = self::normalizeUnit($takaranUnit);
        $b = self::normalizeUnit($buyUnit);

        $uDim = self::dimension($u);
        $bDim = self::dimension($b);

        // 1. Cocok di dimensi berat (gram <-> kg/gram)
        if ($uDim === 'weight' && $bDim === 'weight') {
            return [
                'compatible' => true,
                'multiplier' => self::WEIGHT_UNITS[$u] / self::WEIGHT_UNITS[$b],
                'warning' => null,
            ];
        }

        // 2. Cocok di dimensi volume (ml <-> liter/ml)
        if ($uDim === 'volume' && $bDim === 'volume') {
            return [
                'compatible' => true,
                'multiplier' => self::VOLUME_UNITS[$u] / self::VOLUME_UNITS[$b],
                'warning' => null,
            ];
        }

        // 3. Cocok di satuan hitung (pcs <-> pcs, sachet <-> sachet)
        if (($uDim === 'pcs' && $bDim === 'pcs') || ($uDim === 'sachet' && $bDim === 'sachet')) {
            return [
                'compatible' => true,
                'multiplier' => 1.0,
                'warning' => null,
            ];
        }

        // 4. Satuan beli berupa kemasan ambigu (Botol, Kaleng, Pack, Dus)
        if ($bDim === 'container') {
            $suggestedBuy = self::recommendedBuyUnitForTakaran($u);
            $hintDetail = match ($uDim) {
                'weight' => 'gram / kg',
                'volume' => 'ml / liter',
                'pcs' => 'total pcs per kemasan',
                default => self::label($suggestedBuy),
            };

            return [
                'compatible' => false,
                'multiplier' => 0.0,
                'warning' => [
                    'message' => 'Kemasan ' . self::label($b) . ' tidak punya ukuran pasti terhadap ' . self::label($u) . '. Masukkan isi bersih dalam ' . $hintDetail . ' agar modal akurat.',
                    'fix_field' => 'satuan_beli',
                    'fix_value' => $suggestedBuy,
                    'fix_label' => 'Ubah ke ' . self::label($suggestedBuy),
                ],
            ];
        }

        // 5. Bentrok dimensi langsung (misal ml vs Kg, gram vs Liter, pcs vs Kg)
        $suggestedTakaran = self::recommendedTakaranForBuyUnit($b);
        if ($suggestedTakaran !== null) {
            return [
                'compatible' => false,
                'multiplier' => 0.0,
                'warning' => [
                    'message' => 'Satuan takaran ' . self::label($u) . ' tidak cocok dengan satuan beli ' . self::label($b) . '. Sesuaikan agar hitungan modal tidak meleset.',
                    'fix_field' => 'satuan_takaran',
                    'fix_value' => $suggestedTakaran,
                    'fix_label' => 'Ubah takaran ke ' . self::label($suggestedTakaran),
                ],
            ];
        }

        $suggestedBuy = self::recommendedBuyUnitForTakaran($u);

        return [
            'compatible' => false,
            'multiplier' => 0.0,
            'warning' => [
                'message' => 'Satuan ' . self::label($u) . ' tidak cocok dengan ' . self::label($b) . '.',
                'fix_field' => 'satuan_beli',
                'fix_value' => $suggestedBuy,
                'fix_label' => 'Ubah beli ke ' . self::label($suggestedBuy),
            ],
        ];
    }

    /**
     * Normalisasi baris resep dari AI agar tidak pernah menghasilkan pasangan satuan yang bentrok
     * (misal Biji Kopi dengan takaran ml + beli Kg -> otomatis diperbaiki ke gram + kg).
     */
    public static function normalizeAiRow(array $item): array
    {
        $name = strtolower(trim((string) ($item['nama'] ?? '')));
        $takaranUnit = self::normalizeUnit($item['satuan_takaran'] ?? 'gram');
        $buyUnit = self::normalizeUnit($item['satuan_beli'] ?? 'kg');

        // Pastikan takaran_unit termasuk opsi valid dropdown takaran
        if (!in_array($takaranUnit, ['gram', 'ml', 'pcs', 'sachet'], true)) {
            $takaranUnit = match ($takaranUnit) {
                'kg' => 'gram',
                'liter' => 'ml',
                default => 'gram',
            };
        }

        // Jika pasangan bentrok, selaraskan berdasarkan satuan beli (atau petunjuk nama bahan)
        $eval = self::evaluate($takaranUnit, $buyUnit);
        if (!$eval['compatible']) {
            $isSolidHint = preg_match('/(kopi|biji|beans|bubuk|powder|gula pasir|matcha|cokelat|cocoa|es batu|ice|tepung|mentega|butter|keju|nasi|ayam|daging|mie|pasta|kentang|sosis|roti|croissant|brownies)/i', $name);
            $isLiquidHint = preg_match('/(susu|milk|sirup|syrup|air|water|madu|honey|krim|cream|saos|saus|minyak|oil|teh cair|extract)/i', $name);

            $recTakaran = self::recommendedTakaranForBuyUnit($buyUnit);
            if ($recTakaran !== null) {
                if ($isSolidHint && $recTakaran === 'ml' && !$isLiquidHint) {
                    $takaranUnit = 'gram';
                    $buyUnit = 'kg';
                } else {
                    $takaranUnit = $recTakaran;
                }
            } else {
                // Kemasan ambigu dari AI -> konversi ke satuan terukur berdasarkan takaran
                $buyUnit = self::recommendedBuyUnitForTakaran($takaranUnit);
            }
        }

        $item['satuan_takaran'] = $takaranUnit;
        $item['satuan_beli'] = $buyUnit;

        return $item;
    }
}
