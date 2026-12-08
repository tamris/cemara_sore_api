<?php

namespace Tests\Feature;

use App\Models\CashierShift;
use App\Models\CashMovement;
use App\Models\Transaction;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityAndAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_inactive_user_api_token_is_blocked_and_revoked(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'pin' => '654321',
        ]);

        $token = $user->createToken('POS-Device')->plainTextToken;

        // Deactivate user after token was issued
        $user->update(['is_active' => false]);

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me');

        $response->assertStatus(403)
            ->assertJson(['success' => false]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_inactive_user_web_session_is_logged_out(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->get('/pos');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_pin_login_replaces_old_token_for_same_device(): void
    {
        $user = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
            'pin' => '778899',
        ]);

        $this->postJson('/api/auth/pin-login', [
            'pin' => '778899',
            'device_name' => 'Tablet-1',
        ])->assertOk();

        $this->postJson('/api/auth/pin-login', [
            'pin' => '778899',
            'device_name' => 'Tablet-1',
        ])->assertOk();

        $this->assertEquals(1, $user->tokens()->where('name', 'Tablet-1')->count());
    }

    public function test_telegram_webhook_info_is_no_longer_public(): void
    {
        $this->getJson('/api/telegram/webhook-info')->assertStatus(404);
        $this->getJson('/api/telegram/owner/webhook-info')->assertStatus(404);
        $this->getJson('/api/admin/telegram/webhook-info')->assertStatus(401);
    }

    public function test_midtrans_webhook_rejects_empty_server_key_and_is_idempotent(): void
    {
        Bus::fake();

        $user = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $tx = Transaction::create([
            'user_id' => $user->id,
            'subtotal' => 25000,
            'discount' => 0,
            'tax' => 0,
            'total' => 25000,
            'paid' => 0,
            'change' => 0,
            'payment_method' => 'qris',
            'order_source' => 'self_order',
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ]);

        // 1. Empty server key must be rejected
        config(['midtrans.server_key' => '']);
        $service = new MidtransService();
        $res = $service->handleNotification([
            'order_id' => $tx->invoice_number,
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'signature_key' => hash('sha512', $tx->invoice_number . '200' . '25000.00' . ''),
            'transaction_status' => 'settlement',
        ]);
        $this->assertEquals('error', $res['status']);

        // 2. Valid signature marks paid
        $serverKey = 'SB-Mid-server-TESTKEY123';
        config(['midtrans.server_key' => $serverKey]);
        $sig = hash('sha512', $tx->invoice_number . '200' . '25000.00' . $serverKey);

        $resPaid = $service->handleNotification([
            'order_id' => $tx->invoice_number,
            'status_code' => '200',
            'gross_amount' => '25000.00',
            'signature_key' => $sig,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
        ]);
        $this->assertEquals('success', $resPaid['status']);
        $tx->refresh();
        $this->assertEquals('paid', $tx->payment_status);
        $this->assertEquals('processing', $tx->status);

        // 3. Stale expire webhook must NOT cancel an already-paid order
        $expireSig = hash('sha512', $tx->invoice_number . '202' . '25000.00' . $serverKey);
        $service->handleNotification([
            'order_id' => $tx->invoice_number,
            'status_code' => '202',
            'gross_amount' => '25000.00',
            'signature_key' => $expireSig,
            'transaction_status' => 'expire',
        ]);
        $tx->refresh();
        $this->assertEquals('paid', $tx->payment_status);
        $this->assertEquals('processing', $tx->status);
    }

    public function test_cash_movement_and_shift_sql_aggregations_are_accurate(): void
    {
        $user = User::factory()->create(['role' => 'kasir', 'is_active' => true]);
        $shift = CashierShift::create([
            'user_id' => $user->id,
            'start_time' => now(),
            'starting_cash' => 100000,
            'expected_cash' => 100000,
            'status' => 'open',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'shift_id' => $shift->id,
            'subtotal' => 50000,
            'discount' => 0,
            'tax' => 0,
            'total' => 50000,
            'paid' => 50000,
            'change' => 0,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'shift_id' => $shift->id,
            'subtotal' => 30000,
            'discount' => 0,
            'tax' => 0,
            'total' => 30000,
            'paid' => 30000,
            'change' => 0,
            'payment_method' => 'qris',
            'status' => 'completed',
        ]);

        CashMovement::create([
            'user_id' => $user->id,
            'shift_id' => $shift->id,
            'category_name' => 'Operasional',
            'type' => 'out',
            'source' => 'drawer',
            'amount' => 15000,
            'notes' => 'Beli es batu',
        ]);

        $shift->recalculateTotals();
        $this->assertEquals(80000.0, (float) $shift->total_sales);
        $this->assertEquals(50000.0, (float) $shift->cash_sales);
        $this->assertEquals(30000.0, (float) $shift->qris_sales);
        $this->assertEquals(15000.0, (float) $shift->total_cash_out);
        $this->assertEquals(135000.0, (float) $shift->expected_cash);

        $balances = CashMovement::getStoreRealBalances();
        $this->assertEquals(35000.0, $balances['cash_balance']);
        $this->assertEquals(30000.0, $balances['bank_balance']);
        $this->assertEquals(65000.0, $balances['total_real_balance']);
    }

    public function test_database_seeder_runs_cleanly_on_sqlite(): void
    {
        $this->seed();
        $this->assertDatabaseHas('users', ['email' => 'owner@cemarasore.com', 'pin' => '123456']);
        $this->assertDatabaseHas('settings', ['shop_name' => 'Cemara Sore']);
    }

    public function test_self_order_feature_flag_hides_and_restores_routes_and_ui(): void
    {
        // Disabled state (default)
        config(['app.self_order_enabled' => false]);

        $this->get('/order')->assertRedirect('/');
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Start Self-Order');

        // Enabled state (future re-activation)
        config(['app.self_order_enabled' => true]);

        $this->get('/order')->assertOk();
        $this->get('/')
            ->assertOk()
            ->assertSee('Start Self-Order');
    }

    public function test_coming_soon_page_renders_successfully(): void
    {
        $this->get('/coming-soon')
            ->assertOk()
            ->assertSee('Est. 2027')
            ->assertSee('Sapa via WhatsApp')
            ->assertSee('cemarasore@gmail.com');
    }

    public function test_buku_menu_progressive_disclosure_limits_and_expands_cleanly(): void
    {
        $coffeeCat = \App\Models\Category::create(['name' => 'Espresso & Coffee']);
        $nonCoffeeCat = \App\Models\Category::create(['name' => 'Non-Coffee & Tea']);

        for ($i = 1; $i <= 10; $i++) {
            \App\Models\Product::create([
                'category_id' => $i <= 6 ? $coffeeCat->id : $nonCoffeeCat->id,
                'name' => "Menu Test {$i}",
                'sku' => "SKU{$i}",
                'price' => 20000 + ($i * 1000),
                'is_active' => true,
            ]);
        }

        $nasiGoreng = new \App\Models\Product(['name' => 'Nasi Goreng Cemara']);
        $americano = new \App\Models\Product(['name' => 'Americano']);
        $this->assertSame('NG', $nasiGoreng->initials);
        $this->assertSame('AM', $americano->initials);

        \Livewire\Livewire::test(\App\Livewire\Customer\CafeLanding::class)
            ->assertViewHas('visibleProducts', fn ($items) => $items->count() === 8)
            ->assertViewHas('totalActiveProducts', 10)
            ->assertViewHas('remainingMenuCount', 2)
            ->assertViewHas('canToggleMenu', true)
            ->assertSee('Tampilkan 2 Menu Lainnya')
            ->call('expandMenu')
            ->assertViewHas('visibleProducts', fn ($items) => $items->count() === 10)
            ->assertViewHas('remainingMenuCount', 0)
            ->assertSee('Ringkas Daftar Menu')
            ->call('collapseMenu')
            ->assertDispatched('menu-collapsed')
            ->assertViewHas('visibleProducts', fn ($items) => $items->count() === 8)
            ->assertSee('Tampilkan 2 Menu Lainnya')
            ->call('expandMenu')
            ->assertViewHas('visibleProducts', fn ($items) => $items->count() === 10)
            ->call('selectCategory', $coffeeCat->id)
            ->assertSet('showAllMenu', false)
            ->assertViewHas('visibleProducts', fn ($items) => $items->count() === 6)
            ->assertViewHas('totalActiveProducts', 10)
            ->assertViewHas('canToggleMenu', false);
    }
}
