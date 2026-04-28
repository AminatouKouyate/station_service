<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->decimal('index_depart', 12, 2)->nullable()->after('quantite');
            $table->decimal('index_arrivee', 12, 2)->nullable()->after('index_depart');
        });
    }

    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropColumn(['index_depart', 'index_arrivee']);
        });
    }
};
