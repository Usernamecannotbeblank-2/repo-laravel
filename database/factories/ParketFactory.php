<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ParketFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'vrsta_drveta' => fake()->word(),
            'klasa_parketa' => fake()->randomElement(['A', 'B', 'C']),
            'boja' => fake()->word(),
            'vrsta' => fake()->word(),
            'cena_po_m2' => fake()->randomFloat(2, 10, 9999),
        ];
    }
}
