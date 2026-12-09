<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app')]
#[Title('Dashboard - Cemara Sore')]
class Dashboard extends Component
{
    public string $period = 'today'; // today | 7days | month

    public $totalCategories;
    public $todayTransactions;
    public $todayRevenue;
    public $recentTransactions;
    public $topProducts;
    public $todayProfit;
    public $todayItemsSold;
    public $paymentMethodStats;
    public $itemsSoldGrowth;
    public $transactionsGrowth;
    public $revenueGrowth;
    public $profitGrowth;

    public float $profitMargin = 0;
    public float $avgOrderValue = 0;
    public string $periodTitle = 'Hari Ini';
    public string $periodRangeLabel = '';
    public string $comparisonLabel = 'vs kemarin';
    public string $chartSubtitle = 'Omset 7 hari terakhir';
    public string $paymentSubtitle = 'Proporsi transaksi hari ini';
    public string $topProductsSubtitle = 'Hari ini';

    public function setPeriod(string $period): void
    {
        if (!in_array($period, ['today', '7days', 'month'], true)) {
            return;
        }

        $this->period = $period;
    }

    #[On('transaction-created')]
    public function refreshDashboard()
    {
        $this->loadDashboardData();
    }

    private function applyCompletedScope($query)
    {
        return $query->where('transactions.status', 'completed')
            ->where(function ($q) {
                $q->where('transactions.order_source', '!=', 'self_order')
                  ->orWhere('transactions.payment_status', 'paid');
            });
    }

    private function resolvePeriodWindows(): array
    {
        $now = now();

        if ($this->period === '7days') {
            $currentStart = $now->copy()->subDays(6)->startOfDay();
            $currentEnd = $now->copy()->endOfDay();
            $prevStart = $now->copy()->subDays(13)->startOfDay();
            $prevEnd = $now->copy()->subDays(7)->endOfDay();

            return [
                'currentStart' => $currentStart,
                'currentEnd' => $currentEnd,
                'prevStart' => $prevStart,
                'prevEnd' => $prevEnd,
                'periodTitle' => '7 Hari Terakhir',
                'periodRangeLabel' => $currentStart->translatedFormat('d M') . ' – ' . $currentEnd->translatedFormat('d M Y'),
                'comparisonLabel' => 'vs 7 hari sebelumnya',
                'chartSubtitle' => 'Omset 7 hari terakhir',
                'paymentSubtitle' => 'Proporsi 7 hari terakhir',
                'topProductsSubtitle' => '7 hari terakhir',
            ];
        }

        if ($this->period === 'month') {
            $currentStart = $now->copy()->startOfMonth();
            $monthEnd = $now->copy()->endOfMonth();
            $hasFullMonthData = $this->applyCompletedScope(
                Transaction::whereBetween('transactions.created_at', [$now->copy()->addSecond(), $monthEnd])
            )->exists();

            $currentEnd = $hasFullMonthData ? $monthEnd : $now->copy();
            $prevStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
            $prevEnd = $hasFullMonthData
                ? $now->copy()->subMonthNoOverflow()->endOfMonth()
                : $now->copy()->subMonthNoOverflow();

            return [
                'currentStart' => $currentStart,
                'currentEnd' => $currentEnd,
                'prevStart' => $prevStart,
                'prevEnd' => $prevEnd,
                'hasFullMonthData' => $hasFullMonthData,
                'periodTitle' => 'Bulan Ini',
                'periodRangeLabel' => $currentStart->translatedFormat('d M') . ' – ' . $currentEnd->translatedFormat('d M Y'),
                'comparisonLabel' => $hasFullMonthData
                    ? 'vs bulan lalu'
                    : 'vs bulan lalu (s.d. tgl ' . $prevEnd->format('d') . ')',
                'chartSubtitle' => 'Omset harian ' . $now->translatedFormat('F Y'),
                'paymentSubtitle' => 'Proporsi bulan ' . $now->translatedFormat('F Y'),
                'topProductsSubtitle' => 'Bulan ini',
            ];
        }

        // Default: Hari Ini (pakai full-day jika ada transaksi sesudah jam sekarang, selain itu apple-to-apple s.d. jam sekarang)
        $currentStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $hasLaterTodayData = $this->applyCompletedScope(
            Transaction::whereBetween('transactions.created_at', [$now->copy()->addSecond(), $todayEnd])
        )->exists();

        $currentEnd = $hasLaterTodayData ? $todayEnd : $now->copy();
        $prevStart = $now->copy()->subDay()->startOfDay();
        $prevEnd = $hasLaterTodayData ? $now->copy()->subDay()->endOfDay() : $now->copy()->subDay();

        return [
            'currentStart' => $currentStart,
            'currentEnd' => $currentEnd,
            'prevStart' => $prevStart,
            'prevEnd' => $prevEnd,
            'hasFullMonthData' => false,
            'periodTitle' => 'Hari Ini',
            'periodRangeLabel' => $now->translatedFormat('l, d F Y'),
            'comparisonLabel' => $hasLaterTodayData
                ? 'vs kemarin'
                : 'vs kemarin s.d. ' . $now->format('H:i'),
            'chartSubtitle' => 'Omset 7 hari terakhir',
            'paymentSubtitle' => 'Proporsi transaksi hari ini',
            'topProductsSubtitle' => 'Hari ini',
        ];
    }

    private function aggregateWindow(Carbon $start, Carbon $end): array
    {
        $base = $this->applyCompletedScope(
            Transaction::whereBetween('transactions.created_at', [$start, $end])
        );

        $transactions = (clone $base)->count();
        $revenue = (float) (clone $base)->sum('transactions.total');

        $itemsSold = (int) (clone $base)
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->sum('transaction_details.quantity');

        $rawProfit = (float) (clone $base)
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->sum('transaction_details.profit');

        $discountImpact = (float) (clone $base)
            ->sum(DB::raw("COALESCE(transactions.discount, 0) + COALESCE(transactions.points_discount_amount, 0) + CASE WHEN transactions.tax_mode = 'include' THEN COALESCE(transactions.tax, 0) ELSE 0 END"));

        $profit = max(0, $rawProfit - $discountImpact);

        return [
            'transactions' => $transactions,
            'revenue' => $revenue,
            'itemsSold' => $itemsSold,
            'profit' => $profit,
        ];
    }

    public function loadDashboardData()
    {
        $window = $this->resolvePeriodWindows();

        $this->periodTitle = $window['periodTitle'];
        $this->periodRangeLabel = $window['periodRangeLabel'];
        $this->comparisonLabel = $window['comparisonLabel'];
        $this->chartSubtitle = $window['chartSubtitle'];
        $this->paymentSubtitle = $window['paymentSubtitle'];
        $this->topProductsSubtitle = $window['topProductsSubtitle'];

        $this->totalCategories = Category::count();

        $current = $this->aggregateWindow($window['currentStart'], $window['currentEnd']);
        $previous = $this->aggregateWindow($window['prevStart'], $window['prevEnd']);

        $this->todayTransactions = $current['transactions'];
        $this->todayRevenue = $current['revenue'];
        $this->todayItemsSold = $current['itemsSold'];
        $this->todayProfit = $current['profit'];

        $this->profitMargin = $this->todayRevenue > 0
            ? round(($this->todayProfit / $this->todayRevenue) * 100, 1)
            : 0;

        $this->avgOrderValue = $this->todayTransactions > 0
            ? round($this->todayRevenue / $this->todayTransactions)
            : 0;

        $this->itemsSoldGrowth = $this->calculateGrowth($current['itemsSold'], $previous['itemsSold']);
        $this->transactionsGrowth = $this->calculateGrowth($current['transactions'], $previous['transactions']);
        $this->revenueGrowth = $this->calculateGrowth($current['revenue'], $previous['revenue']);
        $this->profitGrowth = $this->calculateGrowth($current['profit'], $previous['profit']);

        $this->recentTransactions = $this->applyCompletedScope(
            Transaction::with('user')
        )
            ->latest('transactions.created_at')
            ->take(5)
            ->get();

        // Top 5 Produk Terlaris pada periode terpilih
        $topSoldRows = DB::table('transaction_details')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'completed')
            ->where(function ($q) {
                $q->where('transactions.order_source', '!=', 'self_order')
                  ->orWhere('transactions.payment_status', 'paid');
            })
            ->whereBetween('transactions.created_at', [$window['currentStart'], $window['currentEnd']])
            ->select('transaction_details.product_id', DB::raw('SUM(transaction_details.quantity) as total_sold'))
            ->groupBy('transaction_details.product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $productIds = $topSoldRows->pluck('product_id')->all();
        $productsMap = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        $this->topProducts = $topSoldRows->map(function ($row) use ($productsMap) {
            $product = $productsMap->get($row->product_id);
            if (!$product) {
                return null;
            }
            $product->total_sold = (int) $row->total_sold;
            return $product;
        })->filter()->values();

        $this->paymentMethodStats = $this->applyCompletedScope(
            Transaction::whereBetween('transactions.created_at', [$window['currentStart'], $window['currentEnd']])
        )
            ->select('transactions.payment_method', DB::raw('COUNT(*) as count'))
            ->groupBy('transactions.payment_method')
            ->orderByDesc('count')
            ->get()
            ->toArray();
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function render()
    {
        $this->loadDashboardData();

        $chartLabels = [];
        $chartData = [];

        if ($this->period === 'month') {
            $window = $this->resolvePeriodWindows();
            $start = $window['currentStart']->copy()->startOfDay();
            $endDay = $window['currentEnd']->copy()->startOfDay();
            $daysCount = $start->diffInDays($endDay) + 1;

            $dailyTotals = $this->applyCompletedScope(
                Transaction::whereBetween('transactions.created_at', [$window['currentStart'], $window['currentEnd']])
            )
                ->select(DB::raw('DATE(transactions.created_at) as day'), DB::raw('SUM(transactions.total) as total'))
                ->groupBy('day')
                ->pluck('total', 'day');

            for ($d = 0; $d < $daysCount; $d++) {
                $date = $start->copy()->addDays($d);
                $chartLabels[] = $daysCount > 14
                    ? $date->format('d')
                    : $date->translatedFormat('d M');
                $chartData[] = (float) ($dailyTotals[$date->format('Y-m-d')] ?? 0);
            }
        } else {
            $start = now()->subDays(6)->startOfDay();
            $end = now()->endOfDay();
            $dailyTotals = $this->applyCompletedScope(
                Transaction::whereBetween('transactions.created_at', [$start, $end])
            )
                ->select(DB::raw('DATE(transactions.created_at) as day'), DB::raw('SUM(transactions.total) as total'))
                ->groupBy('day')
                ->pluck('total', 'day');

            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i);
                $chartLabels[] = $date->translatedFormat('D, d M');
                $chartData[] = (float) ($dailyTotals[$date->format('Y-m-d')] ?? 0);
            }
        }

        return view('livewire.dashboard', [
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
        ]);
    }
}