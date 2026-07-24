<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Recalculer l'historique disponible avant de supprimer l'ancien prix global.
        if (
            Schema::hasTable('ventes')
            && Schema::hasTable('approvisionnements')
            && Schema::hasColumn('ventes', 'cout_achat')
            && Schema::hasColumn('ventes', 'benefice')
        ) {
            DB::table('ventes')
                ->whereNotNull('station_id')
                ->whereNotNull('produit_id')
                ->where('type_vente', '!=', 'citerne')
                ->orderBy('id')
                ->chunkById(200, function ($ventes) {
                    foreach ($ventes as $vente) {
                        $prixApprovisionnement = DB::table('approvisionnements')
                            ->where('station_id', $vente->station_id)
                            ->where('produit_id', $vente->produit_id)
                            ->where('statut', 'valide')
                            ->whereNotNull('prix_unitaire')
                            ->whereDate('date_approvisionnement', '<=', $vente->date_vente)
                            ->orderByDesc('date_approvisionnement')
                            ->orderByDesc('id')
                            ->value('prix_unitaire');

                        if ($prixApprovisionnement === null) {
                            continue;
                        }

                        $coutAchat = (float) $vente->quantite * (float) $prixApprovisionnement;
                        DB::table('ventes')->where('id', $vente->id)->update([
                            'cout_achat' => $coutAchat,
                            'benefice' => (float) $vente->prix_total - $coutAchat,
                        ]);
                    }
                });
        }

        if (Schema::hasColumn('produits', 'prix_achat')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->dropColumn('prix_achat');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('produits', 'prix_achat')) {
            Schema::table('produits', function (Blueprint $table) {
                $table->decimal('prix_achat', 12, 2)->nullable()->after('type');
            });
        }
    }
};
