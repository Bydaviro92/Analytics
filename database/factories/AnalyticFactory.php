<?php

namespace Database\Factories;

use App\Models\Analytic;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Analytic>
 */
class AnalyticFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->randomElement([
                'catalog_viewed',
                'product_viewed',
                'cart_item_added',
                'checkout_started',
                'order_placed',
            ]),
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'visitor_id' => fake()->uuid(),
            'properties' => [],
        ];
    }
}
