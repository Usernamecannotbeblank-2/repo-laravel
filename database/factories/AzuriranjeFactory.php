<?php

namespace Database\Factories;

use App\Models\Parket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AzuriranjeFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'parket_id' => Parket::factory(),
            'vlasnik_id' => User::factory(),
            'polje' => fake()->word(),
            'stara_vrednost' => fake()->word(),
            'nova_vrednost' => fake()->word(),
            'vreme_azuriranja' => fake()->dateTime(),
        ];
    }
}
