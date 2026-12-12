<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom station ('bar' | 'kitchen') di categories
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'station')) {
                $table->string('station', 20)->default('bar')->after('description');
            }
        });

        // Auto-klasifikasi kategori yang sudah ada (Makanan -> kitchen, Minuman -> bar)
        if (Schema::hasTable('categories')) {
            $categories = DB::table('categories')->select('id', 'name')->get();
            foreach ($categories as $cat) {
                $lower = strtolower((string) $cat->name);
                $isKitchen = str_contains($lower, 'food')
                    || str_contains($lower, 'main')
                    || str_contains($lower, 'makan')
                    || str_contains($lower, 'snack')
                    || str_contains($lower, 'appetizer')
                    || str_contains($lower, 'pastry')
                    || str_contains($lower, 'bakery')
                    || str_contains($lower, 'dessert')
                    || str_contains($lower, 'rice')
                    || str_contains($lower, 'noodle');

                DB::table('categories')
                    ->where('id', $cat->id)
                    ->update(['station' => $isKitchen ? 'kitchen' : 'bar']);
            }
        }

        // 2. Tambah konfigurasi 3-slot printer (Kasir, Barista, Dapur) di settings
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'printer_cashier_mode')) {
                $table->string('printer_cashier_mode', 20)->default('browser')->after('auto_print_kitchen');
            }
            if (!Schema::hasColumn('settings', 'printer_cashier_ip')) {
                $table->string('printer_cashier_ip', 64)->nullable()->after('printer_cashier_mode');
            }
            if (!Schema::hasColumn('settings', 'printer_cashier_port')) {
                $table->unsignedInteger('printer_cashier_port')->default(9100)->after('printer_cashier_ip');
            }

            if (!Schema::hasColumn('settings', 'printer_bar_mode')) {
                $table->string('printer_bar_mode', 20)->default('follow_cashier')->after('printer_cashier_port');
            }
            if (!Schema::hasColumn('settings', 'printer_bar_ip')) {
                $table->string('printer_bar_ip', 64)->nullable()->after('printer_bar_mode');
            }
            if (!Schema::hasColumn('settings', 'printer_bar_port')) {
                $table->unsignedInteger('printer_bar_port')->default(9100)->after('printer_bar_ip');
            }

            if (!Schema::hasColumn('settings', 'printer_kitchen_mode')) {
                $table->string('printer_kitchen_mode', 20)->default('follow_cashier')->after('printer_bar_port');
            }
            if (!Schema::hasColumn('settings', 'printer_kitchen_ip')) {
                $table->string('printer_kitchen_ip', 64)->nullable()->after('printer_kitchen_mode');
            }
            if (!Schema::hasColumn('settings', 'printer_kitchen_port')) {
                $table->unsignedInteger('printer_kitchen_port')->default(9100)->after('printer_kitchen_ip');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $cols = [
                'printer_cashier_mode', 'printer_cashier_ip', 'printer_cashier_port',
                'printer_bar_mode', 'printer_bar_ip', 'printer_bar_port',
                'printer_kitchen_mode', 'printer_kitchen_ip', 'printer_kitchen_port',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'station')) {
                $table->dropColumn('station');
            }
        });
    }
};
