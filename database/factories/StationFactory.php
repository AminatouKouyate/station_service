<?php

namespace Database\Factories;

use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Station>
 */
class StationFactory extends Factory
{
    protected $model = Station::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->company() . ' Station',
            'adresse' => fake()->address(),
            'telephone' => fake()->phoneNumber(),
            'is_active' => true,
        ];
    }
}
