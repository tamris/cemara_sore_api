<?php

namespace App\Livewire\Ingredients;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductIngredient;
use App\Models\StockMutation;
use App\Services\HppUnitService;
use App\Services\IngredientService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.app')]
#[Title('Bahan Baku & Stok Opname - Cemara Sore')]
class IngredientIndex extends Component
{
    use WithPagination;

    public const CATEGORY_OPTIONS = [
        'Kopi',
        'Non-Kopi',
        'Susu & Dairy',
        'Sirup & Pemanis',
        'Makanan & Pastry',
        'Kemasan',
        'Lainnya',
    ];

    public string $activeTab = 'stock'; // stock | opname | mutations

    // Filters Tab 1 (Stok Bahan)
    public string $search = '';
    public string $categoryFilter = '';
    public string $statusFilter = 'all'; // all | safe | warning | empty

    // Filters Tab 2 (Stok Opname)
    public string $opnameSearch = '';
    public string $opnameCategory = '';
    public string $opnameBatchNote = '';
    public array $opnamePhysical = [];
    public array $opnameRowNotes = [];

    // Filters Tab 3 (Riwayat Mutasi)
    public string $mutationIngredientFilter = '';
    public string $mutationTypeFilter = '';

    // Modal 1: Tambah / Edit Bahan Baku
    public bool $showFormModal = false;
    public bool $isEdit = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $category = 'Kopi';
    public string $sku = '';
    public string $unit = 'gram'; // gram | ml | pcs | sachet
    public $stock = 0;
    public $min_stock = 500;
    public $buy_price = 0;
    public $buy_amount = 1;
    public string $buy_unit = 'kg';

    // Modal 2: Restok (Belanja Masuk)
    public bool $showRestockModal = false;
    public ?int $restockIngredientId = null;
    public string $restockIngredientName = '';
    public string $restockStockUnit = 'gram';
    public float $restockCurrentStock = 0;
    public $restockQty = 1;
    public string $restockBuyUnit = 'kg';
    public $restockTotalPrice = 0;
    public bool $restockSyncHpp = true;
    public string $restockNotes = '';

    // Modal 3: Waste / Rusak
    public bool $showWasteModal = false;
    public ?int $wasteIngredientId = null;
    public string $wasteIngredientName = '';
    public string $wasteStockUnit = 'gram';
    public float $wasteCurrentStock = 0;
    public float $wasteCostPerUnit = 0;
    public $wasteQty = '';
    public string $wasteReason = 'Basi / Kadaluarsa';
    public string $wasteCustomNote = '';

    // Modal 4: Hubungkan ke Banyak Menu (Bulk Recipe Linker)
    public bool $showLinkMenusModal = false;
    public ?int $linkIngredientId = null;
    public string $linkIngredientName = '';
    public string $linkIngredientUnit = 'gram';
    public float $linkIngredientCostPerUnit = 0;
    public string $linkMenuSearch = '';
    public string $linkMenuCategory = '';
    public $linkDefaultAmount = 100;
    public array $linkSelected = []; // [product_id => true]
    public array $linkAmounts = [];  // [product_id => amount]

    public function updatingSearch(): void { $this->resetPage('stockPage'); }
    public function updatingCategoryFilter(): void { $this->resetPage('stockPage'); }
    public function updatingStatusFilter(): void { $this->resetPage('stockPage'); }
    public function updatingMutationIngredientFilter(): void { $this->resetPage('mutationPage'); }
    public function updatingMutationTypeFilter(): void { $this->resetPage('mutationPage'); }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['stock', 'opname', 'mutations'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function setStatusFilter(string $status): void
    {
        $this->activeTab = 'stock';
        $this->statusFilter = $status;
        $this->resetPage('stockPage');
    }

    public function resetStockFilters(): void
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->statusFilter = 'all';
        $this->resetPage('stockPage');
    }

    public function updatedUnit(string $value): void
    {
        $this->buy_unit = HppUnitService::recommendedBuyUnitForTakaran($value);
        if (!$this->isEdit) {
            $this->min_stock = match ($value) {
                'gram' => 500,
                'ml' => 1000,
                'pcs', 'sachet' => 20,
                default => 100,
            };
        }
    }

    public function compatibleBuyUnitsFor(string $stockUnit): array
    {
        return match (HppUnitService::normalizeUnit($stockUnit)) {
            'gram' => ['kg' => 'Kg', 'gram' => 'Gram'],
            'ml' => ['liter' => 'Liter', 'ml' => 'Ml'],
            'pcs' => ['pcs' => 'Pcs'],
            'sachet' => ['sachet' => 'Sachet'],
            default => ['kg' => 'Kg', 'gram' => 'Gram'],
        };
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->isEdit = false;
        $this->editingId = null;
        $this->name = '';
        $this->category = 'Kopi';
        $this->sku = '';
        $this->unit = 'gram';
        $this->stock = 0;
        $this->min_stock = 500;
        $this->buy_price = 0;
        $this->buy_amount = 1;
        $this->buy_unit = 'kg';
        $this->showFormModal = true;
    }

    public function openEditModal(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->resetValidation();
        $this->isEdit = true;
        $this->editingId = $ingredient->id;
        $this->name = $ingredient->name;
        $this->category = $ingredient->category ?: 'Lainnya';
        $this->sku = $ingredient->sku ?: '';
        $this->unit = HppUnitService::normalizeUnit($ingredient->unit);
        $this->stock = (float) $ingredient->stock;
        $this->min_stock = (float) $ingredient->min_stock;
        $this->buy_price = (float) $ingredient->buy_price;
        $this->buy_amount = (float) ($ingredient->buy_amount ?: 1);
        $this->buy_unit = HppUnitService::normalizeUnit($ingredient->buy_unit);
        if (!array_key_exists($this->buy_unit, $this->compatibleBuyUnitsFor($this->unit))) {
            $this->buy_unit = HppUnitService::recommendedBuyUnitForTakaran($this->unit);
        }
        $this->showFormModal = true;
    }

    public function closeFormModal(): void
    {
        $this->showFormModal = false;
        $this->resetValidation();
    }

    public function saveIngredient(): void
    {
        $compatibleUnits = array_keys($this->compatibleBuyUnitsFor($this->unit));

        $this->validate([
            'name' => 'required|string|min:2|max:120',
            'category' => 'required|string|max:60',
            'unit' => 'required|in:gram,ml,pcs,sachet',
            'stock' => $this->isEdit ? 'nullable|numeric' : 'required|numeric|min:0',
            'min_stock' => 'required|numeric|min:0',
            'buy_price' => 'required|numeric|min:0',
            'buy_amount' => 'required|numeric|gt:0',
            'buy_unit' => 'required|in:' . implode(',', $compatibleUnits),
        ], [
            'name.required' => 'Nama bahan baku wajib diisi.',
            'name.min' => 'Nama bahan baku minimal 2 karakter.',
            'stock.min' => 'Stok awal tidak boleh negatif.',
            'min_stock.min' => 'Batas stok minimum tidak boleh negatif.',
            'buy_price.min' => 'Harga beli tidak boleh negatif.',
            'buy_amount.gt' => 'Jumlah isi per kemasan harus lebih dari 0.',
        ]);

        $cleanName = trim($this->name);
        $duplicateQuery = Ingredient::whereRaw('LOWER(name) = ?', [strtolower($cleanName)]);
        if ($this->isEdit && $this->editingId) {
            $duplicateQuery->where('id', '!=', $this->editingId);
        }
        if ($duplicateQuery->exists()) {
            $this->addError('name', 'Bahan baku dengan nama ini sudah ada.');
            return;
        }

        $service = app(IngredientService::class);
        $costPerUnit = $service->calculateCostPerUnit(
            (float) $this->buy_price,
            (float) $this->buy_amount,
            $this->buy_unit,
            $this->unit
        );

        if ($this->isEdit && $this->editingId) {
            $ingredient = Ingredient::findOrFail($this->editingId);
            $shouldSyncHpp = abs($costPerUnit - (float) $ingredient->cost_per_unit) > 0.001
                || abs((float) $this->buy_price - (float) $ingredient->buy_price) > 0.01
                || abs((float) $this->buy_amount - (float) $ingredient->buy_amount) > 0.001
                || $this->buy_unit !== $ingredient->buy_unit
                || $cleanName !== $ingredient->name;

            $ingredient->update([
                'name' => $cleanName,
                'category' => $this->category,
                'sku' => trim($this->sku) ?: ($ingredient->sku ?: $service->generateSku($this->category)),
                'unit' => $this->unit,
                'min_stock' => (float) $this->min_stock,
                'buy_price' => (float) $this->buy_price,
                'buy_amount' => (float) $this->buy_amount,
                'buy_unit' => $this->buy_unit,
                'cost_per_unit' => $costPerUnit,
            ]);

            $syncedCount = $shouldSyncHpp ? $service->syncLinkedProductsHpp($ingredient) : 0;
            $msg = "Bahan baku '{$ingredient->name}' diperbarui.";
            if ($syncedCount > 0) {
                $msg .= " HPP {$syncedCount} menu terkait otomatis disinkronkan.";
            }
            $this->dispatch('show-toast', type: 'success', message: $msg);
        } else {
            $ingredient = Ingredient::create([
                'name' => $cleanName,
                'category' => $this->category,
                'sku' => trim($this->sku) ?: $service->generateSku($this->category),
                'stock' => (float) $this->stock,
                'unit' => $this->unit,
                'min_stock' => (float) $this->min_stock,
                'buy_price' => (float) $this->buy_price,
                'buy_amount' => (float) $this->buy_amount,
                'buy_unit' => $this->buy_unit,
                'cost_per_unit' => $costPerUnit,
                'is_active' => true,
            ]);

            if ((float) $this->stock > 0) {
                StockMutation::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => 'in_purchase',
                    'amount' => (float) $this->stock,
                    'stock_before' => 0,
                    'stock_after' => (float) $this->stock,
                    'cost' => round((float) $this->stock * $costPerUnit, 2),
                    'reference' => 'INIT-' . now()->format('Ymd'),
                    'notes' => 'Stok awal bahan baku baru',
                    'user_id' => auth()->id(),
                ]);
            }

            $this->dispatch('show-toast', type: 'success', message: "Bahan baku '{$ingredient->name}' berhasil ditambahkan.");
        }

        $this->closeFormModal();
    }

    public function deleteIngredient(int $id): void
    {
        if (!in_array(auth()->user()?->role, ['admin', 'owner'], true)) {
            $this->dispatch('show-toast', type: 'error', message: 'Hanya Admin/Owner yang dapat menghapus master bahan baku.');
            return;
        }

        $ingredient = Ingredient::withCount('productIngredients')->find($id);
        if (!$ingredient) return;

        if ($ingredient->product_ingredients_count > 0) {
            $this->dispatch('show-toast', type: 'warning', message: "'{$ingredient->name}' sedang dipakai di {$ingredient->product_ingredients_count} resep menu. Lepas dari resep HPP dulu sebelum menghapus.");
            return;
        }

        $name = $ingredient->name;
        $ingredient->delete();
        $this->dispatch('show-toast', type: 'success', message: "Bahan baku '{$name}' berhasil dihapus.");
    }

    public function openRestockModal(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->resetValidation();
        $this->restockIngredientId = $ingredient->id;
        $this->restockIngredientName = $ingredient->name;
        $this->restockStockUnit = HppUnitService::normalizeUnit($ingredient->unit);
        $this->restockCurrentStock = (float) $ingredient->stock;
        $this->restockBuyUnit = HppUnitService::normalizeUnit($ingredient->buy_unit);
        if (!array_key_exists($this->restockBuyUnit, $this->compatibleBuyUnitsFor($this->restockStockUnit))) {
            $this->restockBuyUnit = HppUnitService::recommendedBuyUnitForTakaran($this->restockStockUnit);
        }
        $this->restockQty = (float) ($ingredient->buy_amount ?: 1);
        $this->restockTotalPrice = (float) $ingredient->buy_price;
        $this->restockSyncHpp = true;
        $this->restockNotes = '';
        $this->showRestockModal = true;
    }

    public function closeRestockModal(): void
    {
        $this->showRestockModal = false;
        $this->resetValidation();
    }

    public function submitRestock(): void
    {
        $compatibleUnits = array_keys($this->compatibleBuyUnitsFor($this->restockStockUnit));

        $this->validate([
            'restockQty' => 'required|numeric|gt:0',
            'restockBuyUnit' => 'required|in:' . implode(',', $compatibleUnits),
            'restockTotalPrice' => 'required|numeric|min:0',
            'restockNotes' => 'nullable|string|max:255',
        ], [
            'restockQty.gt' => 'Jumlah restok harus lebih dari 0.',
        ]);

        $result = app(IngredientService::class)->recordRestock(
            (int) $this->restockIngredientId,
            (float) $this->restockQty,
            $this->restockBuyUnit,
            (float) $this->restockTotalPrice,
            $this->restockSyncHpp,
            $this->restockNotes,
            auth()->id()
        );

        $addedFmt = number_format($result['added_stock'], 0, ',', '.');
        $msg = "Restok {$this->restockIngredientName} (+{$addedFmt} {$this->restockStockUnit}) tersimpan.";
        if ($result['synced_products_count'] > 0) {
            $msg .= " HPP {$result['synced_products_count']} menu terkait ikut terupdate.";
        }

        $this->closeRestockModal();
        $this->dispatch('show-toast', type: 'success', message: $msg);
    }

    public function openWasteModal(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->resetValidation();
        $this->wasteIngredientId = $ingredient->id;
        $this->wasteIngredientName = $ingredient->name;
        $this->wasteStockUnit = HppUnitService::normalizeUnit($ingredient->unit);
        $this->wasteCurrentStock = (float) $ingredient->stock;
        $this->wasteCostPerUnit = (float) $ingredient->cost_per_unit;
        $this->wasteQty = '';
        $this->wasteReason = 'Basi / Kadaluarsa';
        $this->wasteCustomNote = '';
        $this->showWasteModal = true;
    }

    public function closeWasteModal(): void
    {
        $this->showWasteModal = false;
        $this->resetValidation();
    }

    public function submitWaste(): void
    {
        $this->validate([
            'wasteQty' => 'required|numeric|gt:0',
            'wasteReason' => 'required|string|max:100',
            'wasteCustomNote' => 'nullable|string|max:255',
        ], [
            'wasteQty.required' => 'Masukkan jumlah bahan yang rusak / terbuang.',
            'wasteQty.gt' => 'Jumlah harus lebih dari 0.',
        ]);

        $finalReason = trim($this->wasteReason . ($this->wasteCustomNote ? ' — ' . $this->wasteCustomNote : ''));

        app(IngredientService::class)->recordWaste(
            (int) $this->wasteIngredientId,
            (float) $this->wasteQty,
            $finalReason,
            auth()->id()
        );

        $qtyFmt = number_format((float) $this->wasteQty, 0, ',', '.');
        $this->closeWasteModal();
        $this->dispatch('show-toast', type: 'info', message: "Pemakaian/Waste {$this->wasteIngredientName} (-{$qtyFmt} {$this->wasteStockUnit}) dicatat.");
    }

    public function openLinkMenusModal(int $id): void
    {
        $ingredient = Ingredient::findOrFail($id);
        $this->resetValidation();
        $this->linkIngredientId = $ingredient->id;
        $this->linkIngredientName = $ingredient->name;
        $this->linkIngredientUnit = HppUnitService::normalizeUnit($ingredient->unit);
        $this->linkIngredientCostPerUnit = (float) $ingredient->cost_per_unit;
        $this->linkMenuSearch = '';
        $this->linkMenuCategory = '';

        $existing = ProductIngredient::where('ingredient_id', $ingredient->id)->get();
        $this->linkSelected = [];
        $this->linkAmounts = [];

        $svc = app(IngredientService::class);
        foreach ($existing as $row) {
            $amtInStockUnit = round($svc->convertAmountToStockUnit((float) $row->amount, $row->unit, $this->linkIngredientUnit), 2);
            $this->linkSelected[$row->product_id] = true;
            $this->linkAmounts[$row->product_id] = $amtInStockUnit > 0 ? $amtInStockUnit : 1;
        }

        // Smart default amount: ambil median/pertama dari resep existing, atau default logis berdasarkan satuan
        if (!empty($this->linkAmounts)) {
            $this->linkDefaultAmount = reset($this->linkAmounts);
        } else {
            $this->linkDefaultAmount = match ($this->linkIngredientUnit) {
                'ml' => 120,
                'gram' => 20,
                'pcs', 'sachet' => 1,
                default => 10,
            };
        }

        $this->showLinkMenusModal = true;
    }

    public function closeLinkMenusModal(): void
    {
        $this->showLinkMenusModal = false;
        $this->linkIngredientId = null;
        $this->linkSelected = [];
        $this->linkAmounts = [];
        $this->resetValidation();
    }

    public function toggleLinkMenu(int $productId): void
    {
        if (!empty($this->linkSelected[$productId])) {
            unset($this->linkSelected[$productId]);
        } else {
            $this->linkSelected[$productId] = true;
            if (empty($this->linkAmounts[$productId]) || (float) $this->linkAmounts[$productId] <= 0) {
                $this->linkAmounts[$productId] = is_numeric($this->linkDefaultAmount) && (float) $this->linkDefaultAmount > 0
                    ? (float) $this->linkDefaultAmount
                    : 1;
            }
        }
    }

    public function selectAllVisibleLinkMenus(): void
    {
        $defaultAmt = is_numeric($this->linkDefaultAmount) && (float) $this->linkDefaultAmount > 0
            ? (float) $this->linkDefaultAmount
            : 1;

        foreach ($this->getFilteredLinkProducts() as $prod) {
            $this->linkSelected[$prod->id] = true;
            if (empty($this->linkAmounts[$prod->id]) || (float) $this->linkAmounts[$prod->id] <= 0) {
                $this->linkAmounts[$prod->id] = $defaultAmt;
            }
        }
    }

    public function clearVisibleLinkMenus(): void
    {
        foreach ($this->getFilteredLinkProducts() as $prod) {
            unset($this->linkSelected[$prod->id]);
        }
    }

    public function applyDefaultAmountToSelected(): void
    {
        if (!is_numeric($this->linkDefaultAmount) || (float) $this->linkDefaultAmount <= 0) {
            $this->dispatch('show-toast', type: 'warning', message: 'Isi Takaran Default lebih dari 0 terlebih dahulu.');
            return;
        }
        $val = round((float) $this->linkDefaultAmount, 2);
        foreach (array_keys(array_filter($this->linkSelected)) as $pid) {
            $this->linkAmounts[$pid] = $val;
        }
    }

    public function saveLinkMenus(): void
    {
        if (!$this->linkIngredientId) {
            return;
        }

        $selectedIds = array_keys(array_filter($this->linkSelected));
        $payload = [];

        foreach ($selectedIds as $pid) {
            $raw = $this->linkAmounts[$pid] ?? null;
            if ($raw === null || $raw === '' || !is_numeric($raw) || (float) $raw <= 0) {
                $prodName = Product::where('id', $pid)->value('name') ?? 'Menu';
                $this->dispatch('show-toast', type: 'warning', message: "Takaran untuk '{$prodName}' harus lebih dari 0.");
                return;
            }
            $payload[(int) $pid] = round((float) $raw, 2);
        }

        $result = app(IngredientService::class)->syncIngredientMenuLinks($this->linkIngredientId, $payload);

        $ingName = $this->linkIngredientName;
        $this->closeLinkMenusModal();

        $msg = "'{$ingName}' kini terhubung ke {$result['linked_total']} menu.";
        if ($result['recalculated_count'] > 0) {
            $msg .= " HPP {$result['recalculated_count']} menu otomatis diperbarui.";
        }
        $this->dispatch('show-toast', type: 'success', message: $msg);
    }

    protected function getFilteredLinkProducts()
    {
        $query = Product::with('category')
            ->where('is_active', true)
            ->orderBy('category_id')
            ->orderBy('name');

        if ($this->linkMenuCategory) {
            $query->where('category_id', $this->linkMenuCategory);
        }
        if ($this->linkMenuSearch) {
            $s = $this->linkMenuSearch;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        return $query->get();
    }

    public function fillAllOpnameWithSystem(): void
    {
        $query = Ingredient::where('is_active', true);
        if ($this->opnameCategory) {
            $query->where('category', $this->opnameCategory);
        }
        if ($this->opnameSearch) {
            $s = $this->opnameSearch;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%");
            });
        }

        foreach ($query->get() as $item) {
            $this->opnamePhysical[$item->id] = (string) max(0, round((float) $item->stock, 2));
        }
    }

    public function fillSingleOpnameWithSystem(int $id): void
    {
        $item = Ingredient::find($id);
        if ($item) {
            $this->opnamePhysical[$item->id] = (string) max(0, round((float) $item->stock, 2));
        }
    }

    public function clearOpnameInputs(): void
    {
        $this->opnamePhysical = [];
        $this->opnameRowNotes = [];
        $this->opnameBatchNote = '';
    }

    public function submitOpname(): void
    {
        $filled = array_filter($this->opnamePhysical, fn ($v) => $v !== '' && $v !== null && is_numeric($v));
        if (empty($filled)) {
            $this->dispatch('show-toast', type: 'warning', message: 'Isi minimal 1 kolom Stok Fisik terlebih dahulu.');
            return;
        }

        foreach ($filled as $val) {
            if ((float) $val < 0) {
                $this->dispatch('show-toast', type: 'error', message: 'Stok fisik tidak boleh bernilai negatif.');
                return;
            }
        }

        $result = app(IngredientService::class)->recordOpnameBatch(
            $filled,
            $this->opnameRowNotes,
            $this->opnameBatchNote,
            auth()->id()
        );

        $this->clearOpnameInputs();
        $msg = "Stok Opname ({$result['reference']}) selesai: {$result['audited_count']} bahan diperiksa, {$result['adjusted_count']} disesuaikan.";
        $this->dispatch('show-toast', type: 'success', message: $msg);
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
        $catOrderSql = "CASE category
            WHEN 'Kopi' THEN 1
            WHEN 'Non-Kopi' THEN 2
            WHEN 'Susu & Dairy' THEN 3
            WHEN 'Sirup & Pemanis' THEN 4
            WHEN 'Makanan & Pastry' THEN 5
            WHEN 'Kemasan' THEN 6
            ELSE 7 END ASC";

        // 1. Global KPI Summary
        $allIngredients = Ingredient::where('is_active', true)
            ->orderByRaw($catOrderSql)
            ->orderBy('name')
            ->get();
        $totalCount = $allIngredients->count();
        $totalInventoryValue = 0.0;
        $warningCount = 0;
        $emptyCount = 0;
        $safeCount = 0;

        foreach ($allIngredients as $ing) {
            $stk = (float) $ing->stock;
            $min = (float) $ing->min_stock;
            if ($stk > 0) {
                $totalInventoryValue += $stk * (float) $ing->cost_per_unit;
            }
            if ($stk <= 0) {
                $emptyCount++;
            } elseif ($stk <= $min) {
                $warningCount++;
            } else {
                $safeCount++;
            }
        }

        // 2. Tab 1 Query (Stok Bahan)
        $stockQuery = Ingredient::withCount('productIngredients')
            ->where('is_active', true);

        if ($this->search) {
            $s = $this->search;
            $stockQuery->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('sku', 'like', "%{$s}%")
                  ->orWhere('category', 'like', "%{$s}%");
            });
        }
        if ($this->categoryFilter) {
            $stockQuery->where('category', $this->categoryFilter);
        }
        if ($this->statusFilter === 'empty') {
            $stockQuery->where('stock', '<=', 0);
        } elseif ($this->statusFilter === 'warning') {
            $stockQuery->where('stock', '>', 0)->whereColumn('stock', '<=', 'min_stock');
        } elseif ($this->statusFilter === 'safe') {
            $stockQuery->where('stock', '>', 0)->whereColumn('stock', '>', 'min_stock');
        }

        $ingredientsPage = $stockQuery
            ->orderByRaw('CASE WHEN stock <= 0 THEN 0 WHEN stock <= min_stock THEN 1 ELSE 2 END ASC')
            ->orderByRaw($catOrderSql)
            ->orderBy('name')
            ->paginate(12, ['*'], 'stockPage');

        // 3. Tab 2 Data (Stok Opname Worksheet + Recent Sessions)
        $opnameItems = $allIngredients->filter(function ($ing) {
            if ($this->opnameCategory && $ing->category !== $this->opnameCategory) {
                return false;
            }
            if ($this->opnameSearch) {
                $needle = strtolower($this->opnameSearch);
                return str_contains(strtolower($ing->name), $needle) || str_contains(strtolower((string) $ing->sku), $needle);
            }
            return true;
        })->values();

        $opnameFilledCount = 0;
        $opnameAdjustedCount = 0;
        $opnameNetVarianceRp = 0.0;
        foreach ($allIngredients as $ing) {
            $raw = $this->opnamePhysical[$ing->id] ?? null;
            if ($raw !== null && $raw !== '' && is_numeric($raw)) {
                $opnameFilledCount++;
                $diff = round((float) $raw - (float) $ing->stock, 2);
                if (abs($diff) > 0.001) {
                    $opnameAdjustedCount++;
                    $opnameNetVarianceRp += $diff * (float) $ing->cost_per_unit;
                }
            }
        }

        $recentOpnameSessions = StockMutation::where('type', 'opname')
            ->select(
                'reference',
                DB::raw('MAX(created_at) as session_date'),
                DB::raw('COUNT(*) as items_count'),
                DB::raw('SUM(CASE WHEN amount != 0 THEN 1 ELSE 0 END) as adjusted_count'),
                DB::raw('SUM(CASE WHEN amount < 0 THEN -cost ELSE cost END) as net_value'),
                DB::raw('MAX(user_id) as user_id')
            )
            ->groupBy('reference')
            ->orderByDesc('session_date')
            ->limit(5)
            ->get();

        $sessionUserIds = $recentOpnameSessions->pluck('user_id')->filter()->unique()->all();
        $sessionUsers = \App\Models\User::withTrashed()->whereIn('id', $sessionUserIds)->pluck('name', 'id');

        // 4. Tab 3 Data (Riwayat Mutasi)
        $mutationQuery = StockMutation::with([
            'ingredient' => fn ($q) => $q->withTrashed(),
            'user' => fn ($q) => $q->withTrashed(),
        ]);
        if ($this->mutationIngredientFilter) {
            $mutationQuery->where('ingredient_id', $this->mutationIngredientFilter);
        }
        if ($this->mutationTypeFilter) {
            $mutationQuery->where('type', $this->mutationTypeFilter);
        }
        $mutations = $mutationQuery->latest('created_at')->latest('id')->paginate(15, ['*'], 'mutationPage');

        $existingCats = $allIngredients->pluck('category')->filter()->unique()->all();
        $orderedCats = array_values(array_intersect(self::CATEGORY_OPTIONS, $existingCats));
        $extraCats = array_values(array_diff($existingCats, self::CATEGORY_OPTIONS));
        sort($extraCats);
        $categories = collect(array_merge($orderedCats, $extraCats));

        $linkProducts = $this->showLinkMenusModal ? $this->getFilteredLinkProducts() : collect();
        $linkProductCategories = $this->showLinkMenusModal ? Category::orderBy('name')->get() : collect();
        $linkSelectedCount = count(array_filter($this->linkSelected));

        return view('livewire.ingredients.ingredient-index', [
            'ingredientsPage' => $ingredientsPage,
            'allIngredients' => $allIngredients,
            'opnameItems' => $opnameItems,
            'mutations' => $mutations,
            'categories' => $categories,
            'categoryOptions' => self::CATEGORY_OPTIONS,
            'totalCount' => $totalCount,
            'safeCount' => $safeCount,
            'warningCount' => $warningCount,
            'emptyCount' => $emptyCount,
            'totalInventoryValue' => $totalInventoryValue,
            'opnameFilledCount' => $opnameFilledCount,
            'opnameAdjustedCount' => $opnameAdjustedCount,
            'opnameNetVarianceRp' => $opnameNetVarianceRp,
            'recentOpnameSessions' => $recentOpnameSessions,
            'sessionUsers' => $sessionUsers,
            'linkProducts' => $linkProducts,
            'linkProductCategories' => $linkProductCategories,
            'linkSelectedCount' => $linkSelectedCount,
        ]);
    }
}
