<?php

namespace Database\Factories;

use App\Models\Produit;
use App\Models\Station;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vente>
 */
class VenteFactory extends Factory
{
    protected $model = Vente::class;

    public function definition(): array
    {
        $quantite = fake()->randomFloat(2, 1, 500);
        $prixUnitaire = fake()->randomFloat(2, 1.00, 3.00);

        return [
            'station_id' => Station::factory(),
            'pompe_id' => null,
            'citerne_id' => null,
            'produit_id' => Produit::factory(),
            'user_id' => User::factory(),
            'client_id' => null,
            'type_vente' => 'pompe',
            'quantite' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'prix_total' => fn (array $attributes) => round($attributes['quantite'] * $attributes['prix_unitaire'], 2),
            'date_vente' => today(),
        ];
    }
}
