<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Remplace la Hyundai Ioniq de démonstration par le Peugeot Traveller réellement utilisé.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('cars')
            ->where('brand', 'Hyundai')
            ->where('model', 'Ioniq')
            ->update([
                'brand' => 'Peugeot',
                'model' => 'Traveller',
                'price_per_day' => 400,
                'description' => 'Van premium avec chauffeur, spacieux et confortable : idéal pour les familles et les groupes avec bagages et skis.',
                'image' => '/images/vehicles/peugeot-traveller-courchevel-hotel.jpg',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('cars')
            ->where('brand', 'Peugeot')
            ->where('model', 'Traveller')
            ->update([
                'brand' => 'Hyundai',
                'model' => 'Ioniq',
                'price_per_day' => 320,
                'description' => 'Voiture Hybride',
                'image' => 'https://www.automobile-propre.com/wp-content/uploads/2022/06/pour-2019-la-familiale-electrique-de-hyundai-gagne-un-petit-restylage-photo-hyundai-1573749616-1200x675.jpeg',
                'updated_at' => now(),
            ]);
    }
};
