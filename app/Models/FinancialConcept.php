<?php

namespace App\Models;

use App\Models\Concerns\AuditsActions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinancialConcept extends Model
{
    use HasFactory;

    public const TYPES = ['income', 'expense'];

    public const CATEGORIES = [
        'inscription',
        'maintenance',
        'store',
        'materials',
        'utilities',
        'services',
        'other',
    ];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'name',
        'code',
        'type',
        'category',
        'default_amount',
        'requires_student',
        'requires_receipt',
        'sort_order',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'default_amount' => 'decimal:2',
        'requires_student' => 'boolean',
        'requires_receipt' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @param  Builder<FinancialConcept>  $query
     * @return Builder<FinancialConcept>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<FinancialConcept>  $query
     * @return Builder<FinancialConcept>
     */
    public function scopeForParish(Builder $query, ?int $parishId): Builder
    {
        return $query->where(function (Builder $builder) use ($parishId): void {
            $builder->whereNull('parish_id');
            if ($parishId !== null) {
                $builder->orWhere('parish_id', $parishId);
            }
        });
    }

    /**
     * @return BelongsTo<Parish, $this>
     */
    public function parish(): BelongsTo
    {
        return $this->belongsTo(Parish::class);
    }

    /**
     * @return HasMany<Transaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'concept_id');
    }
}
