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
        Schema::table('fournisseurs', function (Blueprint $table) {
            if (!Schema::hasColumn('fournisseurs', 'nom')) {
                $table->string('nom')->nullable();
            }

            if (!Schema::hasColumn('fournisseurs', 'contact')) {
                $table->string('contact')->nullable();
            }

            if (!Schema::hasColumn('fournisseurs', 'telephone')) {
                $table->string('telephone')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fournisseurs', function (Blueprint $table) {
            if (Schema::hasColumn('fournisseurs', 'nom')) {
                $table->dropColumn('nom');
            }
            if (Schema::hasColumn('fournisseurs', 'contact')) {
                $table->dropColumn('contact');
            }
            if (Schema::hasColumn('fournisseurs', 'telephone')) {
                $table->dropColumn('telephone');
            }
        });
    }
};
