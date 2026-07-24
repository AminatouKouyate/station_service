<?php

namespace App\Services;

use App\Models\Approvisionnement;
use App\Models\StationProduit;
use App\Models\Citerne;
use App\Models\Produit;

/**
 * Service de gestion des Stocks.
 * Centralise l'accès et les opérations sur les stocks.
 */
class StockService
{
    /**
     * Obtenir le stock d'un produit pour une station.
     */
    public function getStockStation(int $stationId, int $produitId): float
    {
        $stationProduit = StationProduit::where([
            'station_id' => $stationId,
            'produit_id' => $produitId,
        ])->first();

        return $stationProduit?->stock ?? 0;
    }

    /**
     * Obtenir le stock global d'un produit.
     */
    public function getStockGlobal(int $produitId): float
    {
        return Produit::find($produitId)?->stock ?? 0;
    }

    /**
     * Obtenir les stocks des citernes par produit.
     */
    public function getCiternesParProduit(int $produitId)
    {
        return Citerne::where('produit_id', $produitId)
            ->get()
            ->map(fn($c) => [
                'id' => $c->id,
                'nom' => $c->nom,
                'station' => null,
                'stock_actuel' => $c->stock_actuel,
                'capacite_max' => $c->capacite_max,
                'pourcentage' => ($c->stock_actuel / $c->capacite_max) * 100,
            ]);
    }

    /**
     * Vérifier si le stock est suffisant.
     */
    public function isSufficientStock(int $stationId, int $produitId, float $quantite): bool
    {
        $stock = $this->getStockStation($stationId, $produitId);
        return $stock >= $quantite;
    }

    /**
     * Obtenir un rapport des stocks bas.
     * @param float $seuilPourcentage Seuil en pourcentage (ex: 20)
     */
    public function getLowStocks($seuilPourcentage = 20)
    {
        return StationProduit::with('station', 'produit')
            ->where('stock', '<=', $seuilPourcentage)
            ->get();
    }

    /**
     * Obtenir les citernes proches de leur capacité max.
     */
    public function getNearCapacityCiternes($seuilPourcentage = 90)
    {
        return Citerne::with('produit')
            ->whereRaw('stock_actuel >= (capacite_max * ?)', [$seuilPourcentage / 100])
            ->get();
    }

    /**
     * Obtenir un résumé des stocks par station.
     */
    public function getSummaryByStation(int $stationId)
    {
        $stocks = StationProduit::where('station_id', $stationId)
            ->with('produit')
            ->get();

        $stocks->each(function ($stock) use ($stationId) {
            $stock->prix_approvisionnement = Approvisionnement::dernierPrixStation(
                $stationId,
                $stock->produit_id
            ) ?? 0;
        });

        $totalValue = $stocks->sum(fn($sp) => $sp->stock * $sp->prix_approvisionnement);

        return [
            'total_quantite' => $stocks->sum('stock'),
            'total_value' => $totalValue,
            'produits' => $stocks->map(fn($sp) => [
                'nom' => $sp->produit->nom,
                'quantite' => $sp->stock,
                'valeur' => $sp->stock * $sp->prix_approvisionnement,
            ]),
        ];
    }
}
