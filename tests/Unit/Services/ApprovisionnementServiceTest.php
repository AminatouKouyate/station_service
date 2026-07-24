<?php

namespace Tests\Unit\Services;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Produit;
use App\Models\Station;
use App\Models\User;
use App\Services\ApprovisionnementService;
use Tests\TestCase;

class ApprovisionnementServiceTest extends TestCase
{
    protected ApprovisionnementService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ApprovisionnementService::class);
    }

    /** @test */
    public function can_create_approvisionnement()
    {
        $user = User::factory()->create(['role' => 'gerant']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        $data = [
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'quantite' => 100,
            'prix_unitaire' => 10.50,
            'date_approvisionnement' => today(),
        ];

        $appro = $this->service->create($data, $user);

        $this->assertDatabaseHas('approvisionnements', [
            'id' => $appro->id,
            'quantite' => 100,
            'statut' => 'en_attente',
        ]);
    }

    /** @test */
    public function admin_creates_appro_immediately_validated()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();
        $citerne = Citerne::factory()->create(['produit_id' => $produit->id]);

        $data = [
            'station_id' => $station->id,
            'citerne_id' => $citerne->id,
            'produit_id' => $produit->id,
            'quantite' => 500,
            'prix_unitaire' => 15.00,
        ];

        $appro = $this->service->create($data, $admin);

        $this->assertEquals(Approvisionnement::STATUT_VALIDE, $appro->statut);
        // Stock doit être augmenté
        $citerne->refresh();
        $this->assertEquals(500, $citerne->stock_actuel);
    }

    /** @test */
    public function validate_approvisionnement_updates_stocks()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $station = Station::factory()->create();
        $produit = Produit::factory()->create(['stock' => 0]);
        $citerne = Citerne::factory()->create(['produit_id' => $produit->id, 'stock_actuel' => 0]);

        $appro = Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'citerne_id' => $citerne->id,
            'produit_id' => $produit->id,
            'quantite' => 200,
            'statut' => 'en_attente',
        ]);

        $this->service->validate($appro, $user);

        $this->assertEquals(Approvisionnement::STATUT_VALIDE, $appro->fresh()->statut);
        $this->assertEquals(200, $citerne->fresh()->stock_actuel);
        $this->assertEquals(200, $produit->fresh()->stock);
    }

    /** @test */
    public function reject_approvisionnement()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $appro = Approvisionnement::factory()->create(['statut' => 'en_attente']);

        $this->service->reject($appro, 'Quantité insuffisante', $user);

        $this->assertEquals(Approvisionnement::STATUT_REJETE, $appro->fresh()->statut);
    }

    /** @test */
    public function get_pending_approvisionnements()
    {
        Approvisionnement::factory()->count(3)->create(['statut' => 'en_attente']);
        Approvisionnement::factory()->count(2)->create(['statut' => 'valide']);

        $pending = $this->service->getPendingApprovisionnements();

        $this->assertCount(3, $pending);
    }

    /** @test */
    public function get_stats()
    {
        Approvisionnement::factory()->count(5)->create(['statut' => 'en_attente']);
        Approvisionnement::factory()->count(10)->create(['statut' => 'valide']);
        Approvisionnement::factory()->count(2)->create(['statut' => 'rejete']);

        $stats = $this->service->getStats();

        $this->assertEquals(5, $stats['pending_count']);
        $this->assertEquals(10, $stats['validated_count']);
        $this->assertEquals(2, $stats['rejected_count']);
    }
}
