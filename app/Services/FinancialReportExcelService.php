<?php

namespace App\Services;

use App\Models\Setting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\ChartColor;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FinancialReportExcelService
{
    private const COLOR_PINE = 'FF102F15';
    private const COLOR_PINE_LIGHT = 'FF1B4D24';
    private const COLOR_SAND = 'FFE8DFD1';
    private const COLOR_SAND_SOFT = 'FFF5F1EA';
    private const COLOR_CANVAS = 'FFF7F7F5';
    private const COLOR_EMERALD_BG = 'FFDCFCE7';
    private const COLOR_EMERALD_TXT = 'FF166534';
    private const COLOR_ROSE_TXT = 'FF991B1B';
    private const COLOR_BORDER = 'FFD6D3D1';
    private const COLOR_BORDER_LIGHT = 'FFE7E5E4';
    private const COLOR_MUTED = 'FF57534E';
    private const COLOR_DARK = 'FF1C1917';

    private const FMT_IDR = '"Rp "#,##0;("Rp "#,##0);"-"';
    private const FMT_NUM = '#,##0';
    private const FMT_PCT = '0.0%';

    /**
     * Bangun Spreadsheet Laporan Keuangan Multi-Sheet lengkap dengan Grafik Native Excel.
     */
    public function build(string $dateFrom, string $dateTo): Spreadsheet
    {
        $start = $dateFrom . ' 00:00:00';
        $end = $dateTo . ' 23:59:59';

        $shopName = Setting::first()?->shop_name ?? 'Cemara Sore';
        $periodLabel = Carbon::parse($dateFrom)->locale('id')->translatedFormat('d F Y')
            . ' – '
            . Carbon::parse($dateTo)->locale('id')->translatedFormat('d F Y');

        // 1. Ambil seluruh transaksi completed (sesuai scope ReportIndex & Dashboard)
        $transactions = Transaction::with(['user'])
            ->withSum('details', 'profit')
            ->withSum('details', 'quantity')
            ->withSum('details as details_sum_hpp', DB::raw('harga_beli * quantity'))
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->where(function ($q) {
                $q->where('order_source', '!=', 'self_order')
                  ->orWhere('payment_status', 'paid');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Transaksi void dalam periode (untuk transparansi audit P&L)
        $voidSummary = Transaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'cancelled')
            ->selectRaw('COUNT(*) as cnt, COALESCE(SUM(total), 0) as total_val')
            ->first();

        $txRows = [];
        $dailyMap = [];
        $paymentMap = [];
        $orderTypeMap = [];

        $grossSales = 0.0;
        $totalDiscount = 0.0;
        $totalTax = 0.0;
        $totalIncludeTax = 0.0;
        $totalOmzet = 0.0;
        $totalHpp = 0.0;
        $totalNetProfit = 0.0;
        $totalItemsSold = 0;

        foreach ($transactions as $tx) {
            $sub = (float) $tx->subtotal;
            $disc = (float) ($tx->discount ?? 0) + (float) ($tx->points_discount_amount ?? 0);
            $tax = (float) ($tx->tax ?? 0);
            $includeTax = ($tx->tax_mode === 'include') ? $tax : 0.0;
            $omzet = (float) $tx->total;
            $rawProfit = (float) ($tx->details_sum_profit ?? 0);
            $netProfit = max(0.0, round($rawProfit - $disc - $includeTax, 2));
            $hpp = round((float) ($tx->details_sum_hpp ?? 0), 2);
            $qty = (int) ($tx->details_sum_quantity ?? 0);

            $grossSales += $sub;
            $totalDiscount += $disc;
            $totalTax += $tax;
            $totalIncludeTax += $includeTax;
            $totalOmzet += $omzet;
            $totalHpp += $hpp;
            $totalNetProfit += $netProfit;
            $totalItemsSold += $qty;

            $payKey = strtoupper((string) ($tx->payment_method ?: 'CASH'));
            $payLabel = match ($payKey) {
                'CASH' => 'Cash (Tunai)',
                'QRIS' => 'QRIS',
                'TRANSFER' => 'Transfer Bank',
                default => ucfirst(strtolower($payKey)),
            };
            if (!isset($paymentMap[$payLabel])) {
                $paymentMap[$payLabel] = ['label' => $payLabel, 'count' => 0, 'total' => 0.0];
            }
            $paymentMap[$payLabel]['count']++;
            $paymentMap[$payLabel]['total'] += $omzet;

            $otKey = strtolower((string) ($tx->order_type ?: 'dine_in'));
            $otLabel = match ($otKey) {
                'dine_in' => 'Dine In',
                'take_away' => 'Take Away',
                'delivery' => 'Delivery',
                default => ucwords(str_replace('_', ' ', $otKey)),
            };
            if (!isset($orderTypeMap[$otLabel])) {
                $orderTypeMap[$otLabel] = ['label' => $otLabel, 'count' => 0, 'total' => 0.0];
            }
            $orderTypeMap[$otLabel]['count']++;
            $orderTypeMap[$otLabel]['total'] += $omzet;

            $dayKey = $tx->created_at->format('Y-m-d');
            if (!isset($dailyMap[$dayKey])) {
                $dailyMap[$dayKey] = [
                    'date' => $tx->created_at->copy()->startOfDay(),
                    'count' => 0,
                    'gross' => 0.0,
                    'discount' => 0.0,
                    'tax' => 0.0,
                    'omzet' => 0.0,
                    'hpp' => 0.0,
                    'profit' => 0.0,
                ];
            }
            $dailyMap[$dayKey]['count']++;
            $dailyMap[$dayKey]['gross'] += $sub;
            $dailyMap[$dayKey]['discount'] += $disc;
            $dailyMap[$dayKey]['tax'] += $tax;
            $dailyMap[$dayKey]['omzet'] += $omzet;
            $dailyMap[$dayKey]['hpp'] += $hpp;
            $dailyMap[$dayKey]['profit'] += $netProfit;

            $tableInfo = $otKey === 'dine_in'
                ? ($tx->table_number ? 'Meja ' . $tx->table_number : '-')
                : ($tx->customer_name ?: '-');

            $txRows[] = [
                'invoice' => $tx->invoice_number,
                'datetime' => $tx->created_at->format('d/m/Y H:i'),
                'cashier' => $tx->user?->name ?? 'Admin',
                'order_type' => $otLabel,
                'customer' => $tableInfo,
                'subtotal' => $sub,
                'discount' => $disc,
                'tax' => $tax,
                'omzet' => $omzet,
                'hpp' => $hpp,
                'profit' => $netProfit,
                'payment' => $payKey === 'CASH' ? 'Cash' : ($payKey === 'QRIS' ? 'QRIS' : ucfirst(strtolower($payKey))),
            ];
        }

        ksort($dailyMap);
        usort($paymentMap, fn ($a, $b) => $b['total'] <=> $a['total']);
        usort($orderTypeMap, fn ($a, $b) => $b['total'] <=> $a['total']);

        // 2. Performa Kategori & Menu dalam periode
        $menuPerfRows = DB::table('transaction_details as td')
            ->join('transactions as t', 't.id', '=', 'td.transaction_id')
            ->leftJoin('products as p', 'p.id', '=', 'td.product_id')
            ->leftJoin('categories as c', 'c.id', '=', 'p.category_id')
            ->whereBetween('t.created_at', [$start, $end])
            ->where('t.status', 'completed')
            ->where(function ($q) {
                $q->where('t.order_source', '!=', 'self_order')
                  ->orWhere('t.payment_status', 'paid');
            })
            ->select(
                DB::raw("COALESCE(p.name, 'Menu Terhapus') as product_name"),
                DB::raw("COALESCE(c.name, 'Tanpa Kategori') as category_name"),
                DB::raw('SUM(td.quantity) as qty_sold'),
                DB::raw('SUM(td.subtotal) as omzet'),
                DB::raw('SUM(td.harga_beli * td.quantity) as hpp'),
                DB::raw('SUM(td.profit) as profit')
            )
            ->groupBy('td.product_id', 'p.name', 'c.name')
            ->orderByDesc('omzet')
            ->get();

        $categoryPerfMap = [];
        foreach ($menuPerfRows as $m) {
            $cat = $m->category_name;
            if (!isset($categoryPerfMap[$cat])) {
                $categoryPerfMap[$cat] = [
                    'category' => $cat,
                    'qty' => 0,
                    'omzet' => 0.0,
                    'hpp' => 0.0,
                    'profit' => 0.0,
                ];
            }
            $categoryPerfMap[$cat]['qty'] += (int) $m->qty_sold;
            $categoryPerfMap[$cat]['omzet'] += (float) $m->omzet;
            $categoryPerfMap[$cat]['hpp'] += (float) $m->hpp;
            $categoryPerfMap[$cat]['profit'] += (float) $m->profit;
        }
        usort($categoryPerfMap, fn ($a, $b) => $b['omzet'] <=> $a['omzet']);

        // 3. Inisialisasi Spreadsheet & Default Theme
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator($shopName)
            ->setTitle("Laporan Keuangan {$shopName} ({$periodLabel})")
            ->setSubject('Laporan Keuangan & Analisis Penjualan');

        $spreadsheet->getDefaultStyle()->getFont()
            ->setName('Calibri')
            ->setSize(10)
            ->setColor(new Color(self::COLOR_DARK));

        $summarySheet = $spreadsheet->getActiveSheet();
        $summarySheet->setTitle('Ringkasan Keuangan');
        $summarySheet->getTabColor()->setARGB(self::COLOR_PINE);

        $dailySheet = $spreadsheet->createSheet();
        $dailySheet->setTitle('Rekap Harian');
        $dailySheet->getTabColor()->setARGB(self::COLOR_PINE_LIGHT);

        $menuSheet = $spreadsheet->createSheet();
        $menuSheet->setTitle('Performa Menu');
        $menuSheet->getTabColor()->setARGB('FFB09B7A');

        $txSheet = $spreadsheet->createSheet();
        $txSheet->setTitle('Rincian Transaksi');
        $txSheet->getTabColor()->setARGB('FF475569');

        $dailyLastRow = $this->buildDailySheet($dailySheet, $shopName, $periodLabel, $dailyMap);
        $catLastRow = $this->buildMenuSheet($menuSheet, $shopName, $periodLabel, $categoryPerfMap, $menuPerfRows);
        $this->buildTransactionSheet($txSheet, $shopName, $periodLabel, $txRows);

        $this->buildSummarySheet(
            $summarySheet,
            $shopName,
            $periodLabel,
            [
                'gross_sales' => $grossSales,
                'total_discount' => $totalDiscount,
                'total_tax' => $totalTax,
                'total_include_tax' => $totalIncludeTax,
                'total_omzet' => $totalOmzet,
                'total_hpp' => $totalHpp,
                'total_profit' => $totalNetProfit,
                'tx_count' => $transactions->count(),
                'items_sold' => $totalItemsSold,
                'void_count' => (int) ($voidSummary->cnt ?? 0),
                'void_total' => (float) ($voidSummary->total_val ?? 0),
            ],
            $paymentMap,
            $orderTypeMap,
            $dailyLastRow,
            count($dailyMap),
            $catLastRow,
            count($categoryPerfMap)
        );

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    public function saveTo(Spreadsheet $spreadsheet, string $target = 'php://output'): void
    {
        $writer = new Xlsx($spreadsheet);
        $writer->setIncludeCharts(true);
        $writer->setPreCalculateFormulas(true);
        $writer->save($target);
    }

    /**
     * SHEET 1: Ringkasan Keuangan (Compact 1-Screen Executive Layout + 3 Crisp Native Charts)
     */
    private function buildSummarySheet(
        Worksheet $sheet,
        string $shopName,
        string $periodLabel,
        array $pnl,
        array $paymentRows,
        array $orderTypeRows,
        int $dailyLastRow,
        int $dailyCount,
        int $catLastRow,
        int $catCount
    ): void {
        $sheet->setShowGridlines(false);
        $this->configurePrintLandscape($sheet);

        $widths = [
            'A' => 28,
            'B' => 17, // Dilebarkan agar 'Modal bahan baku' & 'Estimasi net profit' tampil penuh!
            'C' => 19,
            'D' => 13,
            'E' => 3,
            'F' => 14,
            'G' => 14,
            'H' => 14,
            'I' => 14,
            'J' => 14,
            'K' => 14,
            'L' => 14,
            'M' => 14,
        ];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // === BANNER HEADER (Row 1-3) ===
        $sheet->mergeCells('A1:M1');
        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A1', 'LAPORAN KEUANGAN — ' . strtoupper($shopName));
        $sheet->setCellValue('A2', 'Periode: ' . $periodLabel . '   |   Dicetak: ' . now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB');

        $sheet->getStyle('A1:M2')->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_PINE]],
            'font' => ['color' => ['argb' => 'FFFFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(15);
        $sheet->getStyle('A2')->getFont()->setSize(10)->getColor()->setARGB('FFD8CBB7');
        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension(3)->setRowHeight(10);

        // === 4 EXECUTIVE KPI SCORECARDS (Row 4-6) ===
        $cards = [
            ['A', 'C', 'TOTAL OMZET (PENJUALAN)', '=C14', self::FMT_IDR, self::COLOR_SAND_SOFT, self::COLOR_PINE],
            ['D', 'F', 'ESTIMASI HPP (MODAL)', '=C15', self::FMT_IDR, self::COLOR_CANVAS, self::COLOR_DARK],
            ['G', 'I', 'LABA BERSIH USAHA', '=C16', self::FMT_IDR, self::COLOR_EMERALD_BG, self::COLOR_EMERALD_TXT],
            ['J', 'M', 'MARGIN LABA BERSIH', '=C17', self::FMT_PCT, self::COLOR_SAND_SOFT, self::COLOR_PINE],
        ];
        $sheet->getRowDimension(4)->setRowHeight(18);
        $sheet->getRowDimension(5)->setRowHeight(28);
        $sheet->getRowDimension(6)->setRowHeight(16);

        foreach ($cards as [$cStart, $cEnd, $label, $formula, $fmt, $bg, $txtColor]) {
            $sheet->mergeCells("{$cStart}4:{$cEnd}4");
            $sheet->mergeCells("{$cStart}5:{$cEnd}5");
            $sheet->mergeCells("{$cStart}6:{$cEnd}6");

            $sheet->setCellValue("{$cStart}4", $label);
            $sheet->setCellValue("{$cStart}5", $formula);

            $subText = match ($label) {
                'TOTAL OMZET (PENJUALAN)' => number_format($pnl['tx_count'], 0, ',', '.') . ' transaksi selesai',
                'ESTIMASI HPP (MODAL)' => number_format($pnl['items_sold'], 0, ',', '.') . ' porsi/item terjual',
                'LABA BERSIH USAHA' => 'Setelah diskon & HPP aktual',
                default => 'Rata-rata Rp ' . number_format($pnl['tx_count'] > 0 ? round($pnl['total_omzet'] / $pnl['tx_count']) : 0, 0, ',', '.') . ' / nota',
            };
            $sheet->setCellValue("{$cStart}6", $subText);

            $sheet->getStyle("{$cStart}4:{$cEnd}6")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $bg]],
                'borders' => [
                    'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_BORDER]],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
            ]);
            $sheet->getStyle("{$cStart}4")->getFont()->setBold(true)->setSize(8.5)->getColor()->setARGB(self::COLOR_MUTED);
            $sheet->getStyle("{$cStart}5")->getFont()->setBold(true)->setSize(15)->getColor()->setARGB($txtColor);
            $sheet->getStyle("{$cStart}5")->getNumberFormat()->setFormatCode($fmt);
            $sheet->getStyle("{$cStart}6")->getFont()->setSize(8.5)->getColor()->setARGB(self::COLOR_MUTED);
        }

        $sheet->getRowDimension(7)->setRowHeight(12);

        // === TABLE 1 (A8:D21): LAPORAN LABA RUGI (P&L RINGKAS) ===
        $sheet->mergeCells('A8:D8');
        $sheet->setCellValue('A8', 'LAPORAN LABA RUGI RINGKAS (P&L)');
        $this->styleSectionHeader($sheet, 'A8:D8');
        $sheet->getRowDimension(8)->setRowHeight(24);

        $sheet->setCellValue('A9', 'Komponen Keuangan');
        $sheet->setCellValue('B9', 'Keterangan');
        $sheet->setCellValue('C9', 'Nominal (Rp)');
        $sheet->setCellValue('D9', 'Porsi');
        $this->styleSubHeader($sheet, 'A9:D9');
        $sheet->getRowDimension(9)->setRowHeight(20);

        $pnlRows = [
            10 => ['Penjualan Kotor (Gross Sales)', 'Subtotal menu', $pnl['gross_sales'], '=IFERROR(C10/C14,0)', self::FMT_IDR, false],
            11 => ['( - ) Diskon & Potongan Poin', 'Promo / voucher', $pnl['total_discount'], '=IFERROR(C11/C14,0)', self::FMT_IDR, false],
            12 => ['Penjualan Bersih (Net Sales)', 'Sebelum pajak', '=C10-C11', '=IFERROR(C12/C14,0)', self::FMT_IDR, true],
            13 => ['Pajak Terkumpul (Tax / PB1)', 'Pajak transaksi', $pnl['total_tax'], '=IFERROR(C13/C14,0)', self::FMT_IDR, false],
            14 => ['TOTAL OMZET (PENERIMAAN)', 'Total dibayar', $pnl['total_omzet'], '=IFERROR(C14/C14,0)', self::FMT_IDR, 'highlight_sand'],
            15 => ['( - ) Harga Pokok Penjualan (HPP)', 'Modal bahan baku', $pnl['total_hpp'], '=IFERROR(C15/C14,0)', self::FMT_IDR, false],
            16 => ['LABA BERSIH USAHA (PROFIT)', 'Estimasi net profit', $pnl['total_profit'], '=IFERROR(C16/C14,0)', self::FMT_IDR, 'highlight_green'],
            17 => ['Margin Laba Bersih (%)', 'Profit / Omzet', '=IFERROR(C16/C14,0)', '', self::FMT_PCT, true],
            18 => ['Rata-rata Nilai Transaksi (AOV)', 'Omzet / Nota', '=IFERROR(C14/C19,0)', '', self::FMT_IDR, false],
            19 => ['Total Transaksi Selesai', 'Nota lunas', $pnl['tx_count'], 'nota', self::FMT_NUM, false],
            20 => ['Total Item / Porsi Terjual', 'Volume produk', $pnl['items_sold'], 'porsi', self::FMT_NUM, false],
            21 => ['Transaksi Dibatalkan (Void)', $pnl['void_count'] . ' nota void', $pnl['void_total'], 'audit', self::FMT_IDR, 'muted'],
        ];

        foreach ($pnlRows as $r => [$label, $note, $val, $pctOrUnit, $fmt, $styleMode]) {
            $sheet->setCellValue("A{$r}", $label);
            $sheet->setCellValue("B{$r}", $note);
            $sheet->setCellValue("C{$r}", $val);
            $sheet->setCellValue("D{$r}", $pctOrUnit);
            $sheet->getRowDimension($r)->setRowHeight(20);

            $sheet->getStyle("C{$r}")->getNumberFormat()->setFormatCode($fmt);
            $sheet->getStyle("C{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("D{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("B{$r}")->getFont()->setSize(9)->getColor()->setARGB(self::COLOR_MUTED);

            if (is_string($pctOrUnit) && str_starts_with($pctOrUnit, '=')) {
                $sheet->getStyle("D{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            } else {
                $sheet->getStyle("D{$r}")->getFont()->setSize(9)->getColor()->setARGB(self::COLOR_MUTED);
            }

            if ($styleMode === 'highlight_sand') {
                $sheet->getStyle("A{$r}:D{$r}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => self::COLOR_PINE]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_SAND]],
                ]);
            } elseif ($styleMode === 'highlight_green') {
                $sheet->getStyle("A{$r}:D{$r}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['argb' => self::COLOR_EMERALD_TXT]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_EMERALD_BG]],
                ]);
            } elseif ($styleMode === 'muted') {
                $sheet->getStyle("A{$r}:D{$r}")->getFont()->getColor()->setARGB($pnl['void_count'] > 0 ? self::COLOR_ROSE_TXT : self::COLOR_MUTED);
            } elseif ($styleMode === true) {
                $sheet->getStyle("A{$r}:D{$r}")->getFont()->setBold(true);
                $sheet->getStyle("A{$r}:D{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_CANVAS);
            }
        }
        $this->styleTableGrid($sheet, 'A9:D21');

        // === TABLE 2 (A23:D..): METODE PEMBAYARAN ===
        $payHeaderRow = 23;
        $sheet->mergeCells("A{$payHeaderRow}:D{$payHeaderRow}");
        $sheet->setCellValue("A{$payHeaderRow}", 'RINGKASAN METODE PEMBAYARAN');
        $this->styleSectionHeader($sheet, "A{$payHeaderRow}:D{$payHeaderRow}");
        $sheet->getRowDimension($payHeaderRow)->setRowHeight(23);

        $payColHeader = $payHeaderRow + 1; // 24
        $sheet->setCellValue("A{$payColHeader}", 'Metode');
        $sheet->setCellValue("B{$payColHeader}", 'Jml Nota');
        $sheet->setCellValue("C{$payColHeader}", 'Nominal (Rp)');
        $sheet->setCellValue("D{$payColHeader}", 'Porsi (%)');
        $this->styleSubHeader($sheet, "A{$payColHeader}:D{$payColHeader}");
        $sheet->getRowDimension($payColHeader)->setRowHeight(19);

        $payStartRow = $payColHeader + 1; // 25
        $payList = !empty($paymentRows) ? $paymentRows : [['label' => 'Belum ada data', 'count' => 0, 'total' => 0.0]];
        $payLastDataRow = $payStartRow + count($payList) - 1;
        $payTotalRow = $payLastDataRow + 1;

        foreach ($payList as $idx => $pRow) {
            $r = $payStartRow + $idx;
            $sheet->setCellValue("A{$r}", $pRow['label']);
            $sheet->setCellValue("B{$r}", $pRow['count']);
            $sheet->setCellValue("C{$r}", $pRow['total']);
            $sheet->setCellValue("D{$r}", "=IFERROR(C{$r}/\$C\${$payTotalRow},0)");
            $sheet->getStyle("B{$r}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
            $sheet->getStyle("C{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("D{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("B{$r}:D{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getRowDimension($r)->setRowHeight(19);
        }

        $sheet->setCellValue("A{$payTotalRow}", 'TOTAL');
        $sheet->setCellValue("B{$payTotalRow}", "=SUM(B{$payStartRow}:B{$payLastDataRow})");
        $sheet->setCellValue("C{$payTotalRow}", "=SUM(C{$payStartRow}:C{$payLastDataRow})");
        $sheet->setCellValue("D{$payTotalRow}", "=IFERROR(SUM(D{$payStartRow}:D{$payLastDataRow}),0)");
        $this->styleTotalRow($sheet, "A{$payTotalRow}:D{$payTotalRow}");
        $sheet->getStyle("B{$payTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
        $sheet->getStyle("C{$payTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("D{$payTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("B{$payTotalRow}:D{$payTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($payTotalRow)->setRowHeight(21);
        $this->styleTableGrid($sheet, "A{$payColHeader}:D{$payTotalRow}");

        // === TABLE 3 (below Payment): TIPE PESANAN ===
        $otHeaderRow = $payTotalRow + 2;
        $sheet->mergeCells("A{$otHeaderRow}:D{$otHeaderRow}");
        $sheet->setCellValue("A{$otHeaderRow}", 'RINGKASAN TIPE PESANAN');
        $this->styleSectionHeader($sheet, "A{$otHeaderRow}:D{$otHeaderRow}");
        $sheet->getRowDimension($otHeaderRow)->setRowHeight(23);

        $otColHeader = $otHeaderRow + 1;
        $sheet->setCellValue("A{$otColHeader}", 'Tipe Pesanan');
        $sheet->setCellValue("B{$otColHeader}", 'Jml Nota');
        $sheet->setCellValue("C{$otColHeader}", 'Nominal (Rp)');
        $sheet->setCellValue("D{$otColHeader}", 'Porsi (%)');
        $this->styleSubHeader($sheet, "A{$otColHeader}:D{$otColHeader}");
        $sheet->getRowDimension($otColHeader)->setRowHeight(19);

        $otStartRow = $otColHeader + 1;
        $otList = !empty($orderTypeRows) ? $orderTypeRows : [['label' => 'Belum ada data', 'count' => 0, 'total' => 0.0]];
        $otLastDataRow = $otStartRow + count($otList) - 1;
        $otTotalRow = $otLastDataRow + 1;

        foreach ($otList as $idx => $oRow) {
            $r = $otStartRow + $idx;
            $sheet->setCellValue("A{$r}", $oRow['label']);
            $sheet->setCellValue("B{$r}", $oRow['count']);
            $sheet->setCellValue("C{$r}", $oRow['total']);
            $sheet->setCellValue("D{$r}", "=IFERROR(C{$r}/\$C\${$otTotalRow},0)");
            $sheet->getStyle("B{$r}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
            $sheet->getStyle("C{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("D{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("B{$r}:D{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getRowDimension($r)->setRowHeight(19);
        }

        $sheet->setCellValue("A{$otTotalRow}", 'TOTAL');
        $sheet->setCellValue("B{$otTotalRow}", "=SUM(B{$otStartRow}:B{$otLastDataRow})");
        $sheet->setCellValue("C{$otTotalRow}", "=SUM(C{$otStartRow}:C{$otLastDataRow})");
        $sheet->setCellValue("D{$otTotalRow}", "=IFERROR(SUM(D{$otStartRow}:D{$otLastDataRow}),0)");
        $this->styleTotalRow($sheet, "A{$otTotalRow}:D{$otTotalRow}");
        $sheet->getStyle("B{$otTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
        $sheet->getStyle("C{$otTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("D{$otTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("B{$otTotalRow}:D{$otTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($otTotalRow)->setRowHeight(21);
        $this->styleTableGrid($sheet, "A{$otColHeader}:D{$otTotalRow}");

        // === ATTACH 3 NATIVE INTERACTIVE EXCEL CHARTS (Right Side: F8:M37) ===
        if ($dailyCount > 0) {
            $dailyFirstRow = 5;
            $barLabels = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Rekap Harian'!\$G\$4", null, 1),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Rekap Harian'!\$I\$4", null, 1),
            ];
            $barCategories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Rekap Harian'!\$A\${$dailyFirstRow}:\$A\${$dailyLastRow}", null, $dailyCount),
            ];
            $barValues = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "'Rekap Harian'!\$G\${$dailyFirstRow}:\$G\${$dailyLastRow}", null, $dailyCount, [], null, '102F15'),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "'Rekap Harian'!\$I\${$dailyFirstRow}:\$I\${$dailyLastRow}", null, $dailyCount, [], null, '2E7D32'),
            ];

            $barSeries = new DataSeries(
                DataSeries::TYPE_BARCHART,
                DataSeries::GROUPING_CLUSTERED,
                range(0, count($barValues) - 1),
                $barLabels,
                $barCategories,
                $barValues
            );
            $barSeries->setPlotDirection(DataSeries::DIRECTION_COL);

            $barChart = new Chart(
                'chart_daily_trend',
                new Title('Tren Omzet & Laba Bersih Harian'),
                new Legend(Legend::POSITION_TOP, null, false),
                new PlotArea(null, [$barSeries]),
                true,
                DataSeries::EMPTY_AS_ZERO
            );
            $barChart->setTopLeftPosition('F8');
            $barChart->setBottomRightPosition('M21');
            $sheet->addChart($barChart);
        }

        if (!empty($paymentRows)) {
            $payCount = count($paymentRows);
            // Palet medium-cerah harmonis Cemara Sore agar teks persentase selalu 100% terbaca jelas!
            $pieColors = array_slice(['52B788', 'D8CBB7', 'E9B872', '94A3B8', '74C69D'], 0, $payCount);
            $pieLabels = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Ringkasan Keuangan'!\$C\${$payColHeader}", null, 1),
            ];
            $pieCategories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Ringkasan Keuangan'!\$A\${$payStartRow}:\$A\${$payLastDataRow}", null, $payCount),
            ];
            $pieValues = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "'Ringkasan Keuangan'!\$C\${$payStartRow}:\$C\${$payLastDataRow}", null, $payCount, [], null, $pieColors),
            ];

            $pieSeries = new DataSeries(
                DataSeries::TYPE_PIECHART,
                null,
                [0],
                $pieLabels,
                $pieCategories,
                $pieValues
            );

            $pieLayout = new Layout();
            $pieLayout->setShowPercent(true);
            $pieLayout->setShowVal(false);
            $pieLayout->setShowCatName(false);
            $pieLayout->setShowSerName(false);
            $pieLayout->setLabelFontColor(new ChartColor('1C1917'));

            $payChart = new Chart(
                'chart_payment_pie',
                new Title('Proporsi Metode Pembayaran'),
                new Legend(Legend::POSITION_BOTTOM, null, false),
                new PlotArea($pieLayout, [$pieSeries]),
                true,
                DataSeries::EMPTY_AS_ZERO
            );
            $payChart->setTopLeftPosition('F23');
            $payChart->setBottomRightPosition('I37');
            $sheet->addChart($payChart);
        }

        if ($catCount > 0) {
            $catFirstRow = 6;
            // Palet medium-cerah harmonis agar angka % di setiap potongan donut terbaca tajam!
            $catPalette = ['52B788', '95D5B2', 'D8CBB7', 'E9B872', '94A3B8', '74C69D', 'CBD5E1', 'F4A261'];
            $catColors = [];
            for ($i = 0; $i < $catCount; $i++) {
                $catColors[] = $catPalette[$i % count($catPalette)];
            }

            $catLabels = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Performa Menu'!\$C\$5", null, 1),
            ];
            $catCategories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "'Performa Menu'!\$A\${$catFirstRow}:\$A\${$catLastRow}", null, $catCount),
            ];
            $catValues = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "'Performa Menu'!\$C\${$catFirstRow}:\$C\${$catLastRow}", null, $catCount, [], null, $catColors),
            ];

            $catSeries = new DataSeries(
                DataSeries::TYPE_DONUTCHART,
                null,
                [0],
                $catLabels,
                $catCategories,
                $catValues
            );

            $catLayout = new Layout();
            $catLayout->setShowPercent(true);
            $catLayout->setShowVal(false);
            $catLayout->setShowCatName(false);
            $catLayout->setShowSerName(false);
            $catLayout->setLabelFontColor(new ChartColor('1C1917'));

            $catChart = new Chart(
                'chart_category_donut',
                new Title('Kontribusi Omzet per Kategori'),
                new Legend(Legend::POSITION_BOTTOM, null, false),
                new PlotArea($catLayout, [$catSeries]),
                true,
                DataSeries::EMPTY_AS_ZERO
            );
            $catChart->setTopLeftPosition('J23');
            $catChart->setBottomRightPosition('M37');
            $sheet->addChart($catChart);
        }
    }

    /**
     * SHEET 2: Rekap Harian (Tanggal singkat '01 Des' agar rapi di tabel & grafik!)
     */
    private function buildDailySheet(Worksheet $sheet, string $shopName, string $periodLabel, array $dailyMap): int
    {
        $this->configurePrintLandscape($sheet);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(4, 4);

        $sheet->mergeCells('A1:K1');
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A1', 'REKAP KEUANGAN HARIAN — ' . strtoupper($shopName));
        $sheet->setCellValue('A2', 'Periode: ' . $periodLabel);
        $this->styleBanner($sheet, 'A1:K2');

        $headers = [
            'A' => ['Tanggal', 12],
            'B' => ['Hari', 12],
            'C' => ['Jml Nota', 11],
            'D' => ['Penjualan Kotor', 18],
            'E' => ['Diskon', 15],
            'F' => ['Pajak', 14],
            'G' => ['Total Omzet', 19],
            'H' => ['HPP (Modal)', 18],
            'I' => ['Laba Bersih', 19],
            'J' => ['Margin (%)', 12],
            'K' => ['Rata-rata / Nota', 18],
        ];

        foreach ($headers as $col => [$title, $width]) {
            $sheet->setCellValue("{$col}4", $title);
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $this->styleTableHeader($sheet, 'A4:K4');
        $sheet->getRowDimension(4)->setRowHeight(24);
        $sheet->freezePane('A5');

        $startRow = 5;
        $r = $startRow;
        foreach ($dailyMap as $d) {
            $sheet->setCellValue("A{$r}", $d['date']->locale('id')->translatedFormat('d M'));
            $sheet->setCellValue("B{$r}", $d['date']->locale('id')->translatedFormat('l'));
            $sheet->setCellValue("C{$r}", $d['count']);
            $sheet->setCellValue("D{$r}", $d['gross']);
            $sheet->setCellValue("E{$r}", $d['discount']);
            $sheet->setCellValue("F{$r}", $d['tax']);
            $sheet->setCellValue("G{$r}", $d['omzet']);
            $sheet->setCellValue("H{$r}", $d['hpp']);
            $sheet->setCellValue("I{$r}", $d['profit']);
            $sheet->setCellValue("J{$r}", "=IFERROR(I{$r}/G{$r},0)");
            $sheet->setCellValue("K{$r}", "=IFERROR(G{$r}/C{$r},0)");

            $sheet->getStyle("A{$r}:B{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("C{$r}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
            $sheet->getStyle("D{$r}:I{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("J{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("K{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("C{$r}:K{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("I{$r}")->getFont()->setBold(true)->getColor()->setARGB(self::COLOR_EMERALD_TXT);

            if (($r - $startRow) % 2 === 1) {
                $sheet->getStyle("A{$r}:K{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_CANVAS);
            }
            $sheet->getRowDimension($r)->setRowHeight(20);
            $r++;
        }

        $lastDataRow = max($startRow, $r - 1);
        $totalRow = empty($dailyMap) ? $startRow : ($lastDataRow + 1);

        $sheet->setCellValue("A{$totalRow}", 'GRAND TOTAL');
        $sheet->mergeCells("A{$totalRow}:B{$totalRow}");
        if (!empty($dailyMap)) {
            foreach (['C', 'D', 'E', 'F', 'G', 'H', 'I'] as $col) {
                $sheet->setCellValue("{$col}{$totalRow}", "=SUM({$col}{$startRow}:{$col}{$lastDataRow})");
            }
            $sheet->setCellValue("J{$totalRow}", "=IFERROR(I{$totalRow}/G{$totalRow},0)");
            $sheet->setCellValue("K{$totalRow}", "=IFERROR(G{$totalRow}/C{$totalRow},0)");
        } else {
            foreach (['C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'] as $col) {
                $sheet->setCellValue("{$col}{$totalRow}", 0);
            }
        }
        $this->styleTotalRow($sheet, "A{$totalRow}:K{$totalRow}");
        $sheet->getStyle("C{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
        $sheet->getStyle("D{$totalRow}:I{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("J{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("K{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("C{$totalRow}:K{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($totalRow)->setRowHeight(23);

        $this->styleTableGrid($sheet, "A4:K{$totalRow}");
        $sheet->setAutoFilter("A4:K{$lastDataRow}");

        return $lastDataRow;
    }

    /**
     * SHEET 3: Performa Kategori & Menu
     */
    private function buildMenuSheet(Worksheet $sheet, string $shopName, string $periodLabel, array $categoryMap, $menuRows): int
    {
        $this->configurePrintLandscape($sheet);

        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->setCellValue('A1', 'PERFORMA KATEGORI & MENU — ' . strtoupper($shopName));
        $sheet->setCellValue('A2', 'Periode: ' . $periodLabel);
        $this->styleBanner($sheet, 'A1:I2');

        $widths = ['A' => 26, 'B' => 24, 'C' => 18, 'D' => 17, 'E' => 19, 'F' => 17, 'G' => 18, 'H' => 13, 'I' => 13];
        foreach ($widths as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        // Section A: Ringkasan Kategori (Row 4..)
        $sheet->mergeCells('A4:G4');
        $sheet->setCellValue('A4', 'RINGKASAN PENJUALAN PER KATEGORI');
        $this->styleSectionHeader($sheet, 'A4:G4');
        $sheet->getRowDimension(4)->setRowHeight(23);

        $catHeaders = ['A' => 'Kategori', 'B' => 'Qty Terjual', 'C' => 'Total Omzet', 'D' => 'Estimasi HPP', 'E' => 'Laba Kotor Menu', 'F' => 'Margin (%)', 'G' => 'Porsi Omzet'];
        foreach ($catHeaders as $col => $title) {
            $sheet->setCellValue("{$col}5", $title);
        }
        $this->styleSubHeader($sheet, 'A5:G5');
        $sheet->getRowDimension(5)->setRowHeight(20);

        $catStartRow = 6;
        $catList = !empty($categoryMap) ? $categoryMap : [['category' => 'Belum ada data', 'qty' => 0, 'omzet' => 0.0, 'hpp' => 0.0, 'profit' => 0.0]];
        $catLastRow = $catStartRow + count($catList) - 1;
        $catTotalRow = $catLastRow + 1;

        foreach ($catList as $idx => $c) {
            $r = $catStartRow + $idx;
            $sheet->setCellValue("A{$r}", $c['category']);
            $sheet->setCellValue("B{$r}", $c['qty']);
            $sheet->setCellValue("C{$r}", $c['omzet']);
            $sheet->setCellValue("D{$r}", $c['hpp']);
            $sheet->setCellValue("E{$r}", $c['profit']);
            $sheet->setCellValue("F{$r}", "=IFERROR(E{$r}/C{$r},0)");
            $sheet->setCellValue("G{$r}", "=IFERROR(C{$r}/\$C\${$catTotalRow},0)");

            $sheet->getStyle("B{$r}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
            $sheet->getStyle("C{$r}:E{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("F{$r}:G{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("B{$r}:G{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getRowDimension($r)->setRowHeight(20);
        }

        $sheet->setCellValue("A{$catTotalRow}", 'TOTAL KATEGORI');
        $sheet->setCellValue("B{$catTotalRow}", "=SUM(B{$catStartRow}:B{$catLastRow})");
        $sheet->setCellValue("C{$catTotalRow}", "=SUM(C{$catStartRow}:C{$catLastRow})");
        $sheet->setCellValue("D{$catTotalRow}", "=SUM(D{$catStartRow}:D{$catLastRow})");
        $sheet->setCellValue("E{$catTotalRow}", "=SUM(E{$catStartRow}:E{$catLastRow})");
        $sheet->setCellValue("F{$catTotalRow}", "=IFERROR(E{$catTotalRow}/C{$catTotalRow},0)");
        $sheet->setCellValue("G{$catTotalRow}", "=IFERROR(SUM(G{$catStartRow}:G{$catLastRow}),0)");
        $this->styleTotalRow($sheet, "A{$catTotalRow}:G{$catTotalRow}");
        $sheet->getStyle("B{$catTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
        $sheet->getStyle("C{$catTotalRow}:E{$catTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("F{$catTotalRow}:G{$catTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("B{$catTotalRow}:G{$catTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($catTotalRow)->setRowHeight(22);
        $this->styleTableGrid($sheet, "A5:G{$catTotalRow}");

        // Section B: Performa Detail per Produk / Menu
        $menuSecRow = $catTotalRow + 2;
        $sheet->mergeCells("A{$menuSecRow}:I{$menuSecRow}");
        $sheet->setCellValue("A{$menuSecRow}", 'PERINGKAT PERFORMA MENU (TERURUT BERDASARKAN OMZET)');
        $this->styleSectionHeader($sheet, "A{$menuSecRow}:I{$menuSecRow}");
        $sheet->getRowDimension($menuSecRow)->setRowHeight(23);

        $menuHeadRow = $menuSecRow + 1;
        $mHeaders = [
            'A' => 'Nama Menu',
            'B' => 'Kategori',
            'C' => 'Qty Terjual',
            'D' => 'Harga Rata-rata',
            'E' => 'Total Omzet',
            'F' => 'Estimasi HPP',
            'G' => 'Laba Menu',
            'H' => 'Margin (%)',
            'I' => 'Porsi Omzet',
        ];
        foreach ($mHeaders as $col => $title) {
            $sheet->setCellValue("{$col}{$menuHeadRow}", $title);
        }
        $this->styleSubHeader($sheet, "A{$menuHeadRow}:I{$menuHeadRow}");
        $sheet->getRowDimension($menuHeadRow)->setRowHeight(20);

        $menuStartRow = $menuHeadRow + 1;
        $r = $menuStartRow;
        $menuTotalRow = $menuRows->isEmpty() ? $menuStartRow : ($menuStartRow + $menuRows->count());

        foreach ($menuRows as $idx => $m) {
            $sheet->setCellValue("A{$r}", $m->product_name);
            $sheet->setCellValue("B{$r}", $m->category_name);
            $sheet->setCellValue("C{$r}", (int) $m->qty_sold);
            $sheet->setCellValue("D{$r}", "=IFERROR(E{$r}/C{$r},0)");
            $sheet->setCellValue("E{$r}", (float) $m->omzet);
            $sheet->setCellValue("F{$r}", (float) $m->hpp);
            $sheet->setCellValue("G{$r}", (float) $m->profit);
            $sheet->setCellValue("H{$r}", "=IFERROR(G{$r}/E{$r},0)");
            $sheet->setCellValue("I{$r}", "=IFERROR(E{$r}/\$E\${$menuTotalRow},0)");

            $sheet->getStyle("C{$r}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
            $sheet->getStyle("D{$r}:G{$r}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("H{$r}:I{$r}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("C{$r}:I{$r}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("G{$r}")->getFont()->setBold(true)->getColor()->setARGB(self::COLOR_EMERALD_TXT);

            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$r}:I{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_CANVAS);
            }
            $sheet->getRowDimension($r)->setRowHeight(20);
            $r++;
        }

        $menuLastDataRow = max($menuStartRow, $r - 1);
        $sheet->setCellValue("A{$menuTotalRow}", 'TOTAL SEMUA MENU');
        $sheet->mergeCells("A{$menuTotalRow}:B{$menuTotalRow}");
        if ($menuRows->isNotEmpty()) {
            $sheet->setCellValue("C{$menuTotalRow}", "=SUM(C{$menuStartRow}:C{$menuLastDataRow})");
            $sheet->setCellValue("D{$menuTotalRow}", "=IFERROR(E{$menuTotalRow}/C{$menuTotalRow},0)");
            $sheet->setCellValue("E{$menuTotalRow}", "=SUM(E{$menuStartRow}:E{$menuLastDataRow})");
            $sheet->setCellValue("F{$menuTotalRow}", "=SUM(F{$menuStartRow}:F{$menuLastDataRow})");
            $sheet->setCellValue("G{$menuTotalRow}", "=SUM(G{$menuStartRow}:G{$menuLastDataRow})");
            $sheet->setCellValue("H{$menuTotalRow}", "=IFERROR(G{$menuTotalRow}/E{$menuTotalRow},0)");
            $sheet->setCellValue("I{$menuTotalRow}", "=IFERROR(SUM(I{$menuStartRow}:I{$menuLastDataRow}),0)");
        } else {
            foreach (['C', 'D', 'E', 'F', 'G', 'H', 'I'] as $col) {
                $sheet->setCellValue("{$col}{$menuTotalRow}", 0);
            }
        }
        $this->styleTotalRow($sheet, "A{$menuTotalRow}:I{$menuTotalRow}");
        $sheet->getStyle("C{$menuTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_NUM);
        $sheet->getStyle("D{$menuTotalRow}:G{$menuTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("H{$menuTotalRow}:I{$menuTotalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("C{$menuTotalRow}:I{$menuTotalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($menuTotalRow)->setRowHeight(22);
        $this->styleTableGrid($sheet, "A{$menuHeadRow}:I{$menuTotalRow}");

        return $catLastRow;
    }

    /**
     * SHEET 4: Rincian Transaksi (Audit Ledger)
     */
    private function buildTransactionSheet(Worksheet $sheet, string $shopName, string $periodLabel, array $txRows): void
    {
        $this->configurePrintLandscape($sheet);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(4, 4);

        $sheet->mergeCells('A1:M1');
        $sheet->mergeCells('A2:M2');
        $sheet->setCellValue('A1', 'RINCIAN TRANSAKSI PENJUALAN — ' . strtoupper($shopName));
        $sheet->setCellValue('A2', 'Periode: ' . $periodLabel . '   |   Total ' . number_format(count($txRows), 0, ',', '.') . ' transaksi selesai');
        $this->styleBanner($sheet, 'A1:M2');

        $headers = [
            'A' => ['No. Invoice', 20],
            'B' => ['Tanggal & Jam', 16],
            'C' => ['Kasir', 14],
            'D' => ['Tipe', 12],
            'E' => ['Meja / Pelanggan', 18],
            'F' => ['Subtotal', 16],
            'G' => ['Diskon', 14],
            'H' => ['Pajak', 14],
            'I' => ['Total Omzet', 17],
            'J' => ['HPP (Modal)', 16],
            'K' => ['Laba Bersih', 17],
            'L' => ['Margin', 10],
            'M' => ['Pembayaran', 13],
        ];
        foreach ($headers as $col => [$title, $width]) {
            $sheet->setCellValue("{$col}4", $title);
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $this->styleTableHeader($sheet, 'A4:M4');
        $sheet->getRowDimension(4)->setRowHeight(24);
        $sheet->freezePane('A5');

        $startRow = 5;
        $r = $startRow;
        foreach ($txRows as $idx => $row) {
            $sheet->setCellValue("A{$r}", $row['invoice']);
            $sheet->setCellValue("B{$r}", $row['datetime']);
            $sheet->setCellValue("C{$r}", $row['cashier']);
            $sheet->setCellValue("D{$r}", $row['order_type']);
            $sheet->setCellValue("E{$r}", $row['customer']);
            $sheet->setCellValue("F{$r}", $row['subtotal']);
            $sheet->setCellValue("G{$r}", $row['discount']);
            $sheet->setCellValue("H{$r}", $row['tax']);
            $sheet->setCellValue("I{$r}", $row['omzet']);
            $sheet->setCellValue("J{$r}", $row['hpp']);
            $sheet->setCellValue("K{$r}", $row['profit']);
            $sheet->setCellValue("L{$r}", "=IFERROR(K{$r}/I{$r},0)");
            $sheet->setCellValue("M{$r}", $row['payment']);

            if ($idx % 2 === 1) {
                $sheet->getStyle("A{$r}:L{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::COLOR_CANVAS);
            }

            $payBg = match (strtolower($row['payment'])) {
                'qris' => 'FFE0F2FE',
                'transfer' => 'FFDCFCE7',
                default => 'FFF1F5F9',
            };
            $sheet->getStyle("M{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($payBg);
            $sheet->getRowDimension($r)->setRowHeight(19);
            $r++;
        }

        $lastDataRow = max($startRow, $r - 1);
        if (!empty($txRows)) {
            $sheet->getStyle("B{$startRow}:D{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("M{$startRow}:M{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F{$startRow}:K{$lastDataRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
            $sheet->getStyle("L{$startRow}:L{$lastDataRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
            $sheet->getStyle("F{$startRow}:L{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("K{$startRow}:K{$lastDataRow}")->getFont()->getColor()->setARGB(self::COLOR_EMERALD_TXT);
        }

        $totalRow = empty($txRows) ? $startRow : ($lastDataRow + 1);
        $sheet->setCellValue("A{$totalRow}", 'GRAND TOTAL');
        $sheet->mergeCells("A{$totalRow}:E{$totalRow}");
        if (!empty($txRows)) {
            foreach (['F', 'G', 'H', 'I', 'J', 'K'] as $col) {
                $sheet->setCellValue("{$col}{$totalRow}", "=SUM({$col}{$startRow}:{$col}{$lastDataRow})");
            }
            $sheet->setCellValue("L{$totalRow}", "=IFERROR(K{$totalRow}/I{$totalRow},0)");
        } else {
            foreach (['F', 'G', 'H', 'I', 'J', 'K', 'L'] as $col) {
                $sheet->setCellValue("{$col}{$totalRow}", 0);
            }
        }
        $this->styleTotalRow($sheet, "A{$totalRow}:M{$totalRow}");
        $sheet->getStyle("F{$totalRow}:K{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_IDR);
        $sheet->getStyle("L{$totalRow}")->getNumberFormat()->setFormatCode(self::FMT_PCT);
        $sheet->getStyle("F{$totalRow}:L{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($totalRow)->setRowHeight(23);

        $this->styleTableGrid($sheet, "A4:M{$totalRow}");
        $sheet->setAutoFilter("A4:M{$lastDataRow}");
    }

    private function styleBanner(Worksheet $sheet, string $range): void
    {
        $parts = explode(':', $range);
        $topLeft = $parts[0];
        $secondRowCell = preg_replace('/\d+/', '2', $topLeft);

        $sheet->getStyle($range)->applyFromArray([
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_PINE]],
            'font' => ['color' => ['argb' => 'FFFFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
        $sheet->getStyle($topLeft)->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle($secondRowCell)->getFont()->setSize(10)->getColor()->setARGB('FFD8CBB7');
        $sheet->getRowDimension(1)->setRowHeight(26);
        $sheet->getRowDimension(2)->setRowHeight(19);
        $sheet->getRowDimension(3)->setRowHeight(8);
    }

    private function styleSectionHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_PINE]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'indent' => 1],
        ]);
    }

    private function styleTableHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_PINE]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    private function styleSubHeader(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 9.5, 'color' => ['argb' => self::COLOR_PINE]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_SAND]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    private function styleTotalRow(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => self::COLOR_PINE]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => self::COLOR_SAND]],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_PINE]],
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['argb' => self::COLOR_PINE]],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
    }

    private function styleTableGrid(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_BORDER_LIGHT]],
                'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_BORDER]],
            ],
        ]);
    }

    private function configurePrintLandscape(Worksheet $sheet): void
    {
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0);
        $sheet->getSheetView()->setZoomScale(95);
    }
}
