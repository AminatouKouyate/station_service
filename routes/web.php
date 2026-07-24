<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ApprovisionnementController;
use App\Http\Controllers\CiterneController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Gerant\DepenseController as GerantDepenseController;
use App\Http\Controllers\Gerant\VenteController as GerantVenteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web de l'application Station-Service
|--------------------------------------------------------------------------
|
| Toutes les routes sont protégées par authentification.
| L'accès est contrôlé par le middleware 'role' selon le rôle de l'utilisateur :
|   - admin       : accès total
|   - comptable   : gestion financière (approvisionnements, dépenses, documents, rapports)
|   - gerant      : gestion opérationnelle (ventes, dépenses, approvisionnements)
|   - pompiste    : ventes uniquement
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth', 'role:admin,comptable,gerant,pompiste'])->name('dashboard');

// Gestion des utilisateurs : admin uniquement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', AdminUserController::class)->except(['show', 'destroy']);
    Route::patch('/users/{user}/toggle-active', [AdminUserController::class, 'toggleActive'])->name('users.toggle-active');
});

// Gestion produits, stations, citernes, fournisseurs : admin seulement pour citernes (comptable ne doit pas voir bénéfices/citernes)
Route::middleware(['auth', 'role:admin,comptable'])->group(function () {
    Route::resource('produits', ProduitController::class)->except(['show']);
    Route::resource('stations', StationController::class);
    Route::resource('fournisseurs', FournisseurController::class);
});

// Gestion des citernes : admin seulement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('citernes', CiterneController::class);
});

// Approvisionnements : demande par gérant, validation par admin/comptable
Route::middleware(['auth', 'role:admin,gerant,comptable'])->group(function () {
    Route::get('approvisionnements', [ApprovisionnementController::class, 'index'])->name('approvisionnements.index');
    Route::get('approvisionnements/create', [ApprovisionnementController::class, 'create'])->name('approvisionnements.create');
    Route::post('approvisionnements', [ApprovisionnementController::class, 'store'])->name('approvisionnements.store');
    Route::get('approvisionnements/{approvisionnement}', [ApprovisionnementController::class, 'show'])->name('approvisionnements.show');
});
// Approvisionner une citerne : admin uniquement (interdit au comptable et gérant)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('citernes/{citerne}/approvisionner', [ApprovisionnementController::class, 'createForCiterne'])
        ->name('citernes.approvisionner');
});

// Validation approvisionnement (saisie prix unitaire) : admin + comptable + gérant
Route::middleware(['auth', 'role:admin,comptable,gerant'])->group(function () {
    Route::get('approvisionnements/{approvisionnement}/valider', [ApprovisionnementController::class, 'showValider'])->name('approvisionnements.valider');
    Route::put('approvisionnements/{approvisionnement}/valider', [ApprovisionnementController::class, 'valider'])->name('approvisionnements.valider.store');
});

// Gestion approvisionnements (rejet, modification, suppression) : admin + comptable
Route::middleware(['auth', 'role:admin,comptable'])->group(function () {
    Route::put('approvisionnements/{approvisionnement}/rejeter', [ApprovisionnementController::class, 'rejeter'])->name('approvisionnements.rejeter');
    Route::get('approvisionnements/{approvisionnement}/edit', [ApprovisionnementController::class, 'edit'])->name('approvisionnements.edit');
    Route::put('approvisionnements/{approvisionnement}', [ApprovisionnementController::class, 'update'])->name('approvisionnements.update');
    Route::delete('approvisionnements/{approvisionnement}', [ApprovisionnementController::class, 'destroy'])->name('approvisionnements.destroy');
});

// Dépenses : admin + gérant + comptable
Route::middleware(['auth', 'role:admin,gerant,comptable'])->group(function () {
    Route::resource('depenses', GerantDepenseController::class);
});

// Clients : admin + comptable
Route::middleware(['auth', 'role:admin,comptable'])->group(function () {
    Route::resource('clients', ClientController::class);
});

// Documents commerciaux : admin + comptable + gérant (bons de livraison/réception)
Route::middleware(['auth', 'role:admin,comptable,gerant'])->group(function () {
    Route::resource('documents', DocumentController::class)->except(['edit', 'update']);
    Route::get('documents/{document}/print', [DocumentController::class, 'print'])->name('documents.print');
});

// Rapports/Recettes : admin + comptable
Route::middleware(['auth', 'role:admin,comptable'])->group(function () {
    Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
});

// Historique (Logs) : admin + comptable
Route::middleware(['auth', 'role:admin,comptable'])->group(function () {
    Route::get('historique', [ActivityLogController::class, 'index'])->name('historique.index');
});

// Voyages citerne : admin uniquement
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('voyages', [\App\Http\Controllers\VoyageController::class, 'index'])->name('voyages.index');
    Route::get('voyages/create', [\App\Http\Controllers\VoyageController::class, 'create'])->name('voyages.create');
    Route::post('voyages', [\App\Http\Controllers\VoyageController::class, 'store'])->name('voyages.store');
    Route::get('voyages/depenses/create', [\App\Http\Controllers\VoyageController::class, 'createDepenseSelect'])->name('voyages.depenses.select');
    Route::post('voyages/depenses', [\App\Http\Controllers\VoyageController::class, 'storeDepenseSelect'])->name('voyages.depenses.select.store');
    Route::get('voyages/{voyage}', [\App\Http\Controllers\VoyageController::class, 'show'])->name('voyages.show');
    Route::patch('voyages/{voyage}/retour', [\App\Http\Controllers\VoyageController::class, 'markReturn'])->name('voyages.retour');
    Route::get('voyages/{voyage}/depenses/create', [\App\Http\Controllers\VoyageController::class, 'createDepense'])->name('voyages.depenses.create');
    Route::post('voyages/{voyage}/depenses', [\App\Http\Controllers\VoyageController::class, 'storeDepense'])->name('voyages.depenses.store');
});

// Ventes : admin, gérant, comptable (station + citerne), pompiste (station)
Route::middleware(['auth', 'role:admin,gerant,comptable,pompiste'])->group(function () {
    Route::resource('ventes', GerantVenteController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('ventes/{vente}/facture', [GerantVenteController::class, 'printFacture'])->name('ventes.facture');
});

// Ventes : modification et suppression pour admin + gérant uniquement
Route::middleware(['auth', 'role:admin,gerant'])->group(function () {
    Route::resource('ventes', GerantVenteController::class)->only(['edit', 'update', 'destroy']);
});

// Notifications
Route::middleware(['auth'])->group(function () {
    Route::post('notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('notifications/mark-all-read', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.markAllRead');
});

require __DIR__.'/auth.php';
