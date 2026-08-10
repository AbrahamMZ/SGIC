<?php

namespace Database\Factories;

use App\Models\Parish;
use App\Models\StoreProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreProduct>
 */
class StoreProductFactory extends Factory
{
    protected $model = StoreProduct::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'parish_id' => Parish::factory(),
            'product_name' => fake()->words(2, true),
            'category' => fake()->randomElement(StoreProduct::CATEGORIES),
            'description' => fake()->optional()->sentence(),
            'unit_price' => fake()->randomFloat(2, 5, 50),
            'cost_price' => fake()->randomFloat(2, 1, 20),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'minimum_stock' => 10,
            'unit_of_measure' => 'piece',
            'barcode' => null,
            'is_active' => true,
        ];
    }
}
