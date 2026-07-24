<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute les dates de départ et d'arrivée aux voyages citerne (table ventes).
     *
     * - date_depart : date de départ du voyage (obligatoire côté formulaire).
     * - date_arrivee : date de retour de la citerne (laissée vide à la création,
     *   renseignée uniquement lorsque la citerne revient du voyage).
     *
     * Compatibilité : la colonne date_vente est conservée. Les anciennes données
     * sont migrées en copiant date_vente vers date_depart.
     */
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            if (!Schema::hasColumn('ventes', 'date_depart')) {
                $table->date('date_depart')->nullable()->after('date_vente');
            }
            if (!Schema::hasColumn('ventes', 'date_arrivee')) {
                $table->date('date_arrivee')->nullable()->after('date_depart');
            }
        });

        // Backfill : copier date_vente vers date_depart pour les enregistrements existants.
        DB::table('ventes')
            ->whereNull('date_depart')
            ->whereNotNull('date_vente')
            ->update(['date_depart' => DB::raw('date_vente')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            if (Schema::hasColumn('ventes', 'date_arrivee')) {
                $table->dropColumn('date_arrivee');
            }
            if (Schema::hasColumn('ventes', 'date_depart')) {
                $table->dropColumn('date_depart');
            }
        });
    }
};
