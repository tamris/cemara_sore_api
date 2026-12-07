<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add composite indexes on high-traffic columns for long-term query scalability.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->index(['status', 'created_at'], 'idx_transactions_status_created_at');
            $table->index(['order_source', 'payment_status'], 'idx_transactions_source_payment');
            $table->index('order_token', 'idx_transactions_order_token');
        });

        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'idx_cashier_shifts_user_status');
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->index(['type', 'source'], 'idx_cash_movements_type_source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex('idx_transactions_status_created_at');
            $table->dropIndex('idx_transactions_source_payment');
            $table->dropIndex('idx_transactions_order_token');
        });

        Schema::table('cashier_shifts', function (Blueprint $table) {
            $table->dropIndex('idx_cashier_shifts_user_status');
        });

        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropIndex('idx_cash_movements_type_source');
        });
    }
};
