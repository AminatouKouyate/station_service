<?php

namespace App\Policies;

use App\Models\Approvisionnement;
use App\Models\User;

/**
 * Policy pour les Approvisionnements.
 * Gère les autorisations : visualiser, créer, valider, rejeter.
 */
class ApprovisionnementPolicy
{
    /**
     * Tout le monde authentifié peut voir les appros.
     * (Filtrage par station géré au niveau du contrôleur/repository)
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Voir un approvisionnement spécifique.
     */
    public function view(User $user, Approvisionnement $approvisionnement): bool
    {
        // Admin/comptable voient tout
        if ($user->isAdmin() || $user->isComptable()) {
            return true;
        }

        // Approvisionnement citerne seule (sans station)
        if (!$approvisionnement->station_id && $approvisionnement->citerne_id) {
            return true;
        }

        if ($user->isGerant() && $user->station_id) {
            return $approvisionnement->station_id === $user->station_id;
        }

        return $user->isGerant();
    }

    /**
     * Créer une demande d'approvisionnement.
     * - Admin : oui (création directe + validation)
     * - Comptable : oui (création directe + validation)
     * - Gérant : oui (création, en attente de validation)
     * - Pompiste : non
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isComptable() || $user->isGerant();
    }

    /**
     * Modifier un approvisionnement.
     * - Seulement avant validation (statut = 'en_attente')
     * - Admin/Comptable peuvent modifier
     * - Gérant peut modifier sa propre demande si en attente
     */
    public function update(User $user, Approvisionnement $approvisionnement): bool
    {
        // Pas de modification après validation
        if ($approvisionnement->statut !== Approvisionnement::STATUT_EN_ATTENTE) {
            return false;
        }

        // Admin/Comptable peuvent modifier
        if ($user->isAdmin() || $user->isComptable()) {
            return true;
        }

        // Gérant : demande station ou citerne sans station
        if ($user->isGerant()) {
            if (!$approvisionnement->station_id && $approvisionnement->citerne_id) {
                return true;
            }

            return $user->station_id === $approvisionnement->station_id;
        }

        return false;
    }

    /**
     * Valider une demande d'approvisionnement.
     * - Admin : oui
     * - Comptable : oui
     * - Gérant : oui
     * - Pompiste : non
     */
    public function validate(User $user, Approvisionnement $approvisionnement): bool
    {
        if (!($user->isAdmin() || $user->isComptable() || $user->isGerant())) {
            return false;
        }

        // Ne peut valider que si en attente
        return $approvisionnement->statut === Approvisionnement::STATUT_EN_ATTENTE;
    }

    /**
     * Rejeter une demande d'approvisionnement.
     * - Admin : oui
     * - Comptable : oui
     */
    public function reject(User $user, Approvisionnement $approvisionnement): bool
    {
        if (!($user->isAdmin() || $user->isComptable())) {
            return false;
        }

        return $approvisionnement->statut === Approvisionnement::STATUT_EN_ATTENTE;
    }

    /**
     * Supprimer un approvisionnement.
     * - Seulement si en attente (pas validé ni rejeté)
     */
    public function delete(User $user, Approvisionnement $approvisionnement): bool
    {
        if (!($user->isAdmin() || $user->isComptable())) {
            return false;
        }

        return $approvisionnement->statut === Approvisionnement::STATUT_EN_ATTENTE;
    }
}
