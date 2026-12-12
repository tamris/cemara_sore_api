<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_name',
        'address',
        'phone',
        'shop_logo',
        'show_logo_receipt',
        'is_online_order_active',
        'receipt_footer',
        'auto_print_receipt',
        'auto_print_kitchen',
        'printer_cashier_mode',
        'printer_cashier_ip',
        'printer_cashier_port',
        'printer_bar_mode',
        'printer_bar_ip',
        'printer_bar_port',
        'printer_kitchen_mode',
        'printer_kitchen_ip',
        'printer_kitchen_port',
        'wifi_name',
        'wifi_password',
        'telegram_bot_token',
        'telegram_chat_id',
        'telegram_notify_trx',
        'telegram_notify_shift',
        'telegram_notify_void',
        'telegram_owner_bot_token',
        'telegram_owner_chat_id',
        'point_enabled',
        'point_spend_per_point',
        'point_exchange_rate',
        'point_min_redeem',
        'spin_cost_points',
        'voucher_expiry_days',
        'tax_enabled',
        'tax_name',
        'tax_rate',
        'tax_mode',
        'show_tax_receipt',
    ];

    protected $casts = [
        'show_logo_receipt' => 'boolean',
        'is_online_order_active' => 'boolean',
        'auto_print_receipt' => 'boolean',
        'auto_print_kitchen' => 'boolean',
        'printer_cashier_port' => 'integer',
        'printer_bar_port' => 'integer',
        'printer_kitchen_port' => 'integer',
        'telegram_notify_trx' => 'boolean',
        'telegram_notify_shift' => 'boolean',
        'telegram_notify_void' => 'boolean',
        'point_enabled' => 'boolean',
        'point_spend_per_point' => 'integer',
        'point_exchange_rate' => 'integer',
        'point_min_redeem' => 'integer',
        'spin_cost_points' => 'integer',
        'voucher_expiry_days' => 'integer',
        'tax_enabled' => 'boolean',
        'tax_rate' => 'decimal:2',
        'show_tax_receipt' => 'boolean',
    ];
}
