<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->string('category')->nullable()->after('id');
            $table->text('description')->nullable()->after('category');
            $table->decimal('montant', 14, 2)->nullable()->after('description');
            $table->date('date')->nullable()->after('montant');
        });
    }

    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            $table->dropColumn(['category', 'description', 'montant', 'date']);
        });
    }
};
