<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // depenses : renommer "date" en "date_depense"
        Schema::table('depenses', function (Blueprint $table) {
            $table->renameColumn('date', 'date_depense');
        });

        // citernes : renommer "capacite_max" en "capacite"
        Schema::table('citernes', function (Blueprint $table) {
            $table->renameColumn('capacite_max', 'capacite');
        });

        // approvisionnements : renommer "montant" en "prix_total", "date_livraison" en "date_approvisionnement"
        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->renameColumn('montant', 'prix_total');
        });

        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->renameColumn('date_livraison', 'date_approvisionnement');
        });
    }

    public function down(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->renameColumn('date_approvisionnement', 'date_livraison');
        });

        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->renameColumn('prix_total', 'montant');
        });

        Schema::table('citernes', function (Blueprint $table) {
            $table->renameColumn('capacite', 'capacite_max');
        });

        Schema::table('depenses', function (Blueprint $table) {
            $table->renameColumn('date_depense', 'date');
        });
    }
};
