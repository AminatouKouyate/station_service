<?php

namespace Tests\Unit\Services;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use App\Services\StockService;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    protected StockService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(StockService::class);
    }

    /** @test */
    public function can_get_station_stock()
    {
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 500,
        ]);

        $stock = $this->service->getStockStation($station->id, $produit->id);

        $this->assertEquals(500, $stock);
    }

    /** @test */
    public function can_get_global_stock()
    {
        $produit = Produit::factory()->create(['stock' => 1500]);

        $stock = $this->service->getStockGlobal($produit->id);

        $this->assertEquals(1500, $stock);
    }

    /** @test */
    public function can_get_citernes_by_produit()
    {
        $produit = Produit::factory()->create();
        Citerne::factory()->count(3)->create(['produit_id' => $produit->id]);

        $citernes = $this->service->getCiternesParProduit($produit->id);

        $this->assertCount(3, $citernes);
    }

    /** @test */
    public function check_sufficient_stock()
    {
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 100,
        ]);

        $sufficient = $this->service->isSufficientStock($station->id, $produit->id, 50);
        $insufficient = $this->service->isSufficientStock($station->id, $produit->id, 150);

        $this->assertTrue($sufficient);
        $this->assertFalse($insufficient);
    }

    /** @test */
    public function get_low_stocks()
    {
        $station = Station::factory()->create();

        $produit1 = Produit::factory()->create();
        $produit2 = Produit::factory()->create();

        // Stock bas
        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit1->id,
            'stock' => 10, // < 20% de seuil hypothétique
        ]);

        // Stock normal
        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit2->id,
            'stock' => 500,
        ]);

        $lowStocks = $this->service->getLowStocks(20);
        $this->assertCount(1, $lowStocks);
    }

    /** @test */
    public function get_stock_summary_by_station()
    {
        $station = Station::factory()->create();
        $produit = Produit::factory()->create();

        StationProduit::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'stock' => 100,
        ]);
        Approvisionnement::factory()->create([
            'station_id' => $station->id,
            'produit_id' => $produit->id,
            'prix_unitaire' => 10.00,
            'statut' => Approvisionnement::STATUT_VALIDE,
        ]);

        $summary = $this->service->getSummaryByStation($station->id);

        $this->assertEquals(100, $summary['total_quantite']);
        $this->assertEquals(1000, $summary['total_value']); // 100 * 10
    }
}
