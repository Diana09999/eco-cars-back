<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Remplace les véhicules de démonstration par la vraie flotte :
// - Hyundai Ioniq -> Peugeot Traveller
// - BMW "Model 3" -> BMW X5 2015 blanche
// - Audi e-tron GT retirée (seulement si aucune réservation ne la concerne)
return new class extends Migration
{
    public function up(): void
    {
        DB::table('cars')
            ->where('brand', 'Audi')
            ->where('model', 'e-tron GT')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('reservations')
                    ->whereColumn('reservations.car_id', 'cars.id');
            })
            ->delete();

        DB::table('cars')
            ->where('brand', 'Hyundai')
            ->where('model', 'Ioniq')
            ->update([
                'brand' => 'Peugeot',
                'model' => 'Traveller',
                'price_per_day' => 400,
                'description' => 'Van premium avec chauffeur, spacieux et confortable : idéal pour les familles et les groupes avec bagages et skis.',
                'image' => '/images/vehicles/peugeot-traveller-courchevel.jpg',
                'updated_at' => now(),
            ]);

        DB::table('cars')
            ->where('brand', 'BMW')
            ->where('model', 'Model 3')
            ->update([
                'model' => 'X5',
                'year' => 2015,
                'price_per_day' => 320,
                'description' => 'SUV premium blanc, spacieux et confortable, parfait pour les routes de montagne.',
                'image' => '/images/vehicles/bmw-x5-courchevel.jpg',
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

        DB::table('cars')
            ->where('brand', 'BMW')
            ->where('model', 'X5')
            ->update([
                'model' => 'Model 3',
                'year' => 2019,
                'price_per_day' => 420,
                'description' => 'Confort avec 5 places',
                'image' => 'https://www.largus.fr/images/images/2019-bmw-x5-hyrbide-45e-iperformance-blanc-10.jpg',
                'updated_at' => now(),
            ]);
    }
};
