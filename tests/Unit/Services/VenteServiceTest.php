<?php

namespace Tests\Unit\Services;

use App\Models\Approvisionnement;
use App\Models\Produit;
use App\Models\StationProduit;
use App\Models\User;
use App\Models\Vente;
use App\Models\Station;
use App\Services\VenteService;
use Tests\TestCase;

class VenteServiceTest extends TestCase
{
    protected VenteService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(VenteService::class);
    }

    /** @test */
    public function can_create_vente()
    {
        $user = User::factory()->create(['role' => 'pompiste']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        // Créer stock initial
        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 1000,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 1.10,
            'statut' => Approvisionnement::STATUT_VALIDE,
        ]);

        $data = [
            'station_id' => $station->id,
            'pompe_id' => null,
            'produit_id' => $produit->id,
            'quantite' => 50,
            'prix_unitaire' => 1.50,
            'date_vente' => today(),
        ];

        $vente = $this->service->create($data, $user);

        $this->assertDatabaseHas('ventes', [
            'id' => $vente->id,
            'quantite' => 50,
            'user_id' => $user->id,
        ]);
    }

    /** @test */
    public function create_vente_reduces_stocks()
    {
        $user = User::factory()->create(['role' => 'pompiste']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create(['stock' => 1000]);

        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 1000,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 1.10,
            'statut' => Approvisionnement::STATUT_VALIDE,
        ]);

        $data = [
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'quantite' => 100,
            'prix_unitaire' => 1.50,
        ];

        $this->service->create($data, $user);

        $produit->refresh();
        $stationProduit = StationProduit::where([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
        ])->first();

        $this->assertEquals(900, $produit->stock);
        $this->assertEquals(900, $stationProduit->stock);
    }

    /** @test */
    public function benefice_uses_station_approvisionnement_price()
    {
        $user = User::factory()->create(['role' => 'pompiste']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create(['stock' => 1000]);

        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 1000,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 700,
            'prix_total' => 700000,
            'statut' => Approvisionnement::STATUT_VALIDE,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => Station::factory()->create()->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 100,
            'statut' => Approvisionnement::STATUT_VALIDE,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 800,
            'statut' => Approvisionnement::STATUT_EN_ATTENTE,
        ]);

        $vente = $this->service->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'quantite' => 10,
            'prix_unitaire' => 850,
        ], $user);

        $this->assertEquals(8500, (float) $vente->prix_total);
        $this->assertEquals(7000, (float) $vente->cout_achat);
        $this->assertEquals(1500, (float) $vente->benefice);
    }

    /** @test */
    public function reject_vente_with_zero_quantity()
    {
        $user = User::factory()->create(['role' => 'pompiste']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        $data = [
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'quantite' => 0,
            'prix_unitaire' => 1.50,
        ];

        $this->expectException(\Exception::class);
        $this->service->create($data, $user);
    }

    /** @test */
    public function get_vente_stats()
    {
        Vente::factory()->count(10)->create([
            'quantite' => 50,
            'prix_unitaire' => 2.0,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(10, $stats['total_ventes']);
        $this->assertEquals(500, $stats['total_quantite']);
        $this->assertEquals(1000, $stats['total_revenue']); // 10 * 50 * 2
    }

    /** @test */
    public function get_ventes_by_station()
    {
        $station1 = Station::factory()->create();
        $station2 = Station::factory()->create();

        Vente::factory()->count(5)->create(['station_id' => $station1->id]);
        Vente::factory()->count(3)->create(['station_id' => $station2->id]);

        $ventes = $this->service->getByStation($station1->id);

        $this->assertCount(5, $ventes);
    }

    /** @test */
    public function get_ventes_by_produit()
    {
        $produit1 = Produit::factory()->create();
        $produit2 = Produit::factory()->create();

        Vente::factory()->count(7)->create(['produit_id' => $produit1->id]);
        Vente::factory()->count(3)->create(['produit_id' => $produit2->id]);

        $ventes = $this->service->getByProduit($produit1->id);

        $this->assertCount(7, $ventes);
    }
}
