<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreSale extends Model
{
    use HasFactory;

    public const PAYMENT_METHODS = ['cash', 'transfer', 'card', 'other'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'transaction_id',
        'student_id',
        'sale_date',
        'sale_time',
        'subtotal',
        'tax_amount',
        'total_amount',
        'payment_method',
        'payment_received',
        'change_returned',
        'cashier_id',
        'notes',
        'is_refunded',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'sale_date' => 'date',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'payment_received' => 'decimal:2',
        'change_returned' => 'decimal:2',
        'is_refunded' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @param  Builder<StoreSale>  $query
     * @return Builder<StoreSale>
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
     * @return BelongsTo<Transaction, $this>
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    /**
     * @return HasMany<StoreSaleItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(StoreSaleItem::class, 'sale_id');
    }
}
