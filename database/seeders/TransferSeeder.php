<?php

namespace Database\Seeders;

use App\Models\Transfer;
use Illuminate\Database\Seeder;

class TransferSeeder extends Seeder
{
    public function run(): void
    {
        $transfers = [
            [
                'from_city' => 'Aéroport de Lyon-Saint-Exupéry',
                'to_city' => 'Courchevel',
                'price' => 300,
                'description' => 'Transfert privé avec chauffeur',
            ],
            [
                'from_city' => 'Aéroport de Genève',
                'to_city' => 'Courchevel',
                'price' => 300,
                'description' => 'Transfert montagne premium',
            ],
        ];

        foreach ($transfers as $transfer) {
            Transfer::firstOrCreate(
                ['from_city' => $transfer['from_city'], 'to_city' => $transfer['to_city']],
                $transfer
            );
        }
    }
}
