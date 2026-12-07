<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('categories')->truncate();
        Schema::enableForeignKeyConstraints();

        $categories = [
            [
                'id' => 1,
                'name' => 'Espresso & Coffee',
                'description' => 'Kopi racikan barista khas cafe (Hot & Iced)'
            ],
            [
                'id' => 2,
                'name' => 'Non-Coffee & Tea',
                'description' => 'Minuman non-kopi segar, matcha, cokelat, dan artisan tea'
            ],
            [
                'id' => 3,
                'name' => 'Pastry & Bakery',
                'description' => 'Croissant, roti panggang, dan dessert manis pendamping kopi'
            ],
            [
                'id' => 4,
                'name' => 'Main Course & Food',
                'description' => 'Makanan berat pilihan (Rice Bowl, Pasta, Nasi Goreng)'
            ],
            [
                'id' => 5,
                'name' => 'Snacks & Appetizers',
                'description' => 'Camilan gurih dan finger food untuk bersantai'
            ]
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert([
                'id' => $category['id'],
                'name' => $category['name'],
                'description' => $category['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}