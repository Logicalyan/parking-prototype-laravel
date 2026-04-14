<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Tariff;
use Illuminate\Database\Seeder;

class TariffSeeder extends Seeder
{
    public function run(): void
    {
        $mal     = Location::where('name', 'like', '%Mal Central%')->first();
        $stasiun = Location::where('name', 'like', '%Stasiun%')->first();

        // Mal Central – Mobil
        Tariff::create([
            'location_id'           => $mal->id,
            'name'                  => 'Tarif Mobil Mal Central',
            'vehicle_type'          => 'car',
            'duration_type'         => 'both',
            'first_hour_rate'       => 5000,
            'next_hour_rate'        => 3000,
            'daily_max_rate'        => 50000,
            'grace_period_minutes'  => 15,
            'prepaid_grace_minutes' => 10,
            'valid_from'            => '2024-01-01',
            'valid_until'           => null,
            'is_active'             => true,
        ]);

        // Mal Central – Motor
        Tariff::create([
            'location_id'           => $mal->id,
            'name'                  => 'Tarif Motor Mal Central',
            'vehicle_type'          => 'motorcycle',
            'duration_type'         => 'both',
            'first_hour_rate'       => 2000,
            'next_hour_rate'        => 1000,
            'daily_max_rate'        => 15000,
            'grace_period_minutes'  => 15,
            'prepaid_grace_minutes' => 10,
            'valid_from'            => '2024-01-01',
            'valid_until'           => null,
            'is_active'             => true,
        ]);

        // Stasiun – Semua kendaraan
        Tariff::create([
            'location_id'           => $stasiun->id,
            'name'                  => 'Tarif Umum Stasiun',
            'vehicle_type'          => 'all',
            'duration_type'         => 'both',
            'first_hour_rate'       => 3000,
            'next_hour_rate'        => 2000,
            'daily_max_rate'        => 30000,
            'grace_period_minutes'  => 10,
            'prepaid_grace_minutes' => 10,
            'valid_from'            => '2024-01-01',
            'valid_until'           => null,
            'is_active'             => true,
        ]);
    }
}
