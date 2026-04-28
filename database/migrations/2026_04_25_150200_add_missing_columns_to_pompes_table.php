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
        Schema::table('pompes', function (Blueprint $table) {
            if (!Schema::hasColumn('pompes', 'citerne_id')) {
                $table->foreignId('citerne_id')->nullable()->constrained('citernes')->nullOnDelete();
            }

            if (!Schema::hasColumn('pompes', 'nom')) {
                $table->string('nom', 100)->nullable();
            }

            if (!Schema::hasColumn('pompes', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pompes', function (Blueprint $table) {
            if (Schema::hasColumn('pompes', 'citerne_id')) {
                $table->dropForeign(['citerne_id']);
                $table->dropColumn('citerne_id');
            }

            if (Schema::hasColumn('pompes', 'nom')) {
                $table->dropColumn('nom');
            }

            if (Schema::hasColumn('pompes', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
