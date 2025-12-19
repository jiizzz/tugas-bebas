<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceRecord>
 */
class ServiceRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vehicle_id' => Vehicle::factory(),
            'service_date' => fake()->date(),
            'next_service_date' => fake()->dateTimeBetween('+3 months', '+6 months'),
            'service_type' => fake()->randomElement(['routine', 'emergency']),
            'description' => fake()->sentence(),
            'cost' => fake()->numberBetween(100000, 2000000),
        ];
    }
}
