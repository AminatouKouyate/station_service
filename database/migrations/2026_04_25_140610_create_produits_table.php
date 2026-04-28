<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->decimal('prix_achat', 10, 2);
            $table->decimal('prix_vente', 10, 2);
            $table->decimal('stock', 10, 2)->default(0);
            $table->string('unite')->default('litre');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Fix pour colonne type manquante
        Schema::table('produits', function (Blueprint $table) {
            if (!Schema::hasColumn('produits', 'type')) {
                $table->string('type')->after('nom');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
