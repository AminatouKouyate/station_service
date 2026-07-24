<?php

namespace Database\Seeders;

use App\Models\Approvisionnement;
use App\Models\Citerne;
use App\Models\Client;
use App\Models\Depense;
use App\Models\Document;
use App\Models\DocumentLigne;
use App\Models\Fournisseur;
use App\Models\Pompe;
use App\Models\Produit;
use App\Models\Station;
use App\Models\StationProduit;
use App\Models\User;
use App\Models\Vente;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================
        // 1. STATIONS (toutes à Kati)
        // =====================================================
        $station1 = Station::create([
            'nom' => 'Station Kati Centre',
            'adresse' => 'Route nationale 1, Kati Centre',
            'telephone' => '+223 20 22 33 44',
            'is_active' => true,
        ]);

        $station2 = Station::create([
            'nom' => 'Station Kati Djicoroni',
            'adresse' => 'Carrefour Djicoroni, Kati',
            'telephone' => '+223 20 55 66 77',
            'is_active' => true,
        ]);

        $station3 = Station::create([
            'nom' => 'Station Kati Sananfara',
            'adresse' => 'Quartier Sananfara, Kati',
            'telephone' => '+223 20 88 99 00',
            'is_active' => true,
        ]);

        // =====================================================
        // 2. PRODUITS (Essence et Gasoil uniquement)
        // =====================================================
        $essence = Produit::create([
            'nom' => 'Essence Super',
            'type' => 'essence',
            'prix_vente' => 890.00,
            'stock' => 15000.00,
            'unite' => 'litre',
        ]);

        $gasoil = Produit::create([
            'nom' => 'Gasoil',
            'type' => 'diesel',
            'prix_vente' => 830.00,
            'stock' => 20000.00,
            'unite' => 'litre',
        ]);

        // =====================================================
        // 3. STOCK PAR STATION
        // =====================================================
        foreach ([$station1, $station2, $station3] as $station) {
            StationProduit::create(['station_id' => $station->id, 'produit_id' => $essence->id, 'stock' => rand(3000, 6000)]);
            StationProduit::create(['station_id' => $station->id, 'produit_id' => $gasoil->id, 'stock' => rand(4000, 8000)]);
        }

        // =====================================================
        // 4. CITERNES (mobiles, indépendantes des stations)
        // =====================================================
        $citerneE1 = Citerne::create([
            'nom' => 'Citerne Essence Nord',
            'produit_id' => $essence->id,
            'capacite_max' => 10000.00,
            'stock_actuel' => 7500.00,
            'plaque_avant' => 'KTI-1001-AB',
            'plaque_arriere' => 'KTI-1001-CD',
        ]);
        $citerneG1 = Citerne::create([
            'nom' => 'Citerne Gasoil Nord',
            'produit_id' => $gasoil->id,
            'capacite_max' => 15000.00,
            'stock_actuel' => 11200.00,
            'plaque_avant' => 'KTI-1002-AB',
        ]);

        $citerneE2 = Citerne::create([
            'nom' => 'Citerne Essence Centre',
            'produit_id' => $essence->id,
            'capacite_max' => 8000.00,
            'stock_actuel' => 5300.00,
        ]);
        $citerneG2 = Citerne::create([
            'nom' => 'Citerne Gasoil Centre',
            'produit_id' => $gasoil->id,
            'capacite_max' => 12000.00,
            'stock_actuel' => 9800.00,
            'plaque_avant' => 'KTI-2002-EF',
        ]);

        $citerneE3 = Citerne::create([
            'nom' => 'Citerne Essence Sud',
            'produit_id' => $essence->id,
            'capacite_max' => 8000.00,
            'stock_actuel' => 4200.00,
        ]);
        $citerneG3 = Citerne::create([
            'nom' => 'Citerne Gasoil Sud',
            'produit_id' => $gasoil->id,
            'capacite_max' => 10000.00,
            'stock_actuel' => 6000.00,
        ]);

        // =====================================================
        // 5. POMPES
        // =====================================================
        // Station 1 : 4 pompes
        $p1e1 = Pompe::create(['nom' => 'P1 - Essence', 'station_id' => $station1->id, 'citerne_id' => $citerneE1->id]);
        $p1e2 = Pompe::create(['nom' => 'P2 - Essence', 'station_id' => $station1->id, 'citerne_id' => $citerneE1->id]);
        $p1g1 = Pompe::create(['nom' => 'P3 - Gasoil', 'station_id' => $station1->id, 'citerne_id' => $citerneG1->id]);
        $p1g2 = Pompe::create(['nom' => 'P4 - Gasoil', 'station_id' => $station1->id, 'citerne_id' => $citerneG1->id]);

        // Station 2 : 3 pompes
        $p2e1 = Pompe::create(['nom' => 'P1 - Essence', 'station_id' => $station2->id, 'citerne_id' => $citerneE2->id]);
        $p2g1 = Pompe::create(['nom' => 'P2 - Gasoil', 'station_id' => $station2->id, 'citerne_id' => $citerneG2->id]);
        $p2g2 = Pompe::create(['nom' => 'P3 - Gasoil', 'station_id' => $station2->id, 'citerne_id' => $citerneG2->id]);

        // Station 3 : 2 pompes
        $p3e1 = Pompe::create(['nom' => 'P1 - Essence', 'station_id' => $station3->id, 'citerne_id' => $citerneE3->id]);
        $p3g1 = Pompe::create(['nom' => 'P2 - Gasoil', 'station_id' => $station3->id, 'citerne_id' => $citerneG3->id]);

        // =====================================================
        // 6. UTILISATEURS (rattachés aux stations)
        // =====================================================
        User::where('email', 'gerant@station.com')->update(['station_id' => $station1->id]);
        User::where('email', 'pompiste@station.com')->update(['station_id' => $station1->id]);
        User::where('email', 'comptable@station.com')->update(['station_id' => $station1->id]);

        $pompiste1 = User::where('email', 'pompiste@station.com')->first();

        $pompiste2 = User::create([
            'name' => 'Moussa Traoré',
            'email' => 'moussa@station.com',
            'password' => bcrypt('password'),
            'role' => 'pompiste',
            'is_active' => true,
            'station_id' => $station1->id,
        ]);

        $pompiste3 = User::create([
            'name' => 'Fatoumata Diallo',
            'email' => 'fatoumata@station.com',
            'password' => bcrypt('password'),
            'role' => 'pompiste',
            'is_active' => true,
            'station_id' => $station2->id,
        ]);

        $gerant2 = User::create([
            'name' => 'Ibrahim Coulibaly',
            'email' => 'ibrahim@station.com',
            'password' => bcrypt('password'),
            'role' => 'gerant',
            'is_active' => true,
            'station_id' => $station2->id,
        ]);

        $pompiste4 = User::create([
            'name' => 'Aminata Keïta',
            'email' => 'aminata@station.com',
            'password' => bcrypt('password'),
            'role' => 'pompiste',
            'is_active' => true,
            'station_id' => $station3->id,
        ]);

        $gerant3 = User::create([
            'name' => 'Seydou Diarra',
            'email' => 'seydou@station.com',
            'password' => bcrypt('password'),
            'role' => 'gerant',
            'is_active' => true,
            'station_id' => $station3->id,
        ]);

        // =====================================================
        // 7. FOURNISSEURS
        // =====================================================
        $fournisseur1 = Fournisseur::create([
            'nom' => 'Total Energies Mali',
            'contact' => 'Directeur commercial',
            'telephone' => '+223 20 70 10 10',
        ]);

        $fournisseur2 = Fournisseur::create([
            'nom' => 'Sahel Petroleum',
            'contact' => 'Service livraison',
            'telephone' => '+223 20 80 20 20',
        ]);

        $fournisseur3 = Fournisseur::create([
            'nom' => 'Oryx Energies',
            'contact' => 'Responsable approvisionnement',
            'telephone' => '+223 20 90 30 30',
        ]);

        // =====================================================
        // 8. CLIENTS
        // =====================================================
        $client1 = Client::create([
            'nom' => 'Société Malienne de Transport',
            'telephone' => '+223 76 12 34 56',
            'adresse' => 'Zone industrielle, Kati',
            'email' => 'contact@smt.ml',
            'type' => 'grossiste',
        ]);

        $client2 = Client::create([
            'nom' => 'BTP Construction SA',
            'telephone' => '+223 66 98 76 54',
            'adresse' => 'Kati Centre',
            'email' => 'achat@btpsa.ml',
            'type' => 'grossiste',
        ]);

        $client3 = Client::create([
            'nom' => 'Mamadou Sidibé',
            'telephone' => '+223 78 11 22 33',
            'type' => 'detaillant',
        ]);

        $client4 = Client::create([
            'nom' => 'Coopérative Agricole de Kati',
            'telephone' => '+223 21 32 44 55',
            'adresse' => 'Route de Kolokani, Kati',
            'type' => 'grossiste',
        ]);

        $client5 = Client::create([
            'nom' => 'Awa Konaté',
            'telephone' => '+223 69 55 66 77',
            'type' => 'detaillant',
        ]);

        // =====================================================
        // 9. APPROVISIONNEMENTS (30 derniers jours)
        // =====================================================
        $approvisionnements = [
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur1->id, 'citerne_id' => $citerneE1->id, 'produit_id' => $essence->id,
             'quantite' => 5000, 'prix_unitaire' => 750, 'prix_total' => 3750000, 'date_approvisionnement' => now()->subDays(28), 'statut' => 'valide'],
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur2->id, 'citerne_id' => $citerneG1->id, 'produit_id' => $gasoil->id,
             'quantite' => 8000, 'prix_unitaire' => 700, 'prix_total' => 5600000, 'date_approvisionnement' => now()->subDays(25), 'statut' => 'valide'],
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur1->id, 'citerne_id' => $citerneE1->id, 'produit_id' => $essence->id,
             'quantite' => 3000, 'prix_unitaire' => 755, 'prix_total' => 2265000, 'date_approvisionnement' => now()->subDays(14), 'statut' => 'valide'],
            ['station_id' => $station2->id, 'fournisseur_id' => $fournisseur3->id, 'citerne_id' => $citerneE2->id, 'produit_id' => $essence->id,
             'quantite' => 4000, 'prix_unitaire' => 750, 'prix_total' => 3000000, 'date_approvisionnement' => now()->subDays(20), 'statut' => 'valide'],
            ['station_id' => $station2->id, 'fournisseur_id' => $fournisseur2->id, 'citerne_id' => $citerneG2->id, 'produit_id' => $gasoil->id,
             'quantite' => 6000, 'prix_unitaire' => 700, 'prix_total' => 4200000, 'date_approvisionnement' => now()->subDays(15), 'statut' => 'valide'],
            ['station_id' => $station3->id, 'fournisseur_id' => $fournisseur1->id, 'citerne_id' => $citerneG3->id, 'produit_id' => $gasoil->id,
             'quantite' => 5000, 'prix_unitaire' => 705, 'prix_total' => 3525000, 'date_approvisionnement' => now()->subDays(10), 'statut' => 'valide'],
            ['station_id' => $station3->id, 'fournisseur_id' => $fournisseur3->id, 'citerne_id' => $citerneE3->id, 'produit_id' => $essence->id,
             'quantite' => 3500, 'prix_unitaire' => 752, 'prix_total' => 2632000, 'date_approvisionnement' => now()->subDays(8), 'statut' => 'valide'],
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur3->id, 'citerne_id' => $citerneG1->id, 'produit_id' => $gasoil->id,
             'quantite' => 4000, 'prix_unitaire' => 710, 'prix_total' => 2840000, 'date_approvisionnement' => now()->subDays(5), 'statut' => 'valide'],
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur1->id, 'citerne_id' => $citerneE1->id, 'produit_id' => $essence->id,
             'quantite' => 6000, 'prix_unitaire' => 760, 'prix_total' => 4560000, 'date_approvisionnement' => now()->subDays(2), 'statut' => 'en_attente'],
            ['station_id' => $station2->id, 'fournisseur_id' => $fournisseur2->id, 'citerne_id' => $citerneG2->id, 'produit_id' => $gasoil->id,
             'quantite' => 3000, 'prix_unitaire' => 705, 'prix_total' => 2115000, 'date_approvisionnement' => now()->subDay(), 'statut' => 'en_attente'],
            // Import
            ['station_id' => $station1->id, 'fournisseur_id' => $fournisseur1->id, 'citerne_id' => $citerneE1->id, 'produit_id' => $essence->id,
             'quantite' => 10000, 'prix_unitaire' => 720, 'prix_total' => 7200000, 'date_approvisionnement' => now()->subDays(18), 'statut' => 'valide', 'est_import' => true],
        ];

        foreach ($approvisionnements as $data) {
            Approvisionnement::create($data);
        }

        // =====================================================
        // 10. VENTES (30 derniers jours)
        // =====================================================
        $venteData = [];

        $makeVente = function ($data) {
            $vente = array_merge([
                'station_id' => null, 'pompe_id' => null, 'citerne_id' => null,
                'produit_id' => null, 'user_id' => null, 'client_id' => null,
                'type_vente' => 'pompe', 'quantite' => 0, 'prix_unitaire' => 0,
                'cout_achat' => null, 'benefice' => null, 'prix_total' => 0,
                'date_vente' => now(), 'index_depart' => null,
                'index_arrivee' => null, 'created_at' => now(), 'updated_at' => now(),
            ], $data);

            $prixApprovisionnement = $vente['station_id'] && $vente['produit_id']
                ? Approvisionnement::dernierPrixStation(
                    $vente['station_id'],
                    $vente['produit_id'],
                    $vente['date_vente']
                )
                : null;

            if ($prixApprovisionnement !== null) {
                $vente['cout_achat'] = $vente['quantite'] * $prixApprovisionnement;
                $vente['benefice'] = $vente['prix_total'] - $vente['cout_achat'];
            }

            return $vente;
        };

        // Station Kati Centre (4 pompes, 2 pompistes)
        for ($day = 30; $day >= 1; $day--) {
            $nbVentes = rand(3, 6);
            for ($v = 0; $v < $nbVentes; $v++) {
                $isEssence = rand(0, 1);
                $quantite = rand(10, 80);
                $produit = $isEssence ? $essence : $gasoil;
                $pompe = $isEssence ? (rand(0, 1) ? $p1e1 : $p1e2) : (rand(0, 1) ? $p1g1 : $p1g2);
                $indexDepart = rand(10000, 90000);

                $venteData[] = $makeVente([
                    'station_id' => $station1->id,
                    'pompe_id' => $pompe->id,
                    'produit_id' => $produit->id,
                    'user_id' => rand(0, 1) ? $pompiste1->id : $pompiste2->id,
                    'client_id' => rand(0, 4) === 0 ? $client3->id : null,
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit->prix_vente,
                    'prix_total' => $quantite * $produit->prix_vente,
                    'date_vente' => now()->subDays($day),
                    'index_depart' => $indexDepart,
                    'index_arrivee' => $indexDepart + $quantite,
                    'created_at' => now()->subDays($day),
                    'updated_at' => now()->subDays($day),
                ]);
            }
        }

        // Station Kati Djicoroni (3 pompes, 1 pompiste)
        for ($day = 30; $day >= 1; $day--) {
            $nbVentes = rand(2, 5);
            for ($v = 0; $v < $nbVentes; $v++) {
                $isEssence = rand(0, 1);
                $quantite = rand(15, 60);
                $produit = $isEssence ? $essence : $gasoil;
                $pompe = $isEssence ? $p2e1 : (rand(0, 1) ? $p2g1 : $p2g2);
                $indexDepart = rand(10000, 90000);

                $venteData[] = $makeVente([
                    'station_id' => $station2->id,
                    'pompe_id' => $pompe->id,
                    'produit_id' => $produit->id,
                    'user_id' => $pompiste3->id,
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit->prix_vente,
                    'prix_total' => $quantite * $produit->prix_vente,
                    'date_vente' => now()->subDays($day),
                    'index_depart' => $indexDepart,
                    'index_arrivee' => $indexDepart + $quantite,
                    'created_at' => now()->subDays($day),
                    'updated_at' => now()->subDays($day),
                ]);
            }
        }

        // Station Kati Sananfara (2 pompes, 1 pompiste)
        for ($day = 30; $day >= 1; $day--) {
            $nbVentes = rand(2, 4);
            for ($v = 0; $v < $nbVentes; $v++) {
                $isEssence = rand(0, 1);
                $quantite = rand(15, 65);
                $produit = $isEssence ? $essence : $gasoil;
                $pompe = $isEssence ? $p3e1 : $p3g1;
                $indexDepart = rand(10000, 90000);

                $venteData[] = $makeVente([
                    'station_id' => $station3->id,
                    'pompe_id' => $pompe->id,
                    'produit_id' => $produit->id,
                    'user_id' => $pompiste4->id,
                    'client_id' => rand(0, 5) === 0 ? $client5->id : null,
                    'quantite' => $quantite,
                    'prix_unitaire' => $produit->prix_vente,
                    'prix_total' => $quantite * $produit->prix_vente,
                    'date_vente' => now()->subDays($day),
                    'index_depart' => $indexDepart,
                    'index_arrivee' => $indexDepart + $quantite,
                    'created_at' => now()->subDays($day),
                    'updated_at' => now()->subDays($day),
                ]);
            }
        }

        // Ventes grossistes (citerne)
        $ventesGrossistes = [
            ['station_id' => $station1->id, 'citerne_id' => $citerneG1->id, 'produit_id' => $gasoil->id,
             'user_id' => $pompiste1->id, 'client_id' => $client1->id, 'quantite' => 2000, 'date_vente' => now()->subDays(22)],
            ['station_id' => $station1->id, 'citerne_id' => $citerneE1->id, 'produit_id' => $essence->id,
             'user_id' => $pompiste2->id, 'client_id' => $client2->id, 'quantite' => 1500, 'date_vente' => now()->subDays(18)],
            ['station_id' => $station2->id, 'citerne_id' => $citerneG2->id, 'produit_id' => $gasoil->id,
             'user_id' => $pompiste3->id, 'client_id' => $client4->id, 'quantite' => 3000, 'date_vente' => now()->subDays(12)],
            ['station_id' => $station1->id, 'citerne_id' => $citerneG1->id, 'produit_id' => $gasoil->id,
             'user_id' => $pompiste1->id, 'client_id' => $client1->id, 'quantite' => 2500, 'date_vente' => now()->subDays(6)],
            ['station_id' => $station3->id, 'citerne_id' => $citerneG3->id, 'produit_id' => $gasoil->id,
             'user_id' => $pompiste4->id, 'client_id' => $client4->id, 'quantite' => 1800, 'date_vente' => now()->subDays(3)],
            ['station_id' => $station2->id, 'citerne_id' => $citerneE2->id, 'produit_id' => $essence->id,
             'user_id' => $pompiste3->id, 'client_id' => $client2->id, 'quantite' => 1200, 'date_vente' => now()->subDays(9)],
        ];

        foreach ($ventesGrossistes as $vg) {
            $produit = $vg['produit_id'] === $essence->id ? $essence : $gasoil;
            $venteData[] = $makeVente([
                'station_id' => $vg['station_id'],
                'citerne_id' => $vg['citerne_id'],
                'produit_id' => $vg['produit_id'],
                'user_id' => $vg['user_id'],
                'client_id' => $vg['client_id'],
                'type_vente' => 'citerne',
                'quantite' => $vg['quantite'],
                'prix_unitaire' => $produit->prix_vente,
                'prix_total' => $vg['quantite'] * $produit->prix_vente,
                'date_vente' => $vg['date_vente'],
                'created_at' => $vg['date_vente'],
                'updated_at' => $vg['date_vente'],
            ]);
        }

        foreach (array_chunk($venteData, 50) as $chunk) {
            Vente::insert($chunk);
        }

        // =====================================================
        // 11. DÉPENSES
        // =====================================================
        $depenses = [
            ['category' => 'entretien', 'description' => 'Nettoyage complet de la station', 'montant' => 75000, 'date_depense' => now()->subDays(27), 'station_id' => $station1->id, 'source_argent' => 'station'],
            ['category' => 'reparation', 'description' => 'Réparation pompe P2 - fuite joint', 'montant' => 150000, 'date_depense' => now()->subDays(24), 'station_id' => $station1->id, 'source_argent' => 'station'],
            ['category' => 'salaires', 'description' => 'Salaires pompistes - Mai 2026', 'montant' => 450000, 'date_depense' => now()->subDays(20), 'station_id' => $station1->id, 'source_argent' => 'admin_pdg'],
            ['category' => 'fournitures', 'description' => 'Achat gants et combinaisons', 'montant' => 35000, 'date_depense' => now()->subDays(18), 'station_id' => $station1->id, 'source_argent' => 'station'],
            ['category' => 'taxe', 'description' => 'Taxe municipale T2 2026', 'montant' => 200000, 'date_depense' => now()->subDays(15), 'station_id' => $station1->id, 'source_argent' => 'admin_pdg'],
            ['category' => 'transport', 'description' => 'Transport livraison carburant', 'montant' => 85000, 'date_depense' => now()->subDays(12), 'station_id' => $station1->id, 'source_argent' => 'station'],
            ['category' => 'entretien', 'description' => 'Peinture façade station', 'montant' => 120000, 'date_depense' => now()->subDays(8), 'station_id' => $station1->id, 'source_argent' => 'admin_pdg'],
            ['category' => 'autres_charges', 'description' => 'Facture électricité Avril', 'montant' => 95000, 'date_depense' => now()->subDays(5), 'station_id' => $station1->id, 'source_argent' => 'station'],

            ['category' => 'salaires', 'description' => 'Salaires personnel Djicoroni', 'montant' => 300000, 'date_depense' => now()->subDays(20), 'station_id' => $station2->id, 'source_argent' => 'admin_pdg'],
            ['category' => 'reparation', 'description' => 'Changement tuyauterie pompe P3', 'montant' => 180000, 'date_depense' => now()->subDays(14), 'station_id' => $station2->id, 'source_argent' => 'station'],
            ['category' => 'entretien', 'description' => 'Entretien groupe électrogène', 'montant' => 65000, 'date_depense' => now()->subDays(7), 'station_id' => $station2->id, 'source_argent' => 'station'],
            ['category' => 'autres_charges', 'description' => 'Facture eau', 'montant' => 18000, 'date_depense' => now()->subDays(4), 'station_id' => $station2->id, 'source_argent' => 'station'],

            ['category' => 'salaires', 'description' => 'Salaires personnel Sananfara', 'montant' => 250000, 'date_depense' => now()->subDays(20), 'station_id' => $station3->id, 'source_argent' => 'admin_pdg'],
            ['category' => 'fournitures', 'description' => 'Extincteurs et équipements sécurité', 'montant' => 110000, 'date_depense' => now()->subDays(9), 'station_id' => $station3->id, 'source_argent' => 'station'],
            ['category' => 'autres_charges', 'description' => 'Abonnement internet', 'montant' => 25000, 'date_depense' => now()->subDays(3), 'station_id' => $station3->id, 'source_argent' => 'station'],
            ['category' => 'reparation', 'description' => 'Réparation compteur pompe P1', 'montant' => 45000, 'date_depense' => now()->subDays(6), 'station_id' => $station3->id, 'source_argent' => 'station'],
        ];

        foreach ($depenses as $dep) {
            Depense::create($dep);
        }

        // =====================================================
        // 12. DOCUMENTS (Factures & Bons)
        // =====================================================
        $admin = User::where('email', 'admin@station.com')->first();

        $doc1 = Document::create([
            'type' => 'facture',
            'numero' => Document::generateNumero('facture'),
            'client_id' => $client1->id,
            'user_id' => $admin->id,
            'date_document' => now()->subDays(22),
            'montant_total' => 1660000,
            'notes' => 'Livraison gasoil mensuelle',
        ]);
        DocumentLigne::create(['document_id' => $doc1->id, 'designation' => 'Gasoil', 'quantite' => 2000, 'prix_unitaire' => 830, 'montant' => 1660000]);

        $doc2 = Document::create([
            'type' => 'facture',
            'numero' => Document::generateNumero('facture'),
            'client_id' => $client2->id,
            'user_id' => $admin->id,
            'date_document' => now()->subDays(18),
            'montant_total' => 1335000,
            'notes' => 'Commande essence chantier Kati',
        ]);
        DocumentLigne::create(['document_id' => $doc2->id, 'designation' => 'Essence Super', 'quantite' => 1500, 'prix_unitaire' => 890, 'montant' => 1335000]);

        $doc3 = Document::create([
            'type' => 'bon_commande',
            'numero' => Document::generateNumero('bon_commande'),
            'fournisseur_id' => $fournisseur1->id,
            'user_id' => $admin->id,
            'date_document' => now()->subDays(3),
            'montant_total' => 4560000,
            'notes' => 'Commande essence 6000L pour Station Kati Centre',
        ]);
        DocumentLigne::create(['document_id' => $doc3->id, 'designation' => 'Essence Super (6000L)', 'quantite' => 6000, 'prix_unitaire' => 760, 'montant' => 4560000]);

        $doc4 = Document::create([
            'type' => 'bon_livraison',
            'numero' => Document::generateNumero('bon_livraison'),
            'client_id' => $client4->id,
            'user_id' => $admin->id,
            'date_document' => now()->subDays(12),
            'montant_total' => 2490000,
        ]);
        DocumentLigne::create(['document_id' => $doc4->id, 'designation' => 'Gasoil livré coopérative', 'quantite' => 3000, 'prix_unitaire' => 830, 'montant' => 2490000]);

        $doc5 = Document::create([
            'type' => 'bon_reception',
            'numero' => Document::generateNumero('bon_reception'),
            'fournisseur_id' => $fournisseur2->id,
            'user_id' => $admin->id,
            'date_document' => now()->subDays(25),
            'montant_total' => 5600000,
        ]);
        DocumentLigne::create(['document_id' => $doc5->id, 'designation' => 'Gasoil réceptionné (8000L)', 'quantite' => 8000, 'prix_unitaire' => 700, 'montant' => 5600000]);

        $this->command->info('✅ Données de démonstration insérées avec succès !');
        $this->command->info('   - 3 stations à Kati');
        $this->command->info('   - 2 produits (Essence, Gasoil)');
        $this->command->info('   - 6 citernes, 9 pompes');
        $this->command->info('   - 3 fournisseurs, 5 clients');
        $this->command->info('   - ' . count($venteData) . ' ventes sur 30 jours');
        $this->command->info('   - 11 approvisionnements');
        $this->command->info('   - 16 dépenses');
        $this->command->info('   - 5 documents (factures, bons)');
    }
}
