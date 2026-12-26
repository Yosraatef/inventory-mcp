<?php

namespace Database\Factories;

use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\User;
/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'created_by' => User::factory(),
            'type' => StockMovementType::Incoming,
            'quantity' => fake()->numberBetween(1, 100),
            'note' => null,
        ];
    }
}
