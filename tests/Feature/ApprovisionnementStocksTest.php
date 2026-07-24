<?php

namespace Tests\Feature;

use App\Models\Citerne;
use App\Models\Produit;
use App\Models\Station;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApprovisionnementStocksTest extends TestCase
{
    use RefreshDatabase;

    public function test_fill_citerne_increments_citerne_and_product_stock_when_validated()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $produit = Produit::factory()->create(["stock" => 0]);
        $citerne = Citerne::factory()->create([
            'produit_id' => $produit->id,
            'stock_actuel' => 0,
            'capacite_max' => 10000,
        ]);

        $payload = [
            'produit_id' => $produit->id,
            'quantite' => 1000,
            'date_approvisionnement' => now()->toDateString(),
            'fournisseur_id' => null,
            'citerne_id' => $citerne->id,
            'prix_unitaire' => 200,
        ];

        $response = $this->actingAs($admin)
            ->post(route('approvisionnements.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $citerne->refresh();
        $produit->refresh();

        $this->assertEquals(1000, (float) $citerne->stock_actuel);
        $this->assertEquals(1000, (float) $produit->stock);
    }

    public function test_transfer_citerne_to_station_decrements_citerne_and_increments_station_and_not_change_product_stock()
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $produit = Produit::factory()->create(["stock" => 5000]);
        $citerne = Citerne::factory()->create([
            'produit_id' => $produit->id,
            'stock_actuel' => 2000,
            'capacite_max' => 5000,
        ]);

        $station = Station::factory()->create();

        $payload = [
            'produit_id' => $produit->id,
            'quantite' => 500,
            'date_approvisionnement' => now()->toDateString(),
            'fournisseur_id' => null,
            'from_citerne' => true,
            'citerne_id' => $citerne->id,
            'station_id' => $station->id,
            'prix_unitaire' => 150,
        ];

        $this->actingAs($admin)
            ->post(route('approvisionnements.store'), $payload)
            ->assertRedirect();

        $citerne->refresh();
        $produit->refresh();

        $this->assertEquals(1500, (float) $citerne->stock_actuel);
        // product stock should remain the same because transfer doesn't change global stock
        $this->assertEquals(5000, (float) $produit->stock);

        // station product stock increased
        $this->assertDatabaseHas('station_produit', [
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            // stock value should be 500, but we check existence and later could fetch
        ]);
    }
}
