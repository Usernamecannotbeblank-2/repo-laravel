<?php

namespace Database\Factories;

use App\Models\Parket;
use Illuminate\Database\Eloquent\Factories\Factory;

class ZalihaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'parket_id' => Parket::factory(),
            'kolicina' => fake()->randomFloat(2, 0, 99999999.99),
        ];
    }
}
