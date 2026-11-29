<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VehicleCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RealDataSeeder extends Seeder
{
    public function run() {

        $categories = [
            'economy' => VehicleCategory::where('name', 'economy')->first(),
            'standard' => VehicleCategory::where('name', 'standard')->first(),
            'business' => VehicleCategory::where('name', 'business')->first(),
            'premium' => VehicleCategory::where('name', 'premium')->first(),
        ];

        if (
            !$categories['economy'] ||
            !$categories['standard'] ||
            !$categories['business'] ||
            !$categories['premium']
        ) {
            $this->command->error('❌ Catégories manquantes');
            return;
        }


        $adminPassword = config('app.admin_password');

        if (! $adminPassword && ! app()->environment('local')) {
            $this->command->error('❌ ADMIN_PASSWORD manquant : compte admin non créé');
            return;
        }

        $user = User::firstOrCreate(
            ['email' => config('app.admin_email')],
            [
                'name' => 'Admin Eco Cars',
                'password' => Hash::make($adminPassword ?: 'password123'),
                'email_verified_at' => now(),
            ]
        );
        $user->forceFill(['is_admin' => true])->save();

        $realCars = [
            [
                'brand' => 'Peugeot',
                'model' => 'Traveller',
                'year' => 2023,
                'seats' => 8,
                'price_per_day' => 400.00,
                'description' => 'Van premium avec chauffeur, spacieux et confortable : idéal pour les familles et les groupes avec bagages et skis.',
                'image' => '/images/vehicles/peugeot-traveller-courchevel.jpg',
                'available' => true,
                'category_id' => $categories['premium']->id,
            ],
            [
                'brand' => 'BMW',
                'model' => 'X5',
                'year' => 2015,
                'seats' => 5,
                'price_per_day' => 320.00,
                'description' => 'SUV premium blanc, spacieux et confortable, parfait pour les routes de montagne.',
                'image' => '/images/vehicles/bmw-x5-courchevel.jpg',
                'available' => true,
                'category_id' => $categories['premium']->id,
            ],
        ];

        foreach ($realCars as $carData) {
            $user->cars()->firstOrCreate(
                ['brand' => $carData['brand'], 'model' => $carData['model']],
                $carData
            );
        }

        $this->command->info('✅ ' . count($realCars) . ' voitures réelles ajoutées !');

    }

}
