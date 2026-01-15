<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Zaliha;
use Illuminate\Database\Eloquent\Factories\Factory;

class PorudzbinaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'zaliha_id' => Zaliha::factory(),
            'kupac_id' => User::factory(),
            'vozac_id' => User::factory(),
            'status' => fake()->randomElement(['kreirana', 'potvrdjena', 'u_transportu', 'isporucena', 'neuspesna', 'otkazana']),
            'adresa_isporuke' => fake()->word(),
            'porucena_kolicina' => fake()->randomFloat(2, 0, 99999999.99),
        ];
    }
}
