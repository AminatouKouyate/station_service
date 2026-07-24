<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->renameColumn('montant', 'prix_total');
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->date('date_vente')->nullable()->after('prix_total');
        });

        // Remplir date_vente à partir de created_at pour les lignes existantes
        DB::table('ventes')->whereNull('date_vente')->update([
            'date_vente' => DB::raw('DATE(created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn('date_vente');
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->renameColumn('prix_total', 'montant');
        });
    }
};
