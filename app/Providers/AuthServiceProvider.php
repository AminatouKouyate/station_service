<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

/** Fournisseur d'autorisation — définit les Gates (permissions) pour contrôler l'accès aux fonctionnalités selon le rôle. */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * Enregistrement des Policies.
     * Laravel auto-mappe les policies en fonction des noms des models.
     */
    protected $policies = [
        \App\Models\Approvisionnement::class => \App\Policies\ApprovisionnementPolicy::class,
        \App\Models\Vente::class => \App\Policies\VentePolicy::class,
        \App\Models\Depense::class => \App\Policies\DepensePolicy::class,
        \App\Models\Document::class => \App\Policies\DocumentPolicy::class,
    ];

    /** Enregistrement de toutes les Gates (permissions) de l'application. */
    public function boot(): void
    {
        // Admin : accès total
        Gate::define('admin', fn ($user) => $user->role === 'admin');

        // Gérant : accès gestion + opérations + rapports (pas admin)
        Gate::define('gerant', fn ($user) => in_array($user->role, ['admin', 'gerant']));

        // Pompiste : accès ventes
        Gate::define('pompiste', fn ($user) => in_array($user->role, ['admin', 'gerant', 'pompiste', 'comptable']));

        // Gestion (produits, stations, fournisseurs, clients, citernes) = admin + comptable
        Gate::define('gestion', fn ($user) => in_array($user->role, ['admin', 'comptable']));

        // Opérations (dépenses, approvisionnements) = admin + gérant + comptable
        Gate::define('operations', fn ($user) => in_array($user->role, ['admin', 'gerant', 'comptable']));

        // Gestion citernes (CRUD) : admin + comptable
        Gate::define('view_citernes', fn ($user) => in_array($user->role, ['admin', 'comptable']));

        // Vente depuis citerne (onglet ventes) : admin + comptable + gérant
        Gate::define('sell_citerne', fn ($user) => in_array($user->role, ['admin', 'comptable', 'gerant']));

        // Vente de la citerne entière : admin + gérant uniquement
        Gate::define('sell_entire_citerne', fn ($user) => in_array($user->role, ['admin', 'gerant']));

        // Prix d'achat / prix unitaire : admin uniquement (comptable/gérant = calcul interne)
        Gate::define('view_prix_achat', fn ($user) => $user->role === 'admin');

        // Documents (bons de livraison/réception) : admin + comptable + gérant
        Gate::define('view_documents', fn ($user) => in_array($user->role, ['admin', 'comptable', 'gerant']));

        // Validation appro : admin + comptable + gérant
        Gate::define('valider_approvisionnement', fn ($user) => in_array($user->role, ['admin', 'comptable', 'gerant']));

        // Voir stations : admin + comptable
        Gate::define('view_stations', fn ($user) => in_array($user->role, ['admin', 'comptable']));

        // Historique (logs) : admin + comptable
        Gate::define('view_logs', fn ($user) => in_array($user->role, ['admin', 'comptable']));

        // Suivi global : admin + comptable
        Gate::define('suivi_global', fn ($user) => in_array($user->role, ['admin', 'comptable']));
    }
}
