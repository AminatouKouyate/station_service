<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->foreignId('citerne_id')->nullable()->after('station_id')->constrained()->nullOnDelete();
        });

        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->boolean('est_import')->default(false)->after('date_approvisionnement');
        });
    }

    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->dropForeign(['citerne_id']);
            $table->dropColumn('citerne_id');
        });

        Schema::table('approvisionnements', function (Blueprint $table) {
            $table->dropColumn('est_import');
        });
    }
};
