<?php

namespace App\Policies;

use App\Models\Depense;
use App\Models\User;

/**
 * Policy pour les Dépenses.
 * Gère les autorisations : visualiser, créer, modifier dépenses.
 */
class DepensePolicy
{
    /**
     * Tout le monde authentifié peut voir les dépenses.
     * (Filtrage par station géré au contrôleur)
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Voir une dépense spécifique.
     */
    public function view(User $user, Depense $depense): bool
    {
        // Admin voit tout
        if ($user->isAdmin()) {
            return true;
        }

        // Comptable voit tout (rapports financiers)
        if ($user->isComptable()) {
            return true;
        }

        // Gérant voit les dépenses de sa station
        if ($user->isGerant() && $user->station_id) {
            return $depense->station_id === $user->station_id;
        }

        return false;
    }

    /**
     * Créer une dépense.
     * - Admin : oui
     * - Comptable : oui
     * - Gérant : oui (dépenses de sa station)
     * - Pompiste : non
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isComptable() || $user->isGerant();
    }

    /**
     * Modifier une dépense.
     * - Admin/Comptable : oui (correction données)
     * - Gérant : oui sa propre station
     * - Idéalement limité au jour même
     */
    public function update(User $user, Depense $depense): bool
    {
        // Admin/Comptable peuvent toujours modifier
        if ($user->isAdmin() || $user->isComptable()) {
            return true;
        }

        // Gérant sa station
        if ($user->isGerant() && $user->station_id === $depense->station_id) {
            return true;
        }

        return false;
    }

    /**
     * Supprimer une dépense.
     * - Très restrictif
     * - Admin/Comptable seulement
     */
    public function delete(User $user, Depense $depense): bool
    {
        return $user->isAdmin() || $user->isComptable();
    }
}
