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
        if (!Schema::hasColumn('documents', 'montant_paye')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->decimal('montant_paye', 15, 2)->nullable()->default(0)->after('montant_total');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documents', 'montant_paye')) {
            Schema::table('documents', function (Blueprint $table) {
                $table->dropColumn('montant_paye');
            });
        }
    }
};
