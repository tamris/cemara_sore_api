<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'start_time',
        'end_time',
        'starting_cash',
        'cash_sales',
        'qris_sales',
        'transfer_sales',
        'total_cash_in',
        'total_cash_out',
        'total_sales',
        'total_transactions',
        'expected_cash',
        'actual_cash',
        'difference',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'starting_cash' => 'decimal:2',
        'cash_sales' => 'decimal:2',
        'qris_sales' => 'decimal:2',
        'transfer_sales' => 'decimal:2',
        'total_cash_in' => 'decimal:2',
        'total_cash_out' => 'decimal:2',
        'total_sales' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'actual_cash' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    protected $appends = [
        'non_cash_sales',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'shift_id');
    }

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class, 'shift_id');
    }

    /**
     * Accessor untuk total penjualan non-tunai (QRIS + Transfer).
     */
    public function getNonCashSalesAttribute(): float
    {
        return (float) ($this->qris_sales ?? 0) + (float) ($this->transfer_sales ?? 0);
    }

    /**
     * Recalculate sales totals and drawer cash flow based on transactions and cash movements.
     * Uses SQL aggregation to stay fast and memory-safe even on large shifts.
     */
    public function recalculateTotals()
    {
        $txAgg = $this->transactions()
            ->where('status', 'completed')
            ->selectRaw("
                COUNT(*) as total_transactions,
                COALESCE(SUM(total), 0) as total_sales,
                COALESCE(SUM(CASE WHEN LOWER(COALESCE(payment_method, '')) = 'cash' THEN total ELSE 0 END), 0) as cash_sales,
                COALESCE(SUM(CASE WHEN LOWER(COALESCE(payment_method, '')) = 'qris' THEN total ELSE 0 END), 0) as qris_sales,
                COALESCE(SUM(CASE WHEN LOWER(COALESCE(payment_method, '')) IN ('transfer', 'debit') THEN total ELSE 0 END), 0) as transfer_sales
            ")
            ->first();

        $this->total_transactions = (int) ($txAgg->total_transactions ?? 0);
        $this->cash_sales = (float) ($txAgg->cash_sales ?? 0);
        $this->qris_sales = (float) ($txAgg->qris_sales ?? 0);
        $this->transfer_sales = (float) ($txAgg->transfer_sales ?? 0);
        $this->total_sales = (float) ($txAgg->total_sales ?? 0);

        // Akumulasi kas masuk dan keluar dari laci kasir (drawer) pada shift ini
        $drawerAgg = $this->cashMovements()
            ->where('source', 'drawer')
            ->selectRaw("
                COALESCE(SUM(CASE WHEN type = 'in' THEN amount ELSE 0 END), 0) as total_cash_in,
                COALESCE(SUM(CASE WHEN type = 'out' THEN amount ELSE 0 END), 0) as total_cash_out
            ")
            ->first();

        $this->total_cash_in = (float) ($drawerAgg->total_cash_in ?? 0);
        $this->total_cash_out = (float) ($drawerAgg->total_cash_out ?? 0);

        // Saldo laci seharusnya = Modal Awal + Penjualan Tunai + Kas Masuk Laci - Kas Keluar Laci
        $this->expected_cash = (float) $this->starting_cash + (float) $this->cash_sales + (float) $this->total_cash_in - (float) $this->total_cash_out;

        if ($this->status === 'closed' && !is_null($this->actual_cash)) {
            $this->difference = (float) $this->actual_cash - (float) $this->expected_cash;
        }

        $this->save();
    }
}
