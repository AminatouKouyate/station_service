<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les champs de suivi du bénéfice à la table ventes et citernes.
     */
    public function up(): void
    {
        // Ajouter les champs de coût et bénéfice à la table ventes
        if (!Schema::hasColumn('ventes', 'cout_achat')) {
            Schema::table('ventes', function (Blueprint $table) {
                $table->decimal('cout_achat', 12, 2)->nullable()->after('prix_unitaire');
                $table->decimal('benefice', 12, 2)->nullable()->after('cout_achat');
            });
        }

        // Ajouter le prix unitaire d'achat à la table citernes
        if (!Schema::hasColumn('citernes', 'prix_achat_unitaire')) {
            Schema::table('citernes', function (Blueprint $table) {
                $table->decimal('prix_achat_unitaire', 12, 2)->nullable()->after('stock_actuel');
            });
        }

        // Ajouter le prix unitaire d'achat à la table approvisionnements (déjà existant via prix_unitaire)
        // Les dépenses restent liées via citerne_id
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['cout_achat', 'benefice']);
        });

        Schema::table('citernes', function (Blueprint $table) {
            $table->dropColumn('prix_achat_unitaire');
        });
    }
};
