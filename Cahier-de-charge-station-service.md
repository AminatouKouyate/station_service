# Cahier de charge — Projet “Station-Service” (Laravel)

## 1) Objectif du projet (fonctionnel)
Le projet **Station-Service** est une application Laravel qui gère un système de **stocks et flux financiers** pour :
- **Stations (pompes)** : ventes de produits avec décrément de stock “station-produit”.
- **Citernes** (indépendantes des stations) : stock et capacités propres, ventes depuis citerne et transferts vers station possibles.
- **Achats / Approvisionnements** : stock entrant et mise à jour du **coût d’achat unitaire**.
- **Ventes** : calcul du **prix total** et du **coût d’achat** stocké sur la vente, puis bénéfice.
- **Dépenses** : impact sur les rapports.
- **Documents** : génération de **factures** imprimables.
- **Rapports** : agrégations ventes/achats/dépenses/bénéfices par période et station.
- **Historique & Notifications** : traçabilité (ActivityLog) et notifications.

## 2) Architecture technique (Laravel)
### 2.1 Chaîne d’exécution standard
**Route** → **Controller** → **(Service)** → **Models Eloquent** → **DB transaction si nécessaire** → **View Blade**.

Exemples :
- `GET /rapports` → `RapportController@index` → agrégations SQL → `view('rapports.index')`
- `resource ventes` → `Gerant\VenteController` → validation & contrôle stock → `VenteService->create()` → génération facture → `ventes.show`

### 2.2 Séparation logique
- **Controllers** : réception HTTP, validation, autorisations, préparation des données d’écran.
- **Services** :
  - **VenteService** : création vente, calculs coût/bénéfice, impact stocks.
  - **ApprovisionnementService** : validation rejet/création appro, impact stocks.

### 2.3 Sécurité / rôles
Toutes les routes pertinentes sont protégées par :
- `auth`
- middleware `role:...`

Rôles (d’après `routes/web.php`) :
- **admin** : accès total (users, produits/stations/fournisseurs, citernes, toutes opérations).
- **comptable** : accès finance/reporting (rapports/documents/dépenses/clients + approvisionnements et validation).
- **gérant** : gestion opérationnelle (ventes & dépenses, et approvisionnements).
- **pompiste** : **ventes uniquement**, généralement limitées à ses propres ventes (`user_id`).

## 3) Carte des modules / endpoints principaux
D’après `routes/web.php`, les endpoints importants incluent :
- `/dashboard`
- **Utilisateurs** : `users/*` (admin)
- **Produits / Stations / Fournisseurs** : `produits/*`, `stations/*`, `fournisseurs/*`
- **Citernes** : `citernes/*`
- **Approvisionnements** : `approvisionnements*` + validation/rejet
- **Dépenses** : `depenses/*`
- **Clients** : `clients/*`
- **Documents** : `documents/*` + `documents/{document}/print`
- **Rapports** : `rapports`
- **Historique** : `historique`
- **Voyages** : `voyages/*` (création/retour/dépenses)
- **Ventes** : `ventes/*`
  - génération facture : `ventes/{vente}/facture`
- **Notifications** : marquer comme lu

## 4) Module Rapports — `RapportController@index`
### 4.1 Entrées
- `start_date` (défaut : début du mois courant)
- `end_date` (défaut : fin du mois courant)
- `station_id`
  - admin : paramétrable
  - autres : station liée au user (`$user->station_id`)

### 4.2 Calculs métier
- **Ventes totales** :
  - `SUM(Vente.prix_total)` et `SUM(Vente.quantite)` sur la période
- **Achats totaux** (approvisionnements) :
  - `SUM(Approvisionnement.prix_total)` sur la période
- **Dépenses totales** :
  - `SUM(Depense.montant)` entre `date_depense` (start/end)
- **Bénéfice** :
  - `SUM(Vente.prix_total) - SUM(Vente.cout_achat)`
  - le `cout_achat` provient des règles de calcul au moment de la création de la vente
- **Stock restant total** :
  - `SUM(Produit.stock)`
- **Produit le plus vendu** :
  - group by `Vente.produit_id` + `SUM(quantite)`
- **Graphiques** :
  - ventes journalières (30 derniers jours)
  - ventes mensuelles (12 derniers mois)
- **Statistiques par produit** :
  - boucle sur tous les produits et calcule :
    - quantités vendues, montants, coût d’achat total, bénéfice

### 4.3 Sortie
- `resources/views/rapports/index.blade.php`

## 5) Module Ventes — `Gerant\VenteController`
### 5.1 Règles d’accès
- **pompiste** :
  - index limité aux ventes de son compte (`user_id = $user->id`)
  - création via `storePompiste` (pompe/station uniquement)
  - modification/suppression bloquées (403)
- **admin/comptable/gérant** :
  - index avec filtres station + recherche + type vente
  - create/store inclut :
    - vente “pompe/station”
    - vente depuis citerne
  - edit/update/destroy possibles selon rôle (pompiste exclu)

### 5.2 Liste (`index`)
- charge les relations : station, produit, user, client, citerne
- applique filtres station selon rôle
- paginate (15)

### 5.3 Création (`create`)
Prépare :
- stations autorisées
- produits
- `stockData[station_id][produit_id]` basé sur `StationProduit` (stock + prix_vente + nom produit)
- citernes disponibles (`Citerne::disponible()`)
- clients

### 5.4 Stock + calculs (`store`)
#### Cas A — vente “pompe” (`type_vente = pompe`)
- validation : station_id, produit_id, quantite, client_id optionnel, pompe_id optionnel
- si non-admin/non-comptable : `station_id` = station du user
- contrôle stock : `StockService->isSufficientStock(...)`
- calcul :
  - `prix_unitaire = Produit.prix_vente`
  - `prix_total = quantite * prix_unitaire`
- création via `VenteService->create(...)`
- génération facture (`Document::TYPE_FACTURE`) + ligne document

#### Cas B — vente “citerne” (`type_vente = citerne`)
- règles supplémentaires :
  - vente citerne entière : nécessite permission (`sell_entire_citerne`)
- validation :
  - citerne_id + client_id + prix_unitaire + quantite (selon vente entière ou non)
  - station_id requis seulement si transfert station
- vérifie :
  - citerne a un produit
  - quantite ≤ stock_actuel
- création via `VenteService->create(...)`
- facture + ligne document + ActivityLog

### 5.5 Modification (`update`)
- **restaurer l’ancien stock** puis **décrémenter le nouveau**
  - sur `StationProduit` (station/produit)
- recalcul `cout_achat` et `benefice` si colonnes existantes

### 5.6 Suppression (`destroy`)
- transaction :
  - si vente citerne : ré-ajuste `Citerne.stock_actuel` (+ produit_id si besoin) + station si transfert
  - sinon : restaure stock station-produit
- log + delete

### 5.7 Impression facture (`printFacture`)
- `authorize('view', $vente)`
- si document absent : génération à la volée (`Document` + `lignes`)
- vue : `documents.facture-print`

## 6) Service Ventes — `VenteService`
### 6.1 `create($data, $user)`
- transaction DB
- calcule :
  - `coutAchat` via `calculateCoutAchat`
  - `prixTotal` et `benefice`
- crée `Vente` :
  - `cout_achat` / `benefice` ajoutés seulement si colonnes existent (`Schema::hasColumn`)
- appelle `updateStocks($vente, transfertStation)`
- log ActivityLog

### 6.2 `calculateCoutAchat`
- si vente citerne :
  - priorité à `citerne->prix_achat_unitaire`
  - sinon fallback à `citerne->dernierPrixApprovision()`
- si vente station/pompe :
  - `produit->prix_achat`
- fallback : `cout_achat` fourni dans $data

### 6.3 `updateStocks`
- si type_vente = citerne :
  - décrémente `Citerne.stock_actuel`
  - si transfert station :
    - incrémente `StationProduit.stock`
  - sinon : seulement log “vente client depuis citerne”
- sinon :
  - décrémente `Citerne.stock_actuel` si présent
  - décrémente `StationProduit.stock`
  - décrémente aussi `Vente.produit.stock` (stock global)

## 7) Service Approvisionnements — `ApprovisionnementService`
### 7.1 `create($data, $user)`
- transaction DB
- crée `Approvisionnement`
- statut initial `EN_ATTENTE`
- si admin et `citerne_id` : passe directement en `VALIDE` et validate

### 7.2 `validate($appro, $user)`
- transaction DB :
  - `statut = VALIDE`
  - `updateStocks($appro, true)`
  - log ActivityLog
  - notification possible (placeholder)

### 7.3 `reject($appro, $raison, $user)`
- transaction DB :
  - `statut = REJETE`
  - ActivityLog

### 7.4 `updateStocks($appro, $add)`
- calcule signedQuantity (`+` si add, `-` si retirer)
- si `citerne_id` :
  - si transfert vers station (`station_id && from_citerne`) :
    - décrémente/crédite `Citerne.stock_actuel`
  - sinon :
    - vérifie que la citerne peut recevoir le produit
    - si citerne vide : assigne `produit_id`
    - incrémente `Citerne.stock_actuel`
  - si stock ≤ 0 : `produit_id = null`
- met aussi à jour :
  - `StationProduit.stock` si `station_id` et `produit_id`
  - stock global `Produit.stock` sauf cas transfert citerne → station

## 8) Module Citernes — `CiterneController`
### 8.1 `index`
- filtre par `disponible` + recherche (nom ou plaques)
- calcule KPIs (sur le set filtré) :
  - nombre citernes
  - capacité totale
  - stock total
  - valeur stock = `stock_actuel * prix_achat_unitaire` (si présent)
  - taux de remplissage

### 8.2 CRUD
- `store` / `update` :
  - contraintes :
    - `stock_actuel <= capacite_max`
- logs ActivityLog
- `destroy` : supprime et log

### 8.3 `show`
- bloque comptable (403)
- vue KPI par date :
  - total ventes et litres du jour
  - total dépenses du jour
  - bénéfice = `SUM(prix_total - cout_achat)`
  - dernières ventes, dépenses, approvisionnements valides

## 9) Comportements / points techniques critiques
- **Cohérence stock ↔ ventes** :
  - vente décrémente (citerne, station-produit, stock global)
  - suppression restaure (selon type_vente)
- **Cohérence coût d’achat ↔ bénéfice** :
  - `cout_achat` calculé au moment de la création de la vente dans `VenteService`
- **Schémas variables** :
  - le code est robuste à certains environnements via `Schema::hasColumn(...)`
- **Factures** :
  - génération automatique à la création de vente
  - génération “à la volée” si document absent

---

## Fichiers couverts par cette documentation (lecture)
- `routes/web.php`
- `app/Http/Controllers/RapportController.php`
- `app/Http/Controllers/Gerant/VenteController.php`
- `app/Services/VenteService.php`
- `app/Services/ApprovisionnementService.php`
- `app/Http/Controllers/CiterneController.php`
