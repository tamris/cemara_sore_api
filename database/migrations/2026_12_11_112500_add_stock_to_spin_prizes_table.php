<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spin_prizes', function (Blueprint $table) {
            if (!Schema::hasColumn('spin_prizes', 'stock')) {
                $table->unsignedInteger('stock')->nullable()->after('weight');
            }
        });
    }

    public function down(): void
    {
        Schema::table('spin_prizes', function (Blueprint $table) {
            if (Schema::hasColumn('spin_prizes', 'stock')) {
                $table->dropColumn('stock');
            }
        });
    }
};
