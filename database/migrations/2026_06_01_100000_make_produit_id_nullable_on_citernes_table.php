<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            $table->foreignId('produit_id')->nullable()->change();
        });

        DB::table('citernes')->where('stock_actuel', 0)->update(['produit_id' => null]);
    }

    public function down(): void
    {
        Schema::table('citernes', function (Blueprint $table) {
            $table->foreignId('produit_id')->nullable(false)->change();
        });
    }
};
