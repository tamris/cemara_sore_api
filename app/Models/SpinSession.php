<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpinSession extends Model
{
    protected $fillable = [
        'customer_id',
        'generated_by',
        'code',
        'expires_at',
        'unlocked_at',
        'revoked_at',
        'spins_count',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'unlocked_at' => 'datetime',
        'revoked_at' => 'datetime',
        'spins_count' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null && $this->expires_at !== null && $this->expires_at->isFuture();
    }

    public function isUnlockedAndActive(): bool
    {
        return $this->isActive() && $this->unlocked_at !== null;
    }

    public function remainingSeconds(): int
    {
        if (!$this->isActive()) {
            return 0;
        }

        return max(0, (int) now()->diffInSeconds($this->expires_at, false));
    }
}
