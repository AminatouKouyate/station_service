## TODO: Voyages – date départ/arrivée, module “Dépenses de voyage”, bénéfice net (citerne)

### Étape 1 — Comprendre l’existant & préparer la compatibilité
- [ ] Vérifier le schéma actuel de `ventes` (colonnes date_vente) et ajouter `date_depart` + `date_arrivee` si nécessaire.
- [ ] Vérifier le schéma actuel de `depenses` et comment les dépenses de voyage sont enregistrées aujourd’hui (via `vente_id` et/ou `citerne_id`).
- [ ] Décider la stratégie de lien “dépense ↔ voyage” (on écrira dans `depenses` et on calculera le bénéfice net via `citerne_id` + intervalle de dates du voyage).

### Étape 2 — Migrations (base de données)
- [ ] Migration: ajouter `date_depart` (required) et `date_arrivee` (nullable) à `ventes`.
- [ ] Migration: migrer/aligner les données existantes (copier `date_vente` → `date_depart`, laisser `date_arrivee` = NULL).
- [ ] Migration: ajuster `Voyage` pour conserver une compatibilité minimale (ne pas casser l’existant: garder `date_vente` si utilisé ailleurs, ou le supprimer seulement si maîtrisé).
- [ ] Migration: s’assurer que les colonnes nécessaires aux dépenses (ex: `date_depense`, `citerne_id`) existent et portent bien le bon nom.

### Étape 3 — Modèles & accès
- [ ] Mise à jour `App\Models\Vente` pour caster `date_depart` et `date_arrivee` (nullable).
- [ ] (Optionnel) Ajout de relations/accès dédiés si utile (ex: méthodes utilitaires pour “voyage”).

### Étape 4 — Contrôleurs “Voyage”
- [ ] Mettre à jour `VoyageController@create` / `resources/views/voyages/create.blade.php`:
  - champs: citerne, date départ, date arrivée (vide à la création), capacité, prix par litre.
- [ ] Mettre à jour `VoyageController@store`:
  - valider `date_depart` (required) et laisser `date_arrivee` NULL.
  - calculer recette = capacité × prix_litre_voyage.
- [ ] Mettre à jour `VoyageController@index` et `show`:
  - afficher date départ / date arrivée (arrivée vide si NULL).
  - recalculer `beneficeNet` en sommant **toutes** les dépenses liées à la même `citerne` sur l’intervalle `[date_depart, date_arrivee]`.
  - si voyage en cours (`date_arrivee` NULL): appliquer la règle convenue (calcul “avec aujourd’hui” mais bénéfice final “définitif” seulement après retour côté UI/rapports si nécessaire).

### Étape 5 — Module “Dépenses de voyage” (3 champs)
- [ ] Créer une UI “Dépenses de voyage” avec seulement:
  - Choisir la citerne
  - Description
  - Montant
- [ ] Ajouter un contrôleur/handlers pour stocker ces dépenses:
  - écrire `depenses` avec `citerne_id`, `description`, `montant`, `date_depense` (par défaut = aujourd’hui ou date_depart selon règle existante)
  - appliquer une valeur par défaut pour les champs non exposés (category/source_argent) pour rester compatible avec la table actuelle.
- [ ] Adapter le calcul des bénéfices pour inclure ces dépenses.

### Étape 6 — Rapports
- [ ] Mettre à jour `RapportController` / `ReportService` pour que la partie “voyages” utilise la nouvelle règle de bénéfice net basée sur `citerne_id` + intervalle `[date_depart, date_arrivee]`.

### Étape 7 — Tests & compatibilité
- [ ] Migration tests: anciennes données restent compatibles:
  - `date_vente` existante doit produire `date_depart` correct après migration.
- [ ] Tests: création voyage => `date_arrivee` NULL.
- [ ] Tests: ajout dépense voyage (3 champs) => bénéfice net inclut la dépense.
- [ ] Tests: bénéfice net dépend bien de l’intervalle de dates.
