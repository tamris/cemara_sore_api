<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        if (Setting::exists()) {
            return;
        }

        Setting::create([
            'shop_name' => 'Cemara Sore',
            'address' => 'Jl. Cemara Sore No. 1',
            'phone' => '0812-3456-7890',
            'receipt_footer' => "Terima kasih telah berkunjung ke Cemara Sore!\nEnjoy your fresh coffee & delicious food!",
            'wifi_name' => 'CemaraSore_Guest',
            'wifi_password' => 'cemarasore2026',
            'is_online_order_active' => true,
            'point_enabled' => true,
            'point_spend_per_point' => 10000,
            'point_exchange_rate' => 1000,
            'point_min_redeem' => 5,
        ]);
    }
}
