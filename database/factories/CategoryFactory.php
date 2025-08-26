<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'user_id' => 1, // Assuming the user with ID 1 is the owner or admin
            'name' => $this->faker->word(),
            'description' => $this->faker->sentence(),
            'image' => NULL
        ];
    }
}
