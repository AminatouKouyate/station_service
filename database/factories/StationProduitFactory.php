<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StationProduit>
 */
class StationProduitFactory extends Factory
{
    protected $model = StationProduit::class;

    public function definition(): array
    {
        return [
            'station_id' => Station::factory(),
            'produit_id' => Produit::factory(),
            'stock' => fake()->randomFloat(2, 0, 2000),
        ];
    }
}
