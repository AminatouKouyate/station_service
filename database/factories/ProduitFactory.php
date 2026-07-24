<?php

namespace Database\Factories;

use App\Models\Produit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produit>
 */
class ProduitFactory extends Factory
{
    protected $model = Produit::class;

    public function definition(): array
    {
        return [
            'nom' => fake()->randomElement(['Essence', 'Gasoil', 'Super', 'Diesel', 'Premium']) . ' ' . fake()->randomNumber(2, true),
            'type' => fake()->randomElement(['essence', 'diesel', 'super', 'gazole']),
            'prix_vente' => fake()->randomFloat(2, 1.50, 3.50),
            'stock' => fake()->randomFloat(2, 0, 1000),
            'unite' => 'litre',
            'is_active' => true,
        ];
    }
}
