<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

/**
 * Policy pour les Documents (Factures, Bons, etc.).
 * Gère les autorisations : créer, consulter, imprimer documents.
 */
class DocumentPolicy
{
    /**
     * Lister les documents.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Voir un document spécifique.
     */
    public function view(User $user, Document $document): bool
    {
        // Admin voit tout
        if ($user->isAdmin()) {
            return true;
        }

        // Comptable voit tout (gestion financière)
        if ($user->isComptable()) {
            return true;
        }

        // Gérant voit les documents de sa station
        if ($user->isGerant() && $user->station_id) {
            // Si document lié à une station (via client ou fournisseur)
            return true; // TODO: implémenter station_id sur documents si nécessaire
        }

        return false;
    }

    /**
     * Créer un document.
     * - Admin : oui
     * - Comptable : oui
     * - Gérant : oui
     * - Pompiste : non
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isComptable() || $user->isGerant();
    }

    /**
     * Modifier un document.
     * - Seulement avant finalisation
     * - Admin/Comptable principalement
     */
    public function update(User $user, Document $document): bool
    {
        if (!($user->isAdmin() || $user->isComptable())) {
            return false;
        }

        // TODO: ajouter un statut (draft, finalisé, archivé) aux documents
        return true;
    }

    /**
     * Imprimer/Exporter un document.
     * - Admin, Comptable, Gérant
     */
    public function print(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    /**
     * Supprimer un document.
     * - Seulement si brouillon
     * - Admin/Comptable seulement
     */
    public function delete(User $user, Document $document): bool
    {
        if (!($user->isAdmin() || $user->isComptable())) {
            return false;
        }

        // TODO: check si document est en état "brouillon"
        return true;
    }
}
