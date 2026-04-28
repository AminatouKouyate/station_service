<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Admin : accès total
        Gate::define('admin', fn ($user) => $user->role === 'admin');

        // Gérant : accès gestion + opérations + rapports (pas admin)
        Gate::define('gerant', fn ($user) => in_array($user->role, ['admin', 'gerant']));

        // Caissier : accès opérations (ventes, dépenses, clients)
        Gate::define('caissier', fn ($user) => in_array($user->role, ['admin', 'gerant', 'caissier']));

        // Pompiste : accès ventes uniquement
        Gate::define('pompiste', fn ($user) => in_array($user->role, ['admin', 'gerant', 'caissier', 'pompiste']));

        // Gestion = admin + gérant
        Gate::define('gestion', fn ($user) => in_array($user->role, ['admin', 'gerant']));

        // Opérations = admin + gérant + caissier
        Gate::define('operations', fn ($user) => in_array($user->role, ['admin', 'gerant', 'caissier']));
    }
}
