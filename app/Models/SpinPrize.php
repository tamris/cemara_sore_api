<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpinPrize extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'product_id',
        'value',
        'weight',
        'stock',
        'color',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'weight' => 'integer',
        'stock' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'free_product' => 'Gratis Menu',
            'discount_percent' => 'Diskon Persen',
            'discount_nominal' => 'Potongan Nominal',
            'merchandise' => 'Hadiah Fisik / Merch',
            default => ucfirst((string) $this->type),
        };
    }

    public function getBenefitSummaryAttribute(): string
    {
        return match ($this->type) {
            'free_product' => 'Gratis 1x ' . ($this->product?->name ?? $this->name),
            'discount_percent' => 'Diskon ' . rtrim(rtrim(number_format((float) $this->value, 2, '.', ''), '0'), '.') . '%',
            'discount_nominal' => 'Potongan Rp ' . number_format((float) $this->value, 0, ',', '.'),
            'merchandise' => 'Klaim langsung di kasir',
            default => $this->name,
        };
    }
}
