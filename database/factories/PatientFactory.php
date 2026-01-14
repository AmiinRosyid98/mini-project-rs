<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'date_of_birth' => fake()->dateTimeBetween('-80 years', '-5 years'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
        ];
    }
}
