<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vente;

/**
 * Policy pour les Ventes.
 * Gère les autorisations : visualiser, créer des ventes.
 */
class VentePolicy
{
    /**
     * Tout le monde authentifié peut voir les ventes.
     * (Filtrage par station/rôle géré au niveau contrôleur)
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Voir une vente spécifique.
     */
    public function view(User $user, Vente $vente): bool
    {
        // Admin/Gérant voient toutes les ventes
        if ($user->isAdmin() || $user->isGerant()) {
            return true;
        }

        // Pompiste voit ses propres ventes et celles de sa station
        if ($user->isPompiste() && $user->station_id) {
            return $vente->station_id === $user->station_id;
        }

        // Comptable voit tout pour les rapports
        if ($user->isComptable()) {
            return true;
        }

        return false;
    }

    /**
     * Créer une vente.
     * - Admin : oui
     * - Gérant : oui
     * - Pompiste : oui (ventes par pompe uniquement)
     * - Comptable : oui (station + citerne, pas vente citerne entière)
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGerant() || $user->isPompiste() || $user->isComptable();
    }

    /**
     * Modifier une vente.
     * - RAREMENT permis (erreurs uniquement)
     * - Seulement le jour même
     * - Admin/Gérant seulement
     */
    public function update(User $user, Vente $vente): bool
    {
        if (!($user->isAdmin() || $user->isGerant())) {
            return false;
        }

        // Limite : modifications seulement le jour même
        return $vente->date_vente === today();
    }

    /**
     * Supprimer une vente.
     * - Très restrictif (erreurs/annulations seulement)
     * - Admin/Gérant seulement, le jour même
     */
    public function delete(User $user, Vente $vente): bool
    {
        if (!($user->isAdmin() || $user->isGerant())) {
            return false;
        }

        return $vente->date_vente === today();
    }
}
