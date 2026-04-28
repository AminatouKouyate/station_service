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
            $table->string('plaque_avant', 100)->nullable();
            $table->string('plaque_arriere', 100)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            $table->dropColumn(['plaque_avant', 'plaque_arriere']);
        });
    }
};
