<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration consolidée - Remplace les 37+ migrations précédentes.
 * Schema final optimisé pour l'application Station-Service.
 * À utiliser pour : fresh installs et tests.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Skip if tables already exist (previous individual migrations ran)
        if (Schema::hasTable('users')) {
            return;
        }

        // =====================================================
        // TABLES DE BASE - Authentification & Configuration
        // =====================================================

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->string('role')->default('pompiste'); // admin, comptable, gerant, pompiste
            $table->boolean('is_active')->default(true);
            $table->foreignId('station_id')->nullable()->constrained('stations')->nullOnDelete();
            $table->timestamps();

            // Index pour recherches rapides
            $table->index('role');
            $table->index('station_id');
        });

        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('adresse')->nullable();
            $table->string('telephone')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('nom');
            $table->index('is_active');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // =====================================================
        // TABLES MÉTIER - Produits & Stocks
        // =====================================================

        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('type'); // essence, diesel, super, etc.
            $table->decimal('prix_vente', 12, 2);
            $table->decimal('stock', 12, 2)->default(0); // Stock global
            $table->string('unite')->default('litre');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('nom');
            $table->index('type');
            $table->index('is_active');
        });

        Schema::create('station_produit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->decimal('stock', 12, 2)->default(0); // Stock par station
            $table->timestamps();

            // Chaque produit-station une seule fois
            $table->unique(['station_id', 'produit_id']);
        });

        // =====================================================
        // TABLES MÉTIER - Citernes & Pompes (Infrastructure)
        // =====================================================

        Schema::create('citernes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->nullable()->constrained('stations')->nullOnDelete();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->string('nom')->nullable(); // Nom ou numéro de la citerne
            $table->decimal('capacite_max', 12, 2);
            $table->decimal('stock_actuel', 12, 2)->default(0);
            $table->decimal('prix_achat_unitaire', 12, 2)->nullable();
            $table->string('plaque_avant', 100)->nullable(); // Immatriculation
            $table->string('plaque_arriere', 100)->nullable();
            $table->timestamps();

            $table->index('station_id');
            $table->index('produit_id');
        });

        Schema::create('pompes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->nullable()->constrained('stations')->nullOnDelete();
            $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
            $table->string('nom', 100); // Numéro pompe : P1, P2, etc.
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('station_id');
            $table->index('citerne_id');
            $table->index('is_active');
        });

        // =====================================================
        // TABLES MÉTIER - Fournisseurs & Approvisionnements
        // =====================================================

        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('contact')->nullable();
            $table->string('telephone')->nullable();
            $table->timestamps();

            $table->index('nom');
        });

        Schema::create('approvisionnements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->nullable()->constrained('stations')->nullOnDelete();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
            $table->boolean('from_citerne')->default(false);
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->decimal('quantite', 12, 2);
            $table->decimal('prix_unitaire', 12, 2);
            $table->decimal('prix_total', 14, 2);
            $table->date('date_approvisionnement');
            $table->boolean('est_import')->default(false);
            $table->string('statut')->default('en_attente'); // en_attente, valide, rejete
            $table->timestamps();

            // Index pour filtres courants
            $table->index('station_id');
            $table->index('statut');
            $table->index('date_approvisionnement');
        });

        // =====================================================
        // TABLES MÉTIER - Ventes
        // =====================================================

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();

            $table->index('nom');
        });

        Schema::create('ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            $table->foreignId('pompe_id')->nullable()->constrained('pompes')->nullOnDelete();
            $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->nullOnDelete();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->string('type_vente')->default('pompe'); // pompe ou citerne
            $table->decimal('quantite', 12, 2);
            $table->decimal('prix_unitaire', 12, 2);
            $table->decimal('cout_achat', 12, 2)->nullable();
            $table->decimal('benefice', 12, 2)->nullable();
            $table->decimal('prix_total', 14, 2);
            $table->date('date_vente');
            $table->decimal('index_depart', 12, 2)->nullable(); // Index compteur avant
            $table->decimal('index_arrivee', 12, 2)->nullable(); // Index compteur après
            $table->timestamps();

            // Index pour recherches
            $table->index('station_id');
            $table->index('user_id');
            $table->index('date_vente');
            $table->index('pompe_id');
        });

        // =====================================================
        // TABLES MÉTIER - Dépenses
        // =====================================================

        Schema::create('depenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained('stations')->cascadeOnDelete();
            $table->foreignId('produit_id')->nullable()->constrained('produits')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
            $table->string('category'); // maintenance, nettoyage, fournitures, etc.
            $table->text('description')->nullable();
            $table->decimal('montant', 14, 2);
            $table->date('date');
            $table->string('source_argent')->default('station'); // station ou citerne
            $table->timestamps();

            // Index pour filtres
            $table->index('station_id');
            $table->index('date');
            $table->index('category');
        });

        // =====================================================
        // TABLES MÉTIER - Documents (Factures, Bons, etc.)
        // =====================================================

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // facture, bon_commande, bon_livraison, bon_reception, proforma
            $table->string('numero')->unique();
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('date_document');
            $table->decimal('montant_total', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('type');
            $table->index('numero');
            $table->index('date_document');
        });

        Schema::create('document_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->string('designation');
            $table->decimal('quantite', 12, 2);
            $table->decimal('prix_unitaire', 12, 2);
            $table->decimal('montant', 15, 2);
            $table->timestamps();

            $table->index('document_id');
        });

        // =====================================================
        // TABLES SYSTÈME - Logs & Notifications
        // =====================================================

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // create, update, delete, approve, reject
            $table->string('model_type')->nullable(); // App\Models\Approvisionnement
            $table->unsignedBigInteger('model_id')->nullable();
            $table->text('description');
            $table->json('properties')->nullable(); // Données avant/après
            $table->timestamps();

            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index('notifiable_id');
            $table->index('read_at');
        });

        // =====================================================
        // TABLES SYSTÈME - Cache & Jobs (Laravel Standard)
        // =====================================================

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
            $table->index('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
            $table->index('expiration');
        });

        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
            $table->index(['queue', 'reserved_at']);
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->text('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // Drop dans l'ordre inverse des dépendances
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('document_lignes');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('depenses');
        Schema::dropIfExists('ventes');
        Schema::dropIfExists('clients');
        Schema::dropIfExists('approvisionnements');
        Schema::dropIfExists('fournisseurs');
        Schema::dropIfExists('pompes');
        Schema::dropIfExists('citernes');
        Schema::dropIfExists('station_produit');
        Schema::dropIfExists('produits');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('stations');
    }
};
