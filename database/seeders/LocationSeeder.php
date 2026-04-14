<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\ParkingSlot;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $location = Location::create([
            'name'           => 'Parkir Mal Central',
            'address'        => 'Jl. Sudirman No. 1, Jakarta Pusat',
            'city'           => 'Jakarta',
            'phone'          => '02112345678',
            'total_capacity' => 200,
            'is_active'      => true,
        ]);

        $zones = [
            ['code' => 'A', 'name' => 'Zona A - Lantai 1', 'capacity' => 60,  'vehicle_type' => 'car'],
            ['code' => 'B', 'name' => 'Zona B - Lantai 2', 'capacity' => 60,  'vehicle_type' => 'car'],
            ['code' => 'M', 'name' => 'Zona Motor',         'capacity' => 80,  'vehicle_type' => 'motorcycle'],
        ];

        foreach ($zones as $zoneData) {
            $vehicleType = $zoneData['vehicle_type'];
            unset($zoneData['vehicle_type']);

            $zone = Zone::create(array_merge($zoneData, [
                'location_id' => $location->id,
                'is_active'   => true,
            ]));

            // Generate slots
            $slots = [];
            $now   = now();
            for ($i = 1; $i <= $zone->capacity; $i++) {
                $slots[] = [
                    'zone_id'      => $zone->id,
                    'slot_number'  => $zone->code . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'vehicle_type' => $vehicleType,
                    'status'       => 'available',
                    'is_active'    => true,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
            ParkingSlot::insert($slots);
        }

        // Second location
        $location2 = Location::create([
            'name'           => 'Parkir Stasiun Kota',
            'address'        => 'Jl. Stasiun Kota No. 2, Jakarta Barat',
            'city'           => 'Jakarta',
            'phone'          => '02112345679',
            'total_capacity' => 100,
            'is_active'      => true,
        ]);

        $zone2 = Zone::create([
            'location_id' => $location2->id,
            'name'        => 'Zona Utama',
            'code'        => 'U',
            'capacity'    => 50,
            'is_active'   => true,
        ]);

        $slots2 = [];
        $now    = now();
        for ($i = 1; $i <= 50; $i++) {
            $slots2[] = [
                'zone_id'      => $zone2->id,
                'slot_number'  => 'U-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'vehicle_type' => 'all',
                'status'       => 'available',
                'is_active'    => true,
                'created_at'   => $now,
                'updated_at'   => $now,
            ];
        }
        ParkingSlot::insert($slots2);
    }
}
