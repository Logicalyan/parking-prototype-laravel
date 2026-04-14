<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            [
                'email'        => 'andi@email.com',
                'member_code'  => 'MBR-00001',
                'vehicle_plate'=> 'B 1234 ABC',
                'vehicle_type' => 'car',
                'vehicle_brand'=> 'Toyota',
                'vehicle_color'=> 'Hitam',
                'balance'      => 100000,
            ],
            [
                'email'        => 'rina@email.com',
                'member_code'  => 'MBR-00002',
                'vehicle_plate'=> 'B 5678 XYZ',
                'vehicle_type' => 'motorcycle',
                'vehicle_brand'=> 'Honda',
                'vehicle_color'=> 'Merah',
                'balance'      => 50000,
            ],
            [
                'email'        => 'hendra@email.com',
                'member_code'  => 'MBR-00003',
                'vehicle_plate'=> 'F 4321 DEF',
                'vehicle_type' => 'car',
                'vehicle_brand'=> 'Mitsubishi',
                'vehicle_color'=> 'Putih',
                'balance'      => 75000,
            ],
        ];

        foreach ($members as $data) {
            $user = User::where('email', $data['email'])->first();
            if (!$user) continue;

            Member::create([
                'user_id'            => $user->id,
                'member_code'        => $data['member_code'],
                'vehicle_plate'      => strtoupper($data['vehicle_plate']),
                'vehicle_type'       => $data['vehicle_type'],
                'vehicle_brand'      => $data['vehicle_brand'],
                'vehicle_color'      => $data['vehicle_color'],
                'balance'            => $data['balance'],
                'membership_expires' => now()->addYear(),
                'is_active'          => true,
            ]);
        }
    }
}
