<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'tax_enabled')) {
                $table->boolean('tax_enabled')->default(false)->after('point_min_redeem');
            }
            if (!Schema::hasColumn('settings', 'tax_name')) {
                $table->string('tax_name', 50)->default('PB1')->after('tax_enabled');
            }
            if (!Schema::hasColumn('settings', 'tax_rate')) {
                $table->decimal('tax_rate', 5, 2)->default(10.00)->after('tax_name');
            }
            if (!Schema::hasColumn('settings', 'tax_mode')) {
                $table->string('tax_mode', 20)->default('exclude')->after('tax_rate'); // exclude | include
            }
            if (!Schema::hasColumn('settings', 'show_tax_receipt')) {
                $table->boolean('show_tax_receipt')->default(true)->after('tax_mode');
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            if (!Schema::hasColumn('transactions', 'tax_name')) {
                $table->string('tax_name', 50)->nullable()->after('tax');
            }
            if (!Schema::hasColumn('transactions', 'tax_rate')) {
                $table->decimal('tax_rate', 5, 2)->default(0)->after('tax_name');
            }
            if (!Schema::hasColumn('transactions', 'tax_mode')) {
                $table->string('tax_mode', 20)->default('exclude')->after('tax_rate'); // exclude | include
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $cols = array_filter(
                ['tax_enabled', 'tax_name', 'tax_rate', 'tax_mode', 'show_tax_receipt'],
                fn ($col) => Schema::hasColumn('settings', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('transactions', function (Blueprint $table) {
            $cols = array_filter(
                ['tax_name', 'tax_rate', 'tax_mode'],
                fn ($col) => Schema::hasColumn('transactions', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
