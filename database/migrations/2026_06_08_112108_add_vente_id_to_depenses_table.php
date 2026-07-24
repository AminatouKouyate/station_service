<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('depenses', 'vente_id')) {
            Schema::table('depenses', function (Blueprint $table) {
                $table->foreignId('vente_id')->nullable()->constrained('ventes')->nullOnDelete()->after('citerne_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            if (Schema::hasColumn('depenses', 'vente_id')) {
                $table->dropForeignIdFor(\App\Models\Vente::class);
            }
        });
    }
};
