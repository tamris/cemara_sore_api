<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom konfigurasi Spin Wheel & Voucher di settings
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'spin_cost_points')) {
                $table->unsignedInteger('spin_cost_points')->default(10)->after('point_min_redeem');
            }
            if (!Schema::hasColumn('settings', 'voucher_expiry_days')) {
                $table->unsignedInteger('voucher_expiry_days')->default(14)->after('spin_cost_points');
            }
        });

        // 2. Tabel daftar hadiah Spin Wheel
        if (!Schema::hasTable('spin_prizes')) {
            Schema::create('spin_prizes', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120);
                $table->string('type', 30)->default('discount_nominal'); // free_product | discount_percent | discount_nominal | merchandise
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->decimal('value', 12, 2)->default(0);
                $table->unsignedInteger('weight')->default(10);
                $table->string('color', 20)->default('#102F15');
                $table->boolean('is_active')->default(true);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 3. Tabel voucher digital hasil Spin Wheel
        if (!Schema::hasTable('member_vouchers')) {
            Schema::create('member_vouchers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('spin_prize_id')->nullable()->constrained('spin_prizes')->nullOnDelete();
                $table->string('code', 24)->unique();
                $table->string('title', 150);
                $table->string('type', 30);
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
                $table->decimal('value', 12, 2)->default(0);
                $table->string('status', 20)->default('active'); // active | used | expired
                $table->timestamp('expires_at')->nullable();
                $table->timestamp('used_at')->nullable();
                $table->foreignId('used_by_user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('used_in_transaction_id')->nullable()->constrained('transactions')->nullOnDelete();
                $table->timestamps();

                $table->index(['customer_id', 'status']);
                $table->index(['status', 'expires_at']);
            });
        }

        // 4. Tambah kolom audit voucher di transactions
        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'voucher_code')) {
                $table->string('voucher_code', 24)->nullable()->after('points_discount_amount');
            }
            if (!Schema::hasColumn('transactions', 'voucher_discount')) {
                $table->decimal('voucher_discount', 12, 2)->default(0)->after('voucher_code');
            }
        });

        // 5. Update default minimal belanja 1 poin flat ke Rp 25.000 jika masih default lama 10.000
        if (Schema::hasTable('settings')) {
            DB::table('settings')
                ->where('point_spend_per_point', 10000)
                ->update([
                    'point_spend_per_point' => 25000,
                    'spin_cost_points' => 10,
                    'voucher_expiry_days' => 14,
                ]);
        }

        // 6. Seed default 6 hadiah Spin Wheel (100% dapat hadiah, tanpa zonk)
        if (Schema::hasTable('spin_prizes') && DB::table('spin_prizes')->count() === 0) {
            $americano = DB::table('products')
                ->whereNull('deleted_at')
                ->where('name', 'like', '%Americano%')
                ->first();
            $latte = DB::table('products')
                ->whereNull('deleted_at')
                ->where(function ($q) {
                    $q->where('name', 'like', '%Palm Sugar%')
                      ->orWhere('name', 'like', '%Latte%')
                      ->orWhere('name', 'like', '%Kopi Susu%');
                })
                ->first();

            $now = now();
            DB::table('spin_prizes')->insert([
                [
                    'name' => 'Diskon 10%',
                    'type' => 'discount_percent',
                    'product_id' => null,
                    'value' => 10,
                    'weight' => 30,
                    'color' => '#102F15',
                    'is_active' => true,
                    'sort_order' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Potongan Rp 5.000',
                    'type' => 'discount_nominal',
                    'product_id' => null,
                    'value' => 5000,
                    'weight' => 25,
                    'color' => '#D8CBB7',
                    'is_active' => true,
                    'sort_order' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Potongan Rp 10.000',
                    'type' => 'discount_nominal',
                    'product_id' => null,
                    'value' => 10000,
                    'weight' => 20,
                    'color' => '#194320',
                    'is_active' => true,
                    'sort_order' => 3,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => $americano ? 'Gratis ' . $americano->name : 'Gratis Americano',
                    'type' => $americano ? 'free_product' : 'discount_nominal',
                    'product_id' => $americano?->id,
                    'value' => $americano ? 0 : 18000,
                    'weight' => 15,
                    'color' => '#B89B72',
                    'is_active' => true,
                    'sort_order' => 4,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => 'Diskon 20%',
                    'type' => 'discount_percent',
                    'product_id' => null,
                    'value' => 20,
                    'weight' => 7,
                    'color' => '#24522C',
                    'is_active' => true,
                    'sort_order' => 5,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'name' => $latte ? 'Gratis ' . $latte->name : 'Potongan Rp 25.000',
                    'type' => $latte ? 'free_product' : 'discount_nominal',
                    'product_id' => $latte?->id,
                    'value' => $latte ? 0 : 25000,
                    'weight' => 3,
                    'color' => '#8F7048',
                    'is_active' => true,
                    'sort_order' => 6,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'voucher_discount')) {
                $table->dropColumn('voucher_discount');
            }
            if (Schema::hasColumn('transactions', 'voucher_code')) {
                $table->dropColumn('voucher_code');
            }
        });

        Schema::dropIfExists('member_vouchers');
        Schema::dropIfExists('spin_prizes');

        Schema::table('settings', function (Blueprint $table) {
            if (Schema::hasColumn('settings', 'voucher_expiry_days')) {
                $table->dropColumn('voucher_expiry_days');
            }
            if (Schema::hasColumn('settings', 'spin_cost_points')) {
                $table->dropColumn('spin_cost_points');
            }
        });
    }
};
