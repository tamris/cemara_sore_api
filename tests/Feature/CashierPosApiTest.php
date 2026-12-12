<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\MemberVoucher;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CashierPosApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Setting::create([
            'shop_name' => 'Cemara Sore',
            'point_enabled' => true,
            'point_spend_per_point' => 25000,
            'spin_cost_points' => 10,
            'voucher_expiry_days' => 14,
        ]);
    }

    public function test_removed_admin_api_routes_return_404(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/dashboard')->assertNotFound();
        $this->getJson('/api/admin/products')->assertNotFound();
        $this->getJson('/api/admin/ingredients')->assertNotFound();
        $this->getJson('/api/admin/hpp/summary')->assertNotFound();
        $this->getJson('/api/menu-sales')->assertNotFound();
    }

    public function test_unauthenticated_cannot_access_pos_loyalty_endpoints(): void
    {
        $this->postJson('/api/pos/vouchers/validate', ['code' => 'VCR-123456'])->assertUnauthorized();
        $this->postJson('/api/pos/spin-sessions/generate', ['customer_id' => 1])->assertUnauthorized();
    }

    public function test_cashier_can_generate_check_and_revoke_spin_session_via_api(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $customer = Customer::create(['name' => 'Raka', 'phone' => '081234567890', 'points_balance' => 20]);
        Sanctum::actingAs($cashier);

        // Generate 6-digit code
        $gen = $this->postJson('/api/pos/spin-sessions/generate', [
            'customer_id' => $customer->id,
        ]);
        $gen->assertCreated()
            ->assertJsonPath('success', true);

        $code = $gen->json('data.code');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);

        // Check active session
        $this->getJson("/api/pos/spin-sessions/active/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('data.active_session.code', $code);

        // Revoke session
        $this->postJson('/api/pos/spin-sessions/revoke', [
            'customer_id' => $customer->id,
        ])->assertOk()->assertJsonPath('data.revoked_count', 1);

        // Active session is now null
        $this->getJson("/api/pos/spin-sessions/active/{$customer->id}")
            ->assertOk()
            ->assertJsonPath('data.active_session', null);
    }

    public function test_cashier_can_validate_digital_voucher_and_blocks_wrong_owner(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $ownerA = Customer::create(['name' => 'Ayu', 'phone' => '081200001111', 'points_balance' => 0]);
        $ownerB = Customer::create(['name' => 'Bima', 'phone' => '081200002222', 'points_balance' => 0]);

        $voucher = MemberVoucher::create([
            'customer_id' => $ownerA->id,
            'code' => LoyaltyService::generateVoucherCode(),
            'title' => 'Potongan Rp 10.000',
            'type' => 'discount_nominal',
            'value' => 10000,
            'status' => 'active',
            'expires_at' => now()->addDays(14),
        ]);

        Sanctum::actingAs($cashier);

        // Wrong member rejected
        $this->postJson('/api/pos/vouchers/validate', [
            'code' => $voucher->code,
            'customer_id' => $ownerB->id,
            'subtotal' => 50000,
        ])->assertUnprocessable()->assertJsonPath('valid', false);

        // Matching member succeeds
        $this->postJson('/api/pos/vouchers/validate', [
            'code' => $voucher->code,
            'customer_id' => $ownerA->id,
            'subtotal' => 50000,
        ])->assertOk()
            ->assertJsonPath('valid', true)
            ->assertJsonPath('data.discount_amount', 10000);
    }

    public function test_kitchen_tickets_endpoint_splits_barista_and_kitchen_items(): void
    {
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $barCat = Category::create(['name' => 'Espresso & Coffee', 'station' => 'bar', 'is_active' => true]);
        $kitchenCat = Category::create(['name' => 'Pastry & Bakery', 'station' => 'kitchen', 'is_active' => true]);

        $latte = Product::create(['name' => 'Caffe Latte', 'sku' => 'SKU-LATTE', 'category_id' => $barCat->id, 'price' => 25000, 'is_active' => true]);
        $croissant = Product::create(['name' => 'Butter Croissant', 'sku' => 'SKU-CROI', 'category_id' => $kitchenCat->id, 'price' => 22000, 'is_active' => true]);

        $tx = Transaction::create([
            'user_id' => $cashier->id,
            'subtotal' => 47000,
            'discount' => 0,
            'tax' => 0,
            'total' => 47000,
            'pay_amount' => 50000,
            'change_amount' => 3000,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        TransactionDetail::create([
            'transaction_id' => $tx->id,
            'product_id' => $latte->id,
            'product_name' => $latte->name,
            'quantity' => 1,
            'price' => 25000,
            'subtotal' => 25000,
        ]);
        TransactionDetail::create([
            'transaction_id' => $tx->id,
            'product_id' => $croissant->id,
            'product_name' => $croissant->name,
            'quantity' => 1,
            'price' => 22000,
            'subtotal' => 22000,
        ]);

        Sanctum::actingAs($cashier);

        $res = $this->getJson("/api/pos/transactions/{$tx->id}/kitchen-tickets");
        $res->assertOk()
            ->assertJsonPath('data.barista.has_items', true)
            ->assertJsonPath('data.kitchen.has_items', true)
            ->assertJsonCount(1, 'data.barista.items')
            ->assertJsonCount(1, 'data.kitchen.items');
    }
}
