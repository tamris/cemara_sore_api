<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'owner@cemarasore.com'],
            [
                'name' => 'Owner Cemara Sore',
                'password' => Hash::make('owner123'),
                'pin' => '123456',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'kasir@cemarasore.com'],
            [
                'name' => 'Kasir 1',
                'password' => Hash::make('123456'),
                'pin' => '112233',
                'role' => 'kasir',
                'is_active' => true,
            ]
        );
    }
}
