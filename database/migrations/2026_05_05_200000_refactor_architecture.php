<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ajouter station_id à la table ventes
        if (!Schema::hasColumn('ventes', 'station_id')) {
            Schema::table('ventes', function (Blueprint $table) {
                $table->foreignId('station_id')->nullable()->after('id')->constrained('stations')->nullOnDelete();
            });
        }

        // Remplir station_id à partir de la pompe pour les ventes existantes
        DB::statement("
            UPDATE ventes SET station_id = (
                SELECT station_id FROM pompes WHERE pompes.id = ventes.pompe_id
            ) WHERE pompe_id IS NOT NULL AND station_id IS NULL
        ");

        // Rendre pompe_id nullable dans ventes (si ce n'est pas déjà le cas)
        // On ne peut pas facilement modifier la nullabilité d'une colonne dans toutes les BDD, on passe si déjà nullable
    }

    public function down(): void
    {
        if (Schema::hasColumn('ventes', 'station_id')) {
            Schema::table('ventes', function (Blueprint $table) {
                $table->dropForeign(['station_id']);
                $table->dropColumn('station_id');
            });
        }
    }
};
