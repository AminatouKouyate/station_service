<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =====================================================
        // VENTES (filtres fréquents par station + date)
        // =====================================================
        Schema::table('ventes', function (Blueprint $table) {
            // Index composite : station_id + date_vente
            $table->index(['station_id', 'date_vente'], 'idx_ventes_station_date');

            // Index date_vente seul (dashboards "toutes stations" possibles)
            $table->index(['date_vente'], 'idx_ventes_date');
        });

        // =====================================================
        // DEPENSES (filtres fréquents par station + date)
        // =====================================================
        Schema::table('depenses', function (Blueprint $table) {
            $table->index(['station_id', 'date_depense'], 'idx_depenses_station_date');
            $table->index(['date_depense'], 'idx_depenses_date');
        });

        // =====================================================
        // APPROVISIONNEMENTS (filtres fréquents par station + date)
        // =====================================================
        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->index(['station_id', 'date_approvisionnement'], 'idx_appros_station_date');
            $table->index(['date_approvisionnement'], 'idx_appros_date');
        });

        // =====================================================
        // STOCK PAR STATION/PRODUIT (consultations stock par station)
        // =====================================================
        Schema::table('station_produit', function (Blueprint $table) {
            // La contrainte unique (station_id, produit_id) aide déjà,
            // mais on ajoute un index "station_id seul" pour les listes.
            $table->index(['station_id'], 'idx_station_produit_station');
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropIndex('idx_ventes_station_date');
            $table->dropIndex('idx_ventes_date');
        });

        Schema::table('depenses', function (Blueprint $table) {
            $table->dropIndex('idx_depenses_station_date');
            $table->dropIndex('idx_depenses_date');
        });

        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->dropIndex('idx_appros_station_date');
            $table->dropIndex('idx_appros_date');
        });

        Schema::table('station_produit', function (Blueprint $table) {
            $table->dropIndex('idx_station_produit_station');
        });
    }
};
