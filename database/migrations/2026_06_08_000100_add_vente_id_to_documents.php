<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute une liaison vente_id à la table documents pour traçabilité.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('documents', 'vente_id')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->foreignId('vente_id')->nullable()->constrained('ventes')->nullOnDelete()->after('client_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Vente::class);
        });
    }
};
