<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spin_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 12);
            $table->timestamp('expires_at');
            $table->timestamp('unlocked_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->unsignedInteger('spins_count')->default(0);
            $table->timestamps();

            $table->index(['customer_id', 'expires_at']);
            $table->index(['customer_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spin_sessions');
    }
};
