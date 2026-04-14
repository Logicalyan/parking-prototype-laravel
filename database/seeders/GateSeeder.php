<?php

namespace Database\Seeders;

use App\Models\Gate;
use App\Models\Location;
use Illuminate\Database\Seeder;

class GateSeeder extends Seeder
{
    public function run(): void
    {
        $mal    = Location::where('name', 'like', '%Mal Central%')->first();
        $stasiun = Location::where('name', 'like', '%Stasiun%')->first();

        // Mal Central gates
        Gate::insert([
            [
                'location_id' => $mal->id,
                'name'        => 'Gate Masuk 1',
                'code'        => 'MAL-IN-01',
                'type'        => 'entry',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'location_id' => $mal->id,
                'name'        => 'Gate Masuk 2',
                'code'        => 'MAL-IN-02',
                'type'        => 'entry',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'location_id' => $mal->id,
                'name'        => 'Gate Keluar 1',
                'code'        => 'MAL-OUT-01',
                'type'        => 'exit',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'location_id' => $mal->id,
                'name'        => 'Gate Keluar 2',
                'code'        => 'MAL-OUT-02',
                'type'        => 'exit',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);

        // Stasiun gates
        Gate::insert([
            [
                'location_id' => $stasiun->id,
                'name'        => 'Gate Utama Masuk',
                'code'        => 'STA-IN-01',
                'type'        => 'entry',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'location_id' => $stasiun->id,
                'name'        => 'Gate Utama Keluar',
                'code'        => 'STA-OUT-01',
                'type'        => 'exit',
                'is_active'   => true,
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
