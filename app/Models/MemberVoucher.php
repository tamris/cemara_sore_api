<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberVoucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'spin_prize_id',
        'code',
        'title',
        'type',
        'product_id',
        'value',
        'status',
        'expires_at',
        'used_at',
        'used_by_user_id',
        'used_in_transaction_id',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function prize(): BelongsTo
    {
        return $this->belongsTo(SpinPrize::class, 'spin_prize_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function usedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'used_by_user_id');
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class, 'used_in_transaction_id');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isRedeemable(): bool
    {
        return $this->status === 'active' && !$this->isExpired();
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'active' && $this->isExpired()) {
            return 'expired';
        }
        return $this->status;
    }

    public function getBenefitLabelAttribute(): string
    {
        return match ($this->type) {
            'free_product' => 'Gratis 1x ' . ($this->product?->name ?? $this->title),
            'discount_percent' => 'Diskon ' . rtrim(rtrim(number_format((float) $this->value, 2, '.', ''), '0'), '.') . '%',
            'discount_nominal' => 'Potongan Rp ' . number_format((float) $this->value, 0, ',', '.'),
            'merchandise' => 'Klaim hadiah di kasir',
            default => $this->title,
        };
    }
}
