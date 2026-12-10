<?php

namespace App\Livewire\Supervisor;

use App\Models\Ingredient;
use App\Models\StockMutation;
use App\Services\HppUnitService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Analisis Stok - Cemara Sore')]
class SupervisorDashboard extends Component
{
    public string $period = '7d'; // 7d | 14d | month

    public function setPeriod(string $period): void
    {
        if (in_array($period, ['7d', '14d', 'month'], true)) {
            $this->period = $period;
        }
    }

    public function formatReadableStock(float $stock, string $unit): ?string
    {
        $u = HppUnitService::normalizeUnit($unit);
        if ($u === 'gram' && abs($stock) >= 1000) {
            return number_format($stock / 1000, 2, ',', '.') . ' kg';
        }
        if ($u === 'ml' && abs($stock) >= 1000) {
            return number_format($stock / 1000, 2, ',', '.') . ' L';
        }
        return null;
    }

    public function render()
    {
        if ($this->period === 'month') {
            $startDate = today()->startOfMonth();
            $days = max(1, (int) $startDate->diffInDays(today()) + 1);
            $periodLabel = 'bulan ' . today()->locale('id')->translatedFormat('F Y');
        } else {
            $days = $this->period === '14d' ? 14 : 7;
            $startDate = today()->subDays($days - 1);
            $periodLabel = "{$days} hari terakhir";
        }

        $catOrderSql = "CASE category
            WHEN 'Kopi' THEN 1
            WHEN 'Non-Kopi' THEN 2
            WHEN 'Susu & Dairy' THEN 3
            WHEN 'Sirup & Pemanis' THEN 4
            WHEN 'Makanan & Pastry' THEN 5
            WHEN 'Kemasan' THEN 6
            ELSE 7 END ASC";

        $allIngredients = Ingredient::where('is_active', true)
            ->orderByRaw($catOrderSql)
            ->orderBy('name')
            ->get();

        $totalIngredients = $allIngredients->count();
        $emptyCount = $allIngredients->filter(fn ($i) => (float) $i->stock <= 0)->count();
        $warningCount = $allIngredients->filter(fn ($i) => (float) $i->stock > 0 && (float) $i->stock <= (float) $i->min_stock)->count();
        $safeCount = max(0, $totalIngredients - $emptyCount - $warningCount);
        $healthRate = $totalIngredients > 0 ? round(($safeCount / $totalIngredients) * 100, 1) : 100.0;

        // Pemakaian per bahan dalam periode terpilih (untuk Estimasi Ketahanan Stok / Runway & Top Fast-Moving)
        $usageByIngredient = StockMutation::where('type', 'out_sale')
            ->whereDate('created_at', '>=', $startDate)
            ->select(
                'ingredient_id',
                DB::raw('COUNT(*) as usage_count'),
                DB::raw('SUM(ABS(amount)) as total_qty')
            )
            ->groupBy('ingredient_id')
            ->get()
            ->keyBy('ingredient_id');

        // 6 bahan paling prioritas + estimasi ketahanan hari (Runway)
        $priorityIngredients = $allIngredients
            ->map(function ($ing) use ($usageByIngredient, $days) {
                $stk = (float) $ing->stock;
                $min = max(1.0, (float) $ing->min_stock);
                $usageRow = $usageByIngredient->get($ing->id);
                $totalUsed = (float) ($usageRow->total_qty ?? 0);
                $avgDaily = $totalUsed > 0 ? ($totalUsed / $days) : 0.0;
                $estDaysLeft = ($stk > 0 && $avgDaily > 0) ? (int) floor($stk / $avgDaily) : null;

                $ing->avg_daily_usage = round($avgDaily, 1);
                $ing->est_days_left = $estDaysLeft;
                $ing->priority_score = $stk <= 0
                    ? (-1000 + $stk)
                    : ($estDaysLeft !== null && $estDaysLeft <= 5 ? ($estDaysLeft / 10) : ($stk / $min));

                return $ing;
            })
            ->sortBy('priority_score')
            ->take(6)
            ->values();

        // Grafik 1: Kesehatan Stok per Kategori
        $catLabels = [];
        $catSafe = [];
        $catWarning = [];
        $catEmpty = [];

        foreach ($allIngredients->groupBy(fn ($i) => $i->category ?: 'Lainnya') as $catName => $items) {
            $e = $items->filter(fn ($i) => (float) $i->stock <= 0)->count();
            $w = $items->filter(fn ($i) => (float) $i->stock > 0 && (float) $i->stock <= (float) $i->min_stock)->count();
            $s = max(0, $items->count() - $e - $w);
            $catLabels[] = $catName;
            $catSafe[] = $s;
            $catWarning[] = $w;
            $catEmpty[] = $e;
        }

        // Grafik 3: Top 7 Bahan Fast-Moving dalam periode terpilih
        $topUsedRows = $usageByIngredient
            ->sortByDesc('usage_count')
            ->take(7);

        $usedIngMap = Ingredient::withTrashed()
            ->whereIn('id', $topUsedRows->keys()->all())
            ->get()
            ->keyBy('id');

        $topUsedLabels = [];
        $topUsedCounts = [];
        $topUsedDetails = [];
        $topUsedBadges = [];

        foreach ($topUsedRows as $ingId => $row) {
            $ing = $usedIngMap->get($ingId);
            if (!$ing) {
                continue;
            }
            $qty = (float) $row->total_qty;
            $readable = $this->formatReadableStock($qty, $ing->unit);
            $qtyLabel = $readable ?: (number_format($qty, fmod($qty, 1) == 0 ? 0 : 1, ',', '.') . ' ' . $ing->unit);

            $topUsedLabels[] = mb_strlen($ing->name) > 22 ? mb_substr($ing->name, 0, 21) . '…' : $ing->name;
            $topUsedCounts[] = (int) $row->usage_count;
            $topUsedDetails[] = $ing->name . ' · Total: ' . $qtyLabel;
            $topUsedBadges[] = (int) $row->usage_count . 'x · ' . $qtyLabel;
        }

        $topUsedMode = 'usage';
        if (empty($topUsedLabels)) {
            $topUsedMode = 'recipes';
            $byRecipes = Ingredient::withCount('productIngredients')
                ->where('is_active', true)
                ->orderByDesc('product_ingredients_count')
                ->orderBy('name')
                ->limit(7)
                ->get();

            foreach ($byRecipes as $ing) {
                $topUsedLabels[] = mb_strlen($ing->name) > 22 ? mb_substr($ing->name, 0, 21) . '…' : $ing->name;
                $topUsedCounts[] = (int) $ing->product_ingredients_count;
                $topUsedDetails[] = $ing->name . ' · Dipakai di ' . $ing->product_ingredients_count . ' menu';
                $topUsedBadges[] = (int) $ing->product_ingredients_count . ' menu';
            }
        }

        // Grafik 4: Tren Aktivitas Mutasi Stok (Periode Terpilih)
        $mutLabels = [];
        $mutRestock = [];
        $mutUsage = [];
        $mutAdjust = [];

        $mutRows = StockMutation::whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', today())
            ->select(
                DB::raw('DATE(created_at) as mut_date'),
                DB::raw("SUM(CASE WHEN type = 'in_purchase' THEN 1 ELSE 0 END) as restock_cnt"),
                DB::raw("SUM(CASE WHEN type IN ('out_sale', 'void_return') THEN 1 ELSE 0 END) as usage_cnt"),
                DB::raw("SUM(CASE WHEN type IN ('out_waste', 'opname') THEN 1 ELSE 0 END) as adjust_cnt")
            )
            ->groupBy('mut_date')
            ->get()
            ->keyBy('mut_date');

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = today()->subDays($i);
            $key = $day->format('Y-m-d');
            $r = $mutRows->get($key);
            if ($this->period === 'month') {
                $mutLabels[] = $day->format('j');
            } elseif ($this->period === '7d') {
                $mutLabels[] = $day->locale('id')->translatedFormat('D, d M');
            } else {
                $mutLabels[] = $day->format('d/m');
            }
            $mutRestock[] = (int) ($r->restock_cnt ?? 0);
            $mutUsage[] = (int) ($r->usage_cnt ?? 0);
            $mutAdjust[] = (int) ($r->adjust_cnt ?? 0);
        }

        // Ringkasan KPI periode terpilih
        $periodUsageCount = (int) StockMutation::where('type', 'out_sale')
            ->whereDate('created_at', '>=', $startDate)
            ->count();

        $periodRestockCount = (int) StockMutation::where('type', 'in_purchase')
            ->whereDate('created_at', '>=', $startDate)
            ->count();

        $periodWasteCount = (int) StockMutation::where('type', 'out_waste')
            ->whereDate('created_at', '>=', $startDate)
            ->count();

        $periodOpnameVarianceCount = (int) StockMutation::where('type', 'opname')
            ->whereDate('created_at', '>=', $startDate)
            ->where('amount', '!=', 0)
            ->count();

        $lastOpname = StockMutation::where('type', 'opname')
            ->select('reference', DB::raw('MAX(created_at) as session_date'))
            ->groupBy('reference')
            ->orderByDesc('session_date')
            ->first();

        $recentMutations = StockMutation::with([
                'ingredient' => fn ($q) => $q->withTrashed(),
                'user' => fn ($q) => $q->withTrashed(),
            ])
            ->latest('created_at')
            ->latest('id')
            ->limit(6)
            ->get();

        return view('livewire.supervisor.supervisor-dashboard', [
            'periodLabel' => $periodLabel,
            'totalIngredients' => $totalIngredients,
            'emptyCount' => $emptyCount,
            'warningCount' => $warningCount,
            'safeCount' => $safeCount,
            'healthRate' => $healthRate,
            'priorityIngredients' => $priorityIngredients,
            'periodUsageCount' => $periodUsageCount,
            'periodRestockCount' => $periodRestockCount,
            'periodWasteCount' => $periodWasteCount,
            'periodOpnameVarianceCount' => $periodOpnameVarianceCount,
            'lastOpname' => $lastOpname,
            'recentMutations' => $recentMutations,
            'topUsedMode' => $topUsedMode,
            'chartPayload' => [
                'stockHealth' => [$safeCount, $warningCount, $emptyCount],
                'categories' => [
                    'labels' => $catLabels,
                    'safe' => $catSafe,
                    'warning' => $catWarning,
                    'empty' => $catEmpty,
                ],
                'topUsed' => [
                    'mode' => $topUsedMode,
                    'labels' => $topUsedLabels,
                    'counts' => $topUsedCounts,
                    'details' => $topUsedDetails,
                    'badges' => $topUsedBadges,
                ],
                'mutations' => [
                    'labels' => $mutLabels,
                    'restock' => $mutRestock,
                    'usage' => $mutUsage,
                    'adjust' => $mutAdjust,
                ],
            ],
        ]);
    }
}
