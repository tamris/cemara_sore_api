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

class BootstrapController extends Controller
{
    use FormatsPosPayloads;

    /**
     * Bootstrap all initial POS Data (Categories, Products, Tables, Settings, Active Shift).
     */

    public function bootstrap(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated or session expired.',
            ], 401);
        }

        // 1. Categories
        $categories = Category::where('is_active', true)
            ->select('id', 'name', 'station', 'created_at')
            ->orderBy('name', 'asc')
            ->get();

        // 2. Active Addons
        $addons = Addon::where('is_active', true)
            ->with(['categories:id,name'])
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($addon) {

                return [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => (float) $addon->price,
                    'harga_beli' => (float) ($addon->harga_beli ?? 0),
                    'category_ids' => $addon->categories->pluck('id')->toArray(),
                    'category_names' => $addon->categories->pluck('name')->toArray(),
                    'is_active' => (bool) $addon->is_active,
                ];
            });

        // 3. Active Products (terapkan TaxService::applyDisplayPrice jika mode Include)
        $setting = Setting::first();
        $taxConfig = \App\Services\TaxService::getConfig($setting);
        $hppService = app(HppCalculationService::class);
        $products = Product::query()
            ->whereHas('category', function ($q) {
                $q->where('is_active', true);
            })
            ->with(['category:id,name', 'category.addons', 'ingredients.ingredient:id,name,stock,unit'])
            ->withSum('transactionDetails as total_sold', 'quantity')
            ->orderByDesc('total_sold')
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($p) use ($hppService, $taxConfig) {
                $capacity = $hppService->calculateCupCapacity($p);
                $imageUrl = null;
                if ($p->image) {
                    $imageUrl = Str::startsWith($p->image, 'http')
                        ? $p->image
                        : asset('storage/' . $p->image);
                }
                $availableAddons = $p->available_addons->map(function ($a) {

                    return [
                        'id' => $a->id,
                        'name' => $a->name,
                        'price' => (float) $a->price,
                        'harga_beli' => (float) ($a->harga_beli ?? 0),
                    ];
                })->values()->toArray();

                return [
                    'id' => $p->id,
                    'category_id' => $p->category_id,
                    'category_name' => $p->category?->name ?? 'Uncategorized',
                    'name' => $p->name,
                    'sku' => $p->sku,
                    'base_price' => (float) $p->price,
                    'price' => \App\Services\TaxService::applyDisplayPrice((float) $p->price, $taxConfig),
                    'harga_beli' => (float) ($p->harga_beli ?? 0),
                    'description' => $p->description,
                    'image_url' => $imageUrl,
                    'is_active' => (bool) $p->is_active,
                    'total_sold' => (int) ($p->total_sold ?? 0),
                    'estimated_stock' => $capacity['estimated_stock'],
                    'bottleneck_ingredient' => $capacity['bottleneck_details'],
                    'available_addons' => $availableAddons,
                ];
            });

        // 3. Occupied Tables & Open Bills Count
        $openBillsQuery = Transaction::where('status', 'pending')
            ->where(function ($q) {
                $q->whereNull('order_source')
                  ->orWhere('order_source', '!=', 'self_order');
            });
        $openBillsCount = (clone $openBillsQuery)->count();
        $occupiedTables = $openBillsQuery
            ->whereNotNull('table_number')
            ->where('table_number', '!=', '')
            ->pluck('table_number')
            ->unique()
            ->values()
            ->toArray();

        // 4. Cafe Settings
        $shopLogoUrl = null;
        if ($setting && $setting->shop_logo) {
            $shopLogoUrl = Str::startsWith($setting->shop_logo, 'http')
                ? $setting->shop_logo
                : asset('storage/' . $setting->shop_logo);
        }
        $cafeSettings = [
            'shop_name' => $setting->shop_name ?? 'Cafe POS',
            'address' => $setting->address ?? 'Alamat Toko',
            'phone' => $setting->phone ?? '',
            'shop_logo_url' => $shopLogoUrl,
            'show_logo_receipt' => (bool) ($setting->show_logo_receipt ?? true),
            'receipt_footer' => $setting->receipt_footer ?? 'Terima Kasih Atas Kunjungannya!',
            'auto_print_receipt' => (bool) ($setting->auto_print_receipt ?? true),
            'auto_print_kitchen' => (bool) ($setting->auto_print_kitchen ?? false),
            'wifi_name' => $setting->wifi_name ?? '',
            'wifi_password' => $setting->wifi_password ?? '',
            'point_enabled' => (bool) ($setting->point_enabled ?? true),
            'point_spend_per_point' => (int) ($setting->point_spend_per_point ?? 10000),
            'point_exchange_rate' => (int) ($setting->point_exchange_rate ?? 1000),
            'point_min_redeem' => (int) ($setting->point_min_redeem ?? 5),
            'tax_enabled' => (bool) ($taxConfig['enabled'] ?? false),
            'tax_name' => (string) (($taxConfig['name'] ?? '') ?: 'Pajak'),
            'tax_rate' => (float) ($taxConfig['rate'] ?? 0),
            'tax_mode' => (string) ($taxConfig['mode'] ?? 'exclude'),
            'printer_paper_width' => 58, // 58mm thermal standard
        ];

        // 5. Active Shift
        $activeShift = CashierShift::where('user_id', $user->id)
            ->where('status', 'open')
            ->latest()
            ->first();
        if ($activeShift) {
            $activeShift->recalculateTotals();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role,
                ],
                'categories' => $categories,
                'products' => $products,
                'addons' => $addons,
                'occupied_tables' => $occupiedTables,
                'open_bills_count' => $openBillsCount,
                'settings' => $cafeSettings,
                'has_active_shift' => !is_null($activeShift),
                'active_shift' => $activeShift ? $this->formatShiftData($activeShift) : null,
                'order_types' => [
                    ['key' => 'dine_in', 'label' => 'Dine In (Meja)'],
                    ['key' => 'take_away', 'label' => 'Take Away'],
                    ['key' => 'delivery', 'label' => 'Delivery'],
                ],
                'payment_methods' => [
                    ['key' => 'cash', 'label' => 'Tunai (Cash)'],
                    ['key' => 'qris', 'label' => 'QRIS'],
                    ['key' => 'transfer', 'label' => 'Transfer Bank'],
                    ['key' => 'debit', 'label' => 'Kartu Debit / EDC'],
                ],
                'quick_cash_presets' => [10000, 20000, 50000, 100000, 200000],
                'loyalty' => [
                    'enabled' => (bool) ($setting->point_enabled ?? true),
                    'spend_per_point' => (int) ($setting->point_spend_per_point ?? 10000),
                    'exchange_rate' => (int) ($setting->point_exchange_rate ?? 1000),
                    'min_redeem' => (int) ($setting->point_min_redeem ?? 5),
                ],
                'server_time' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Get All Active Add-ons & Toppings for POS.
     */

    public function getAddons(Request $request)
    {
        $addons = Addon::where('is_active', true)
            ->with(['categories:id,name'])
            ->orderBy('name', 'asc')
            ->get()
            ->map(function ($addon) {

                return [
                    'id' => $addon->id,
                    'name' => $addon->name,
                    'price' => (float) $addon->price,
                    'harga_beli' => (float) ($addon->harga_beli ?? 0),
                    'category_ids' => $addon->categories->pluck('id')->toArray(),
                    'category_names' => $addon->categories->pluck('name')->toArray(),
                    'is_active' => (bool) $addon->is_active,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $addons,
        ]);
    }

    /**
     * Get Current Shift details.
     */
}
