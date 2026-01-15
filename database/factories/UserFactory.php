<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'ime_prezime' => fake()->word(),
            'broj_telefona' => fake()->word(),
            'email' => fake()->safeEmail(),
            'name' => fake()->name(),
            'password' => fake()->password(),
            'role' => fake()->randomElement(['admin', 'kupac', 'magacioner', 'vozac']),
        ];
    }
}
