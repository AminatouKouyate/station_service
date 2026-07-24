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
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('type', ['detaillant', 'grossiste'])->default('detaillant');
        });

        Schema::table('ventes', function (Blueprint $table) {
            $table->enum('type_vente', ['pompe', 'citerne'])->default('pompe');
            $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['citerne_id']);
            $table->dropColumn('citerne_id');
            $table->dropColumn('type_vente');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};
