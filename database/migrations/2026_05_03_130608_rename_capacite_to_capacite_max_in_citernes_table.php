<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            if (Schema::hasColumn('citernes', 'capacite') && !Schema::hasColumn('citernes', 'capacite_max')) {
                $table->renameColumn('capacite', 'capacite_max');
            }
        });
    }

    public function down(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            if (Schema::hasColumn('citernes', 'capacite_max') && !Schema::hasColumn('citernes', 'capacite')) {
                $table->renameColumn('capacite_max', 'capacite');
            }
        });
    }
};
