<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Creates fake property listings for automated tests.
 *
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'property_image' => 'properties/sample.jpg',
            'description' => fake()->paragraph(),
            'location' => fake()->city(),
            'price' => fake()->numberBetween(1000000, 50000000),
            'contact_number' => '0771234567',
            'listing_date' => now()->toDateString(),
        ];
    }
}
