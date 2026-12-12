<?php

namespace Tests\Feature;

use App\Livewire\Customer\ClaimPoints;
use App\Livewire\Customer\MemberCard;
use App\Livewire\Settings\SettingIndex;
use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\CustomerPointHistory;
use App\Models\MemberVoucher;
use App\Models\Product;
use App\Models\Setting;
use App\Models\SpinPrize;
use App\Models\Transaction;
use App\Models\User;
use App\Services\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class LoyaltySecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createSetting(): Setting
    {
        return Setting::first() ?? Setting::create([
            'shop_name' => 'Cemara Sore',
            'address' => 'Brebes',
            'point_enabled' => true,
            'point_spend_per_point' => 25000,
            'point_exchange_rate' => 1000,
            'point_min_redeem' => 10,
            'spin_cost_points' => 10,
            'voucher_expiry_days' => 14,
        ]);
    }

    public function test_claim_points_no_longer_exposes_sequential_invoice_search_method(): void
    {
        $this->assertFalse(method_exists(ClaimPoints::class, 'searchToken'));
    }

    public function test_claim_token_is_16_chars_and_voucher_code_is_6_chars(): void
    {
        $token = LoyaltyService::generateClaimToken();
        $code = LoyaltyService::generateVoucherCode();

        $this->assertSame(16, strlen($token));
        $this->assertMatchesRegularExpression('/^[A-F0-9]{16}$/', $token);
        $this->assertMatchesRegularExpression('/^VCR-[A-HJ-NP-Z2-9]{6}$/', $code);
    }

    public function test_voided_and_pending_receipts_cannot_be_claimed(): void
    {
        $this->createSetting();
        $user = User::factory()->create(['role' => 'kasir', 'is_active' => true]);

        $cancelledTx = Transaction::create([
            'user_id' => $user->id,
            'subtotal' => 50000,
            'discount' => 0,
            'tax' => 0,
            'total' => 50000,
            'paid' => 50000,
            'change' => 0,
            'payment_method' => 'cash',
            'status' => 'cancelled',
            'payment_status' => 'paid',
            'points_earned' => 1,
            'claim_token' => LoyaltyService::generateClaimToken(),
        ]);

        $resCancelled = LoyaltyService::claimReceipt($cancelledTx->claim_token, '081234567890', 'Budi');
        $this->assertFalse($resCancelled['success']);

        $pendingTx = Transaction::create([
            'user_id' => $user->id,
            'subtotal' => 50000,
            'discount' => 0,
            'tax' => 0,
            'total' => 50000,
            'paid' => 0,
            'change' => 0,
            'payment_method' => 'cash',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'points_earned' => 1,
            'claim_token' => LoyaltyService::generateClaimToken(),
        ]);

        $resPending = LoyaltyService::claimReceipt($pendingTx->claim_token, '081234567890', 'Budi');
        $this->assertFalse($resPending['success']);
    }

    public function test_existing_member_name_is_not_overwritten_by_find_or_create(): void
    {
        $existing = Customer::create([
            'name' => 'Tama Asli',
            'phone' => '081200001111',
            'points_balance' => 5,
        ]);

        $resolved = LoyaltyService::findOrCreateCustomer('0812-0000-1111', 'Nama Palsu');
        $this->assertSame($existing->id, $resolved->id);
        $this->assertSame('Tama Asli', $resolved->fresh()->name);
    }

    public function test_void_reversal_revokes_earned_points_clears_claim_token_and_is_idempotent(): void
    {
        $this->createSetting();
        $user = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = Customer::create([
            'name' => 'Raka',
            'phone' => '081299998888',
            'points_balance' => 0,
        ]);

        $tx = Transaction::create([
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'subtotal' => 45000,
            'discount' => 0,
            'tax' => 0,
            'total' => 45000,
            'paid' => 45000,
            'change' => 0,
            'payment_method' => 'cash',
            'status' => 'completed',
            'payment_status' => 'paid',
            'points_earned' => 1,
            'claim_token' => LoyaltyService::generateClaimToken(),
        ]);

        LoyaltyService::addPoints($customer, 1, $tx, 'Earn test');
        $this->assertSame(1, $customer->fresh()->points_balance);

        // First reversal
        LoyaltyService::reversePointsForVoidTransaction($tx, $user->id);
        $this->assertSame(0, $customer->fresh()->points_balance);
        $this->assertNull($tx->fresh()->claim_token);

        // Second reversal (idempotent — must not double-deduct or duplicate history)
        LoyaltyService::reversePointsForVoidTransaction($tx, $user->id);
        $this->assertSame(0, $customer->fresh()->points_balance);
        $this->assertSame(
            1,
            CustomerPointHistory::where('transaction_id', $tx->id)->where('type', 'void_reversal')->count()
        );
    }

    public function test_spin_wheel_enforces_prize_stock_quota_and_blocks_when_exhausted(): void
    {
        $setting = $this->createSetting();
        SpinPrize::query()->delete();

        $limitedPrize = SpinPrize::create([
            'name' => 'Baju Cemara Sore',
            'type' => 'merchandise',
            'value' => 0,
            'weight' => 100,
            'stock' => 1,
            'color' => '#102F15',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $customer = Customer::create([
            'name' => 'Siti',
            'phone' => '081277776666',
            'points_balance' => 20,
        ]);

        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $session = LoyaltyService::generateSpinSession($customer, $cashier);
        $unlock = LoyaltyService::unlockSpinSession($customer, $session->code);
        $this->assertTrue($unlock['success']);

        // 1st spin succeeds and decrements stock to 0
        $first = LoyaltyService::spinWheel($customer, $setting, $session->id);
        $this->assertTrue($first['success']);
        $this->assertSame(0, $limitedPrize->fresh()->stock);
        $this->assertSame(10, $customer->fresh()->points_balance);

        // 2nd spin fails because all prize quotas are exhausted; points untouched
        $second = LoyaltyService::spinWheel($customer, $setting, $session->id);
        $this->assertFalse($second['success']);
        $this->assertSame(10, $customer->fresh()->points_balance);
    }

    public function test_spin_session_requires_cashier_code_allows_multi_spin_and_blocks_expired_or_revoked(): void
    {
        $setting = $this->createSetting();
        SpinPrize::query()->delete();
        SpinPrize::create([
            'name' => 'Potongan Rp 5.000',
            'type' => 'discount_nominal',
            'value' => 5000,
            'weight' => 100,
            'stock' => null,
            'color' => '#102F15',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $customerA = Customer::create(['name' => 'Andi', 'phone' => '081211110001', 'points_balance' => 30]);
        $customerB = Customer::create(['name' => 'Budi', 'phone' => '081211110002', 'points_balance' => 30]);
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);

        // 1. Spin without session is blocked
        $blocked = LoyaltyService::spinWheel($customerA, $setting, null);
        $this->assertFalse($blocked['success']);
        $this->assertTrue($blocked['requires_code'] ?? false);

        // 2. Cashier generates 6-digit code for customerA
        $session = LoyaltyService::generateSpinSession($customerA, $cashier, 5);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $session->code);

        // 3. CustomerB cannot unlock CustomerA's code (strict customer binding)
        $wrongMember = LoyaltyService::unlockSpinSession($customerB, $session->code);
        $this->assertFalse($wrongMember['success']);

        // 4. CustomerA unlocks with valid code -> can spin multiple times within 5 minutes
        $unlocked = LoyaltyService::unlockSpinSession($customerA, $session->code);
        $this->assertTrue($unlocked['success']);

        $spin1 = LoyaltyService::spinWheel($customerA, $setting, $session->id);
        $this->assertTrue($spin1['success']);
        $spin2 = LoyaltyService::spinWheel($customerA, $setting, $session->id);
        $this->assertTrue($spin2['success']);
        $this->assertSame(10, $customerA->fresh()->points_balance);
        $this->assertSame(2, $session->fresh()->spins_count);

        // 5. Revoked session is immediately rejected by backend
        LoyaltyService::revokeActiveSpinSessions($customerA, $cashier);
        $afterRevoke = LoyaltyService::spinWheel($customerA, $setting, $session->id);
        $this->assertFalse($afterRevoke['success']);
        $this->assertTrue($afterRevoke['requires_code'] ?? false);

        // 6. Expired session (> 5 minutes) is rejected by backend
        $session2 = LoyaltyService::generateSpinSession($customerA, $cashier, 5);
        LoyaltyService::unlockSpinSession($customerA, $session2->code);
        $session2->update(['expires_at' => now()->subSecond()]);

        $afterExpire = LoyaltyService::spinWheel($customerA, $setting, $session2->id);
        $this->assertFalse($afterExpire['success']);
        $this->assertTrue($afterExpire['requires_code'] ?? false);
    }

    public function test_voucher_validation_blocks_cross_member_mismatch_and_reuse(): void
    {
        $ownerA = Customer::create(['name' => 'Member A', 'phone' => '081211112222', 'points_balance' => 0]);
        $ownerB = Customer::create(['name' => 'Member B', 'phone' => '081233334444', 'points_balance' => 0]);
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);

        $voucher = MemberVoucher::create([
            'customer_id' => $ownerA->id,
            'code' => LoyaltyService::generateVoucherCode(),
            'title' => 'Potongan Rp 10.000',
            'type' => 'discount_nominal',
            'value' => 10000,
            'status' => 'active',
            'expires_at' => now()->addDays(14),
        ]);

        // Cross-member mismatch blocked
        $mismatch = LoyaltyService::validateVoucherCode($voucher->code, [], 50000, $ownerB->id);
        $this->assertFalse($mismatch['valid']);

        // Matching owner passes
        $matched = LoyaltyService::validateVoucherCode($voucher->code, [], 50000, $ownerA->id);
        $this->assertTrue($matched['valid']);
        $this->assertSame(10000.0, (float) $matched['discount_amount']);

        // Mark used -> 2nd attempt rejected
        $tx = Transaction::create([
            'user_id' => $cashier->id,
            'subtotal' => 50000,
            'discount' => 10000,
            'tax' => 0,
            'total' => 40000,
            'paid' => 40000,
            'change' => 0,
            'payment_method' => 'cash',
            'status' => 'completed',
            'payment_status' => 'paid',
            'voucher_code' => $voucher->code,
            'voucher_discount' => 10000,
        ]);
        LoyaltyService::markVoucherUsed($voucher, $tx, $cashier->id);

        $reused = LoyaltyService::validateVoucherCode($voucher->code, [], 50000, $ownerA->id);
        $this->assertFalse($reused['valid']);
    }

    public function test_member_card_lookup_is_rate_limited(): void
    {
        $this->createSetting();
        RateLimiter::clear('member-lookup:127.0.0.1');

        $component = Livewire::test(MemberCard::class);
        for ($i = 0; $i < 12; $i++) {
            $component->set('phone', '08120000000' . ($i % 9))->call('checkPoints');
        }

        $component->set('phone', '081200000099')
            ->call('checkPoints')
            ->assertHasErrors(['phone']);
    }

    public function test_non_admin_cannot_call_setting_index_save_prize(): void
    {
        $this->createSetting();
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);

        Livewire::actingAs($cashier)
            ->test(SettingIndex::class)
            ->set('prizeName', 'Hadiah Ilegal')
            ->set('prizeType', 'discount_nominal')
            ->set('prizeValue', 50000)
            ->set('prizeWeight', 100)
            ->call('savePrize')
            ->assertForbidden();
    }

    public function test_pos_api_rejects_legacy_redeem_points_and_uses_authoritative_product_price(): void
    {
        $this->createSetting();
        $cashier = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        CashierShift::create([
            'user_id' => $cashier->id,
            'start_time' => now(),
            'starting_cash' => 100000,
            'status' => 'open',
        ]);
        $category = Category::create(['name' => 'Coffee', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Americano',
            'sku' => 'AMR001',
            'price' => 25000,
            'harga_beli' => 8000,
            'is_active' => true,
        ]);
        $customer = Customer::create([
            'name' => 'Nadia',
            'phone' => '081255554444',
            'points_balance' => 15,
        ]);

        // 1. Legacy redeem_points is rejected with 422
        $resRedeem = $this->actingAs($cashier, 'sanctum')->postJson('/api/pos/checkout', [
            'order_type' => 'take_away',
            'payment_method' => 'cash',
            'paid' => 25000,
            'customer_id' => $customer->id,
            'redeem_points' => 10,
            'items' => [
                ['id' => $product->id, 'quantity' => 1, 'price' => 25000],
            ],
        ]);
        $resRedeem->assertStatus(422);

        // 2. Tampered low client price (Rp 1) is ignored; server enforces DB price Rp 25.000
        $resTamper = $this->actingAs($cashier, 'sanctum')->postJson('/api/pos/checkout', [
            'order_type' => 'take_away',
            'payment_method' => 'cash',
            'paid' => 100,
            'items' => [
                ['id' => $product->id, 'quantity' => 1, 'price' => 1],
            ],
        ]);
        $resTamper->assertStatus(422);
    }
}
