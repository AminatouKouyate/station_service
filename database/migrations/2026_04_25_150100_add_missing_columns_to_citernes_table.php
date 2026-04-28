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
        Schema::table('citernes', function (Blueprint $table) {
            if (!Schema::hasColumn('citernes', 'produit_id')) {
                $table->foreignId('produit_id')->nullable()->constrained('produits')->nullOnDelete();
            }

            if (!Schema::hasColumn('citernes', 'capacite_max')) {
                $table->decimal('capacite_max', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('citernes', 'stock_actuel')) {
                $table->decimal('stock_actuel', 10, 2)->default(0);
            }

            if (!Schema::hasColumn('citernes', 'plaque_avant')) {
                $table->string('plaque_avant', 100)->nullable();
            }

            if (!Schema::hasColumn('citernes', 'plaque_arriere')) {
                $table->string('plaque_arriere', 100)->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            if (Schema::hasColumn('citernes', 'produit_id')) {
                $table->dropForeign(['produit_id']);
                $table->dropColumn('produit_id');
            }

            if (Schema::hasColumn('citernes', 'capacite_max')) {
                $table->dropColumn('capacite_max');
            }

            if (Schema::hasColumn('citernes', 'stock_actuel')) {
                $table->dropColumn('stock_actuel');
            }

            if (Schema::hasColumn('citernes', 'plaque_avant')) {
                $table->dropColumn('plaque_avant');
            }

            if (Schema::hasColumn('citernes', 'plaque_arriere')) {
                $table->dropColumn('plaque_arriere');
            }
        });
    }
};
