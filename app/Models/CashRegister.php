<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashRegister extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'user_id',
        'register_date',
        'opening_balance',
        'closing_balance',
        'total_income',
        'total_expense',
        'expected_balance',
        'actual_balance',
        'balance_difference',
        'variance_reason',
        'transaction_count',
        'is_verified',
        'verified_by',
        'verified_at',
        'is_closed',
        'closed_at',
        'notes',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'register_date' => 'date',
        'opening_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'total_income' => 'decimal:2',
        'total_expense' => 'decimal:2',
        'expected_balance' => 'decimal:2',
        'actual_balance' => 'decimal:2',
        'balance_difference' => 'decimal:2',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'is_closed' => 'boolean',
        'closed_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function recalculateExpected(): void
    {
        $this->expected_balance = round(
            (float) $this->opening_balance + (float) $this->total_income - (float) $this->total_expense,
            2
        );
    }

    public function recalculateDifference(): void
    {
        if ($this->actual_balance === null) {
            $this->balance_difference = null;

            return;
        }

        $this->balance_difference = round(
            (float) $this->actual_balance - (float) $this->expected_balance,
            2
        );
    }

    /**
     * @param  Builder<CashRegister>  $query
     * @return Builder<CashRegister>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
