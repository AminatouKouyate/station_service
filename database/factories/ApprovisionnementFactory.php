<?php

namespace Database\Factories;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Produit;
use App\Models\Station;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Approvisionnement>
 */
class ApprovisionnementFactory extends Factory
{
    protected $model = Approvisionnement::class;

    public function definition(): array
    {
        $quantite = fake()->randomFloat(2, 50, 1000);
        $prixUnitaire = fake()->randomFloat(2, 1.00, 5.00);

        return [
            'station_id' => Station::factory(),
            'fournisseur_id' => null,
            'citerne_id' => null,
            'produit_id' => Produit::factory(),
            'quantite' => $quantite,
            'prix_unitaire' => $prixUnitaire,
            'prix_total' => fn (array $attributes) => round($attributes['quantite'] * $attributes['prix_unitaire'], 2),
            'date_approvisionnement' => today(),
            'est_import' => false,
            'statut' => Approvisionnement::STATUT_EN_ATTENTE,
        ];
    }
}
