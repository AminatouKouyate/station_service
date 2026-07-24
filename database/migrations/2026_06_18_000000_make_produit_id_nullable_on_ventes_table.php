<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rend produit_id nullable : un voyage citerne n'est plus rattaché à un produit.
     */
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->foreignId('produit_id')->nullable()->change();
            $table->foreign('produit_id')->references('id')->on('produits')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['produit_id']);
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->foreignId('produit_id')->nullable(false)->change();
            $table->foreign('produit_id')->references('id')->on('produits')->cascadeOnDelete();
        });
    }
};
