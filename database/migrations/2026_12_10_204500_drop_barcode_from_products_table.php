<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                try {
                    $table->dropUnique('products_barcode_unique');
                } catch (\Throwable $e) {
                    // Index might already be absent
                }
            });

            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('barcode');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('products', 'barcode')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('barcode')->unique()->nullable()->after('price');
            });
        }
    }
};
