<?php

namespace Database\Factories;

use App\Models\Citerne;
use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Citerne>
 */
class CiterneFactory extends Factory
{
    protected $model = Citerne::class;

    public function definition(): array
    {
        return [
            'produit_id' => Produit::factory(),
            'nom' => fake()->bothify('Citerne ##'),
            'capacite_max' => fake()->randomFloat(2, 1000, 5000),
            'stock_actuel' => 0,
            'plaque_avant' => fake()->bothify('??-#####'),
            'plaque_arriere' => fake()->bothify('??-#####'),
        ];
    }
}
