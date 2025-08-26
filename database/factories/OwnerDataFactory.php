<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class OwnerDataFactory extends Factory
{
    protected $model = \App\Models\OwnerData::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'facebook' => $this->faker->url(),
            'instagram' => $this->faker->url(),
            'linkedin' => $this->faker->url(),
            'note' => $this->faker->sentence(),
            'image' => null,
            'user_id' => null, // عادة تحطها يدويًا في Seeder عند الإنشاء
        ];
    }
}
