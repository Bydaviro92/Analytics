<?php

namespace Database\Factories;

use App\Models\ExceptionLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ExceptionLog>
 */
class ExceptionLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'exception_class' => RuntimeException::class,
            'message' => fake()->sentence(),
            'file' => fake()->filePath(),
            'line' => fake()->numberBetween(1, 1000),
            'route' => 'catalog.index',
            'method' => 'GET',
            'path' => '/',
        ];
    }
}
