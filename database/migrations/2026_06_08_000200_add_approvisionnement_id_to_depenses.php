<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ajoute approvisionnement_id à la table depenses pour tracer les dépenses par voyage.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('depenses', 'approvisionnement_id')) {
            Schema::table('depenses', function (Blueprint $table) {
                $table->foreignId('approvisionnement_id')->nullable()->constrained('approvisionnements')->nullOnDelete()->after('citerne_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Approvisionnement::class);
        });
    }
};
