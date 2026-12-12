<?php

namespace App\Http\Controllers\Api\Pos;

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

class AvailabilityController extends Controller
{
    public function getAvailability(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $categories = Category::withCount('products')->orderBy('name', 'asc')->get()->map(function ($cat) {

            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'is_active' => (bool) ($cat->is_active ?? true),
                'products_count' => (int) $cat->products_count,
            ];
        });
        $productQuery = Product::with('category')->orderBy('name', 'asc');
        if ($search) {
            $productQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }
        if ($categoryId) {
            $productQuery->where('category_id', $categoryId);
        }
        $products = $productQuery->get()->map(function ($p) {

            return [
                'id' => $p->id,
                'category_id' => $p->category_id,
                'category_name' => $p->category?->name ?? 'Menu',
                'name' => $p->name,
                'sku' => $p->sku,
                'price' => (float) $p->price,
                'image_url' => $p->image ? asset('storage/' . $p->image) : null,
                'is_active' => (bool) $p->is_active,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'categories' => $categories,
                'products' => $products,
            ],
        ]);
    }

    /**
     * Toggle Product Availability.
     */

    public function toggleProductAvailability($id)
    {
        $product = Product::find($id);
        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }
        $product->is_active = !$product->is_active;
        $product->save();
        $statusLabel = $product->is_active ? 'Tersedia di Kasir' : 'Habis / Kosong';

        return response()->json([
            'success' => true,
            'message' => "Menu '{$product->name}' berhasil diubah menjadi {$statusLabel}.",
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'is_active' => (bool) $product->is_active,
            ],
        ]);
    }

    /**
     * Toggle Category Availability.
     */

    public function toggleCategoryAvailability($id)
    {
        $category = Category::find($id);
        if (!$category) {

            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.',
            ], 404);
        }
        $category->is_active = !($category->is_active ?? true);
        $category->save();
        $statusLabel = $category->is_active ? 'Aktif di POS' : 'Non-Aktif (Disembunyikan)';

        return response()->json([
            'success' => true,
            'message' => "Kategori '{$category->name}' berhasil diubah menjadi {$statusLabel}.",
            'data' => [
                'id' => $category->id,
                'name' => $category->name,
                'is_active' => (bool) $category->is_active,
            ],
        ]);
    }

    // ==========================================

    // ONLINE ORDERS (PESANAN MASUK SELF-ORDER)

    // ==========================================

    /**
     * Get list of incoming online orders with status filters, search, and live stats.
     */
}
