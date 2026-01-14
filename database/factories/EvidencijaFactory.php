<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Zaliha;
use Illuminate\Database\Eloquent\Factories\Factory;

class EvidencijaFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'radnik_id' => User::factory(),
            'zaliha_id' => Zaliha::factory(),
            'vreme_azuriranja' => fake()->dateTime(),
        ];
    }
}
