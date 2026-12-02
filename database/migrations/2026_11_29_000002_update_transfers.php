<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Tarifs de l'accueil : on garde uniquement les transferts vers Courchevel, à 300 €.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('transfers')
            ->where(function ($query) {
                $query->where(fn ($q) => $q->where('from_city', 'Aéroport de Nice')->where('to_city', 'Cannes'))
                    ->orWhere(fn ($q) => $q->where('from_city', 'Rome')->where('to_city', 'Florence'));
            })
            ->delete();

        DB::table('transfers')
            ->where('to_city', 'Courchevel')
            ->whereIn('from_city', ['Aéroport de Lyon-Saint-Exupéry', 'Aéroport de Genève'])
            ->update(['price' => 300, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Les trajets supprimés ne sont pas recréés : ils peuvent être rajoutés depuis l'admin.
    }
};
