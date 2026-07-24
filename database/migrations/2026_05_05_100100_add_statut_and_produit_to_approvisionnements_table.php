<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            if (!Schema::hasColumn('approvisionnements', 'statut')) {
                $table->string('statut')->default('en_attente')->after('date_approvisionnement');
            }
            if (!Schema::hasColumn('approvisionnements', 'produit_id')) {
                $table->foreignId('produit_id')->nullable()->after('citerne_id')->constrained('produits')->nullOnDelete();
            }
            if (!Schema::hasColumn('approvisionnements', 'prix_unitaire')) {
                $table->decimal('prix_unitaire', 12, 2)->nullable()->after('quantite');
            }
        });

        // Marquer les enregistrements existants comme validés
        \Illuminate\Support\Facades\DB::table('approvisionnements')
            ->whereNull('statut')
            ->orWhere('statut', 'en_attente')
            ->update(['statut' => 'valide']);
    }

    public function down(): void
    {
        Schema::table('approvisionnements', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('approvisionnements', 'statut')) $columns[] = 'statut';
            if (Schema::hasColumn('approvisionnements', 'prix_unitaire')) $columns[] = 'prix_unitaire';
            if (!empty($columns)) $table->dropColumn($columns);
        });
    }
};
