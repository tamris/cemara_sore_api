<?php

namespace App\Livewire\Analytics;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Analisis Bisnis - Cemara Sore')]
class AnalyticsIndex extends Component
{
    public string $period = 'this_month'; // 7days | this_month | last_month | all
    public string $hourlyMetric = 'transactions'; // transactions | revenue

    public function setPeriod(string $period): void
    {
        if (in_array($period, ['7days', 'this_month', 'last_month', 'all'], true)) {
            $this->period = $period;
        }
    }

    public function setHourlyMetric(string $metric): void
    {
        if (in_array($metric, ['transactions', 'revenue'], true)) {
            $this->hourlyMetric = $metric;
        }
    }

    private function applyCompletedScope($query)
    {
        return $query->where('transactions.status', 'completed')
            ->where(function ($q) {
                $q->where('transactions.order_source', '!=', 'self_order')
                  ->orWhere('transactions.payment_status', 'paid');
            });
    }

    private function resolvePeriodWindow(): array
    {
        $now = now();

        if ($this->period === '7days') {
            $start = $now->copy()->subDays(6)->startOfDay();
            $end = $now->copy()->endOfDay();

            return [
                'start' => $start,
                'end' => $end,
                'title' => '7 Hari Terakhir',
                'rangeLabel' => $start->translatedFormat('d M') . ' – ' . $end->translatedFormat('d M Y'),
            ];
        }

        if ($this->period === 'last_month') {
            $start = $now->copy()->subMonthNoOverflow()->startOfMonth();
            $end = $now->copy()->subMonthNoOverflow()->endOfMonth();

            return [
                'start' => $start,
                'end' => $end,
                'title' => 'Bulan Lalu',
                'rangeLabel' => $start->translatedFormat('d M') . ' – ' . $end->translatedFormat('d M Y'),
            ];
        }

        if ($this->period === 'all') {
            $firstTx = $this->applyCompletedScope(Transaction::query())->min('created_at');
            $lastTx = $this->applyCompletedScope(Transaction::query())->max('created_at');
            $start = $firstTx ? Carbon::parse($firstTx)->startOfDay() : $now->copy()->startOfMonth();
            $end = $lastTx ? Carbon::parse($lastTx)->endOfDay() : $now->copy()->endOfDay();

            return [
                'start' => $start,
                'end' => $end,
                'title' => 'Semua Data',
                'rangeLabel' => $start->translatedFormat('d M Y') . ' – ' . $end->translatedFormat('d M Y'),
            ];
        }

        // Default: Bulan Ini (sinkron dengan Dashboard & Laporan)
        $start = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $hasFullMonth = $this->applyCompletedScope(
            Transaction::whereBetween('transactions.created_at', [$now->copy()->addSecond(), $monthEnd])
        )->exists();
        $end = $hasFullMonth ? $monthEnd : $now->copy()->endOfDay();

        return [
            'start' => $start,
            'end' => $end,
            'title' => 'Bulan Ini',
            'rangeLabel' => $start->translatedFormat('d M') . ' – ' . $end->translatedFormat('d M Y'),
        ];
    }

    public function render()
    {
        $window = $this->resolvePeriodWindow();
        $start = $window['start'];
        $end = $window['end'];

        // 1. Ambil transaksi selesai yang ringan (1 query cepat, bebas beda dialek MySQL vs SQLite)
        $transactions = $this->applyCompletedScope(
            Transaction::whereBetween('transactions.created_at', [$start, $end])
        )
            ->select([
                'transactions.id',
                'transactions.total',
                'transactions.discount',
                'transactions.points_discount_amount',
                'transactions.tax',
                'transactions.tax_mode',
                'transactions.order_type',
                'transactions.payment_method',
                'transactions.created_at',
            ])
            ->get();

        $totalTransactions = $transactions->count();
        $totalRevenue = (float) $transactions->sum('total');

        // 2. Aggregasi Jam Ramai (Peak Hours), Hari dalam Seminggu, Tipe Pesanan & Metode Pembayaran
        $hourlyCounts = [];
        $hourlyRevenues = [];
        $minHour = 8;
        $maxHour = 22;

        // 1=Senin .. 7=Minggu (ISO dayOfWeekIso)
        $weekdayRevenues = array_fill(1, 7, 0.0);
        $weekdayCounts = array_fill(1, 7, 0);
        $weekdayDistinctDates = array_fill(1, 7, []);

        $orderTypes = [
            'dine_in' => ['label' => 'Dine In', 'count' => 0, 'revenue' => 0.0],
            'take_away' => ['label' => 'Take Away', 'count' => 0, 'revenue' => 0.0],
            'delivery' => ['label' => 'Delivery', 'count' => 0, 'revenue' => 0.0],
        ];

        $paymentMethods = [
            'qris' => ['label' => 'QRIS', 'count' => 0, 'revenue' => 0.0],
            'cash' => ['label' => 'Tunai', 'count' => 0, 'revenue' => 0.0],
            'transfer' => ['label' => 'Transfer', 'count' => 0, 'revenue' => 0.0],
        ];

        foreach ($transactions as $tx) {
            $ts = $tx->created_at instanceof Carbon ? $tx->created_at : Carbon::parse($tx->created_at);
            $hour = (int) $ts->format('G');
            $isoDay = (int) $ts->dayOfWeekIso;
            $dateKey = $ts->format('Y-m-d');
            $amount = (float) $tx->total;

            if ($hour < $minHour) $minHour = $hour;
            if ($hour > $maxHour) $maxHour = $hour;

            $hourlyCounts[$hour] = ($hourlyCounts[$hour] ?? 0) + 1;
            $hourlyRevenues[$hour] = ($hourlyRevenues[$hour] ?? 0.0) + $amount;

            $weekdayRevenues[$isoDay] += $amount;
            $weekdayCounts[$isoDay] += 1;
            $weekdayDistinctDates[$isoDay][$dateKey] = true;

            $oType = $tx->order_type ?: 'dine_in';
            if (!isset($orderTypes[$oType])) {
                $orderTypes[$oType] = ['label' => ucfirst(str_replace('_', ' ', $oType)), 'count' => 0, 'revenue' => 0.0];
            }
            $orderTypes[$oType]['count']++;
            $orderTypes[$oType]['revenue'] += $amount;

            $pMethod = strtolower((string) ($tx->payment_method ?: 'cash'));
            if (!isset($paymentMethods[$pMethod])) {
                $paymentMethods[$pMethod] = ['label' => strtoupper($pMethod), 'count' => 0, 'revenue' => 0.0];
            }
            $paymentMethods[$pMethod]['count']++;
            $paymentMethods[$pMethod]['revenue'] += $amount;
        }

        // Susun array grafik per jam
        $hourlyLabels = [];
        $hourlySeriesCounts = [];
        $hourlySeriesRevenues = [];
        $peakHourIdx = -1;
        $peakHourValue = -1;
        $peakHourSummary = ['slot' => '-', 'count' => 0, 'revenue' => 0.0];

        for ($h = $minHour; $h <= $maxHour; $h++) {
            $cnt = (int) ($hourlyCounts[$h] ?? 0);
            $rev = round((float) ($hourlyRevenues[$h] ?? 0.0));
            $hourlyLabels[] = sprintf('%02d:00', $h);
            $hourlySeriesCounts[] = $cnt;
            $hourlySeriesRevenues[] = $rev;

            $metricVal = $this->hourlyMetric === 'revenue' ? $rev : $cnt;
            if ($metricVal > $peakHourValue && $cnt > 0) {
                $peakHourValue = $metricVal;
                $peakHourIdx = count($hourlyLabels) - 1;
            }
            if ($cnt > $peakHourSummary['count'] || ($cnt === $peakHourSummary['count'] && $rev > $peakHourSummary['revenue'])) {
                $nextH = ($h + 1) % 24;
                $peakHourSummary = [
                    'slot' => sprintf('%02d:00 – %02d:00', $h, $nextH),
                    'count' => $cnt,
                    'revenue' => $rev,
                ];
            }
        }

        // Susun array grafik per hari dalam seminggu (rata-rata omzet per hari aktif agar adil di bulan dengan jumlah hari berbeda)
        $dayShortNames = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $dayFullNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

        $weekdayLabels = [];
        $weekdayAvgRevenues = [];
        $weekdayTxCounts = [];
        $busiestDayIdx = -1;
        $busiestDayAvg = -1.0;
        $busiestDaySummary = ['day' => '-', 'avgRevenue' => 0.0, 'totalCount' => 0, 'daysObserved' => 0];

        for ($d = 1; $d <= 7; $d++) {
            $daysCount = count($weekdayDistinctDates[$d]);
            $avgRev = $daysCount > 0 ? round($weekdayRevenues[$d] / $daysCount) : 0.0;
            $weekdayLabels[] = $dayShortNames[$d];
            $weekdayAvgRevenues[] = $avgRev;
            $weekdayTxCounts[] = $weekdayCounts[$d];

            if ($avgRev > $busiestDayAvg && $weekdayCounts[$d] > 0) {
                $busiestDayAvg = $avgRev;
                $busiestDayIdx = $d - 1;
                $busiestDaySummary = [
                    'day' => $dayFullNames[$d],
                    'avgRevenue' => $avgRev,
                    'totalCount' => $weekdayCounts[$d],
                    'daysObserved' => $daysCount,
                ];
            }
        }

        // 3. Detail Item, Kontribusi Kategori & Ranking Profit Menu
        $itemRows = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->leftJoin('products', 'transaction_details.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('transactions.status', 'completed')
            ->where(function ($q) {
                $q->where('transactions.order_source', '!=', 'self_order')
                  ->orWhere('transactions.payment_status', 'paid');
            })
            ->whereBetween('transactions.created_at', [$start, $end])
            ->select([
                'transaction_details.product_id',
                'products.name as product_name',
                'categories.name as category_name',
                DB::raw('SUM(transaction_details.quantity) as total_qty'),
                DB::raw('SUM(transaction_details.subtotal) as total_sales'),
                DB::raw('SUM(transaction_details.profit) as total_profit'),
            ])
            ->groupBy('transaction_details.product_id', 'products.name', 'categories.name')
            ->get();

        $totalItemsSold = (int) $itemRows->sum('total_qty');
        $avgOrderValue = $totalTransactions > 0 ? round($totalRevenue / $totalTransactions) : 0;
        $avgItemsPerOrder = $totalTransactions > 0 ? round($totalItemsSold / $totalTransactions, 1) : 0;

        // Kontribusi Kategori
        $categoryMap = [];
        $totalCategorySales = 0.0;
        foreach ($itemRows as $row) {
            $catName = $row->category_name ?: 'Lainnya';
            if (!isset($categoryMap[$catName])) {
                $categoryMap[$catName] = ['name' => $catName, 'sales' => 0.0, 'profit' => 0.0, 'qty' => 0];
            }
            $categoryMap[$catName]['sales'] += (float) $row->total_sales;
            $categoryMap[$catName]['profit'] += (float) $row->total_profit;
            $categoryMap[$catName]['qty'] += (int) $row->total_qty;
            $totalCategorySales += (float) $row->total_sales;
        }
        usort($categoryMap, fn ($a, $b) => $b['sales'] <=> $a['sales']);

        $categoryLabels = array_column($categoryMap, 'name');
        $categorySales = array_map(fn ($c) => round($c['sales']), $categoryMap);
        $categoryProfits = array_map(fn ($c) => round($c['profit']), $categoryMap);
        $categoryBreakdown = array_map(function ($c) use ($totalCategorySales) {
            $c['share'] = $totalCategorySales > 0 ? round(($c['sales'] / $totalCategorySales) * 100, 1) : 0;
            return $c;
        }, $categoryMap);

        // Top 5 Menu Penyumbang Profit Terbesar
        $topProfitMenus = $itemRows
            ->sortByDesc('total_profit')
            ->take(5)
            ->map(function ($row) {
                $sales = (float) $row->total_sales;
                $profit = (float) $row->total_profit;
                return [
                    'name' => $row->product_name ?: 'Menu Terhapus',
                    'category' => $row->category_name ?: '-',
                    'qty' => (int) $row->total_qty,
                    'sales' => $sales,
                    'profit' => $profit,
                    'margin' => $sales > 0 ? round(($profit / $sales) * 100, 1) : 0,
                ];
            })
            ->values();

        // 5 Menu Aktif Paling Jarang Dipesan (termasuk yang 0 terjual di periode ini!)
        $soldByProductId = $itemRows->keyBy('product_id');
        $slowMovingMenus = Product::with('category')
            ->where('is_active', true)
            ->get()
            ->map(function ($product) use ($soldByProductId) {
                $stat = $soldByProductId->get($product->id);
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category->name ?? '-',
                    'qty' => (int) ($stat->total_qty ?? 0),
                    'sales' => (float) ($stat->total_sales ?? 0),
                    'price' => (float) $product->price,
                ];
            })
            ->sortBy([
                ['qty', 'asc'],
                ['sales', 'asc'],
                ['name', 'asc'],
            ])
            ->take(5)
            ->values();

        // Format Order Types & Payment Methods dengan persentase
        $orderTypeList = collect($orderTypes)
            ->map(function ($row) use ($totalTransactions) {
                $row['share'] = $totalTransactions > 0 ? round(($row['count'] / $totalTransactions) * 100, 1) : 0;
                return $row;
            })
            ->sortByDesc('count')
            ->values();

        $dominantOrderType = $orderTypeList->first() ?? ['label' => '-', 'count' => 0, 'share' => 0, 'revenue' => 0];

        $paymentList = collect($paymentMethods)
            ->filter(fn ($row) => $row['count'] > 0 || in_array($row['label'], ['QRIS', 'Tunai', 'Transfer'], true))
            ->map(function ($row) use ($totalTransactions) {
                $row['share'] = $totalTransactions > 0 ? round(($row['count'] / $totalTransactions) * 100, 1) : 0;
                return $row;
            })
            ->sortByDesc('count')
            ->values();

        return view('livewire.analytics.analytics-index', [
            'periodTitle' => $window['title'],
            'periodRangeLabel' => $window['rangeLabel'],
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'totalItemsSold' => $totalItemsSold,
            'peakHourSummary' => $peakHourSummary,
            'busiestDaySummary' => $busiestDaySummary,
            'avgOrderValue' => $avgOrderValue,
            'avgItemsPerOrder' => $avgItemsPerOrder,
            'dominantOrderType' => $dominantOrderType,
            'hourlyPayload' => [
                'metric' => $this->hourlyMetric,
                'labels' => $hourlyLabels,
                'values' => $this->hourlyMetric === 'revenue' ? $hourlySeriesRevenues : $hourlySeriesCounts,
                'peakIndex' => $peakHourIdx,
            ],
            'weekdayPayload' => [
                'labels' => $weekdayLabels,
                'values' => $weekdayAvgRevenues,
                'counts' => $weekdayTxCounts,
                'busiestIndex' => $busiestDayIdx,
            ],
            'categoryPayload' => [
                'labels' => $categoryLabels,
                'sales' => $categorySales,
                'profits' => $categoryProfits,
            ],
            'categoryBreakdown' => $categoryBreakdown,
            'orderTypeList' => $orderTypeList,
            'paymentList' => $paymentList,
            'topProfitMenus' => $topProfitMenus,
            'slowMovingMenus' => $slowMovingMenus,
        ]);
    }
}
