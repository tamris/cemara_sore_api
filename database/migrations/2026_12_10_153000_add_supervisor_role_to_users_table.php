<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(30) NOT NULL DEFAULT 'kasir'");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->whereNotIn('role', ['admin', 'kasir'])->update(['role' => 'kasir']);
            DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` ENUM('admin','kasir') NOT NULL DEFAULT 'kasir'");
        }
    }
};
