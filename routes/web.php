<?php

use App\Http\Controllers\ApprovisionnementController;
use App\Http\Controllers\CiterneController;
use App\Http\Controllers\DepenseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\PompeController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VenteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->except(['show', 'destroy']);
    Route::patch('/users/{user}/toggle-active', [UserController::class, 'toggleActive'])->name('users.toggle-active');
});

// Gestion : admin + gérant uniquement
Route::middleware(['auth', 'role:admin,gerant'])->group(function () {
    Route::resource('produits', ProduitController::class)->except(['show']);
    Route::resource('citernes', CiterneController::class);
    Route::resource('pompes', PompeController::class);
    Route::resource('stations', StationController::class);
    Route::resource('fournisseurs', FournisseurController::class);
    Route::resource('approvisionnements', ApprovisionnementController::class);
});

// Opérations : admin + gérant + caissier
Route::middleware(['auth', 'role:admin,gerant,caissier'])->group(function () {
    Route::resource('depenses', DepenseController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('documents', DocumentController::class)->except(['edit', 'update']);
    Route::get('documents/{document}/print', [DocumentController::class, 'print'])->name('documents.print');
    Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
});

// Ventes : tous les rôles (pompiste inclus)
Route::middleware(['auth'])->group(function () {
    Route::resource('ventes', VenteController::class);
});

require __DIR__.'/auth.php';
