<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            if (!Schema::hasColumn('approvisionnements', 'fournisseur_id')) {
                $table->unsignedBigInteger('fournisseur_id')->nullable();
            }

            if (!Schema::hasColumn('approvisionnements', 'citerne_id')) {
                $table->unsignedBigInteger('citerne_id')->nullable();
            }

            if (!Schema::hasColumn('approvisionnements', 'produit_id')) {
                $table->unsignedBigInteger('produit_id')->nullable();
            }

            if (!Schema::hasColumn('approvisionnements', 'quantite')) {
                $table->decimal('quantite', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('approvisionnements', 'prix_unitaire')) {
                $table->decimal('prix_unitaire', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('approvisionnements', 'montant')) {
                $table->decimal('montant', 14, 2)->default(0);
            }

            if (!Schema::hasColumn('approvisionnements', 'date_livraison')) {
                $table->date('date_livraison')->nullable();
            }

            if (!Schema::hasColumn('approvisionnements', 'reference')) {
                $table->string('reference', 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            if (Schema::hasColumn('approvisionnements', 'fournisseur_id')) {
                $table->dropColumn('fournisseur_id');
            }
            if (Schema::hasColumn('approvisionnements', 'citerne_id')) {
                $table->dropColumn('citerne_id');
            }
            if (Schema::hasColumn('approvisionnements', 'produit_id')) {
                $table->dropColumn('produit_id');
            }
            if (Schema::hasColumn('approvisionnements', 'quantite')) {
                $table->dropColumn('quantite');
            }
            if (Schema::hasColumn('approvisionnements', 'prix_unitaire')) {
                $table->dropColumn('prix_unitaire');
            }
            if (Schema::hasColumn('approvisionnements', 'montant')) {
                $table->dropColumn('montant');
            }
            if (Schema::hasColumn('approvisionnements', 'date_livraison')) {
                $table->dropColumn('date_livraison');
            }
            if (Schema::hasColumn('approvisionnements', 'reference')) {
                $table->dropColumn('reference');
            }
        });
    }
};
