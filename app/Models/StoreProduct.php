<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StoreProduct extends Model
{
    use HasFactory;

    public const CATEGORIES = ['snack', 'drink', 'lunch', 'material', 'book', 'other'];

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'parish_id',
        'product_name',
        'category',
        'description',
        'unit_price',
        'cost_price',
        'stock_quantity',
        'minimum_stock',
        'unit_of_measure',
        'barcode',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'minimum_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * @param  Builder<StoreProduct>  $query
     * @return Builder<StoreProduct>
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
     * @return HasMany<StoreSaleItem, $this>
     */
    public function saleItems(): HasMany
    {
        return $this->hasMany(StoreSaleItem::class, 'product_id');
    }
}
