<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Nombre de places passagers de chaque véhicule.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->unsignedTinyInteger('seats')->nullable()->after('year');
        });

        DB::table('cars')->where('brand', 'Peugeot')->where('model', 'Traveller')->update(['seats' => 8]);
        DB::table('cars')->where('brand', 'BMW')->where('model', 'X5')->update(['seats' => 5]);
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->dropColumn('seats');
        });
    }
};
