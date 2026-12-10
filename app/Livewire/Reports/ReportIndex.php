<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Models\Transaction;
use App\Models\Product; 
use Illuminate\Support\Facades\DB;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Services\FinancialReportExcelService;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
#[Title('Laporan Penjualan - Cemara Sore')]
class ReportIndex extends Component
{
    use WithPagination;

    public $dateFrom;
    public $dateTo;
    public $activeTab = 'penjualan';
    public $activeQuickDate = 'this_month';

    public function mount()
    {
        $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
        $this->activeQuickDate = 'this_month';
    }

    public function updatedActiveTab()
    {
        $this->resetPage('penjualanPage');
    }

    public function updatedDateFrom()
    {
        $this->checkQuickDateMatch();
        $this->resetPage('penjualanPage');
    }

    public function updatedDateTo()
    {
        $this->checkQuickDateMatch();
        $this->resetPage('penjualanPage');
    }

    public function setQuickDate($range)
    {
        $this->activeQuickDate = $range;

        switch ($range) {
            case 'today':
                $this->dateFrom = Carbon::today()->format('Y-m-d');
                $this->dateTo = Carbon::today()->format('Y-m-d');
                break;
            case 'yesterday':
                $this->dateFrom = Carbon::yesterday()->format('Y-m-d');
                $this->dateTo = Carbon::yesterday()->format('Y-m-d');
                break;
            case 'this_week':
                $this->dateFrom = Carbon::now()->startOfWeek()->format('Y-m-d');
                $this->dateTo = Carbon::now()->endOfWeek()->format('Y-m-d');
                break;
            case 'this_month':
                $this->dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                $this->dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
            case 'last_month':
                $this->dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                $this->dateTo = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
                break;
        }
        $this->resetPage('penjualanPage');
    }

    private function checkQuickDateMatch()
    {
        if ($this->dateFrom === Carbon::today()->format('Y-m-d') && $this->dateTo === Carbon::today()->format('Y-m-d')) {
            $this->activeQuickDate = 'today';
        } elseif ($this->dateFrom === Carbon::yesterday()->format('Y-m-d') && $this->dateTo === Carbon::yesterday()->format('Y-m-d')) {
            $this->activeQuickDate = 'yesterday';
        } elseif ($this->dateFrom === Carbon::now()->startOfWeek()->format('Y-m-d') && $this->dateTo === Carbon::now()->endOfWeek()->format('Y-m-d')) {
            $this->activeQuickDate = 'this_week';
        } elseif ($this->dateFrom === Carbon::now()->startOfMonth()->format('Y-m-d') && $this->dateTo === Carbon::now()->endOfMonth()->format('Y-m-d')) {
            $this->activeQuickDate = 'this_month';
        } elseif ($this->dateFrom === Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d') && $this->dateTo === Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d')) {
            $this->activeQuickDate = 'last_month';
        } else {
            $this->activeQuickDate = '';
        }
    }

    public function exportExcel()
    {
        $service = app(FinancialReportExcelService::class);
        $spreadsheet = $service->build($this->dateFrom, $this->dateTo);
        $fileName = 'Laporan_Keuangan_Cemara_Sore_' . $this->dateFrom . '_sd_' . $this->dateTo . '.xlsx';

        $this->dispatch('show-toast', type: 'success', message: 'Laporan keuangan Excel berhasil disiapkan & sedang diunduh.');

        return response()->streamDownload(function () use ($service, $spreadsheet) {
            $service->saveTo($spreadsheet, 'php://output');
            $spreadsheet->disconnectWorksheets();
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function render()
    {
        $dateFrom = $this->dateFrom . ' 00:00:00';
        $dateTo = $this->dateTo . ' 23:59:59';

        $completedSalesScope = function ($query) {
            return $query->where('transactions.status', 'completed')
                ->where(function ($q) {
                    $q->where('transactions.order_source', '!=', 'self_order')
                      ->orWhere('transactions.payment_status', 'paid');
                });
        };

        $summaryQuery = $completedSalesScope(
            Transaction::whereBetween('transactions.created_at', [$dateFrom, $dateTo])
        );

        $totalTransactions = (clone $summaryQuery)->count();
        $totalRevenue = (float) (clone $summaryQuery)->sum('transactions.total');

        $rawProfit = (float) (clone $summaryQuery)
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->sum('transaction_details.profit');
        $totalDiscountImpact = (float) (clone $summaryQuery)
            ->sum(DB::raw("COALESCE(transactions.discount, 0) + COALESCE(transactions.points_discount_amount, 0) + CASE WHEN transactions.tax_mode = 'include' THEN COALESCE(transactions.tax, 0) ELSE 0 END"));

        $totalProfit = max(0, $rawProfit - $totalDiscountImpact);
        $profitMargin = $totalRevenue > 0 ? round(($totalProfit / $totalRevenue) * 100, 1) : 0;

        // Komparasi Periode Sebelumnya yang Sama Panjang (Dynamic Previous Period)
        $from = $this->dateFrom ? Carbon::parse($this->dateFrom)->startOfDay() : Carbon::now()->startOfMonth()->startOfDay();
        $to = $this->dateTo ? Carbon::parse($this->dateTo)->endOfDay() : Carbon::now()->endOfMonth()->endOfDay();

        $diffInDays = max(1, $from->diffInDays($to) + 1);
        $prevTo = $from->copy()->subDay()->endOfDay();
        $prevFrom = $prevTo->copy()->subDays($diffInDays - 1)->startOfDay();

        $prevSummary = $completedSalesScope(
            Transaction::whereBetween('transactions.created_at', [$prevFrom, $prevTo])
        );
        $prevRevenue = (float) (clone $prevSummary)->sum('transactions.total');
        $prevTransactions = (clone $prevSummary)->count();
        $prevRawProfit = (float) (clone $prevSummary)
            ->join('transaction_details', 'transactions.id', '=', 'transaction_details.transaction_id')
            ->sum('transaction_details.profit');
        $prevDiscountImpact = (float) (clone $prevSummary)
            ->sum(DB::raw("COALESCE(transactions.discount, 0) + COALESCE(transactions.points_discount_amount, 0) + CASE WHEN transactions.tax_mode = 'include' THEN COALESCE(transactions.tax, 0) ELSE 0 END"));
        $prevProfit = max(0, $prevRawProfit - $prevDiscountImpact);
        $prevMargin = $prevRevenue > 0 ? round(($prevProfit / $prevRevenue) * 100, 1) : 0;

        $revenueGrowth = $this->calculateGrowth($totalRevenue, $prevRevenue);
        $profitGrowth = $this->calculateGrowth($totalProfit, $prevProfit);
        $transactionsGrowth = $this->calculateGrowth($totalTransactions, $prevTransactions);
        $marginGrowth = $this->calculateGrowth($profitMargin, $prevMargin);

        $transactions = $completedSalesScope(
            Transaction::with(['user', 'details'])
                ->whereBetween('transactions.created_at', [$dateFrom, $dateTo])
        )
            ->latest('transactions.created_at')
            ->paginate(12, ['*'], 'penjualanPage');

        return view('livewire.reports.report-index', [
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'totalProfit' => $totalProfit,
            'totalTransactions' => $totalTransactions,
            'profitMargin' => $profitMargin,
            'revenueGrowth' => $revenueGrowth,
            'profitGrowth' => $profitGrowth,
            'transactionsGrowth' => $transactionsGrowth,
            'marginGrowth' => $marginGrowth,
        ]);
    }

    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100);
    }
}