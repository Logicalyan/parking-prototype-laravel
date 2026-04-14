<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Super Admin',
            'email'     => 'admin@parkir.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'phone'     => '081200000001',
            'is_active' => true,
        ]);

        // Operators
        $operators = [
            ['name' => 'Budi Santoso',   'email' => 'budi@parkir.com',   'phone' => '081200000002'],
            ['name' => 'Siti Rahayu',    'email' => 'siti@parkir.com',    'phone' => '081200000003'],
            ['name' => 'Agus Wijaya',    'email' => 'agus@parkir.com',    'phone' => '081200000004'],
            ['name' => 'Dewi Lestari',   'email' => 'dewi@parkir.com',    'phone' => '081200000005'],
        ];

        foreach ($operators as $op) {
            User::create(array_merge($op, [
                'password'  => Hash::make('password'),
                'role'      => 'operator',
                'is_active' => true,
            ]));
        }

        // Members
        $members = [
            ['name' => 'Andi Firmansyah', 'email' => 'andi@email.com',  'phone' => '081300000001'],
            ['name' => 'Rina Kusuma',      'email' => 'rina@email.com',  'phone' => '081300000002'],
            ['name' => 'Hendra Putra',     'email' => 'hendra@email.com','phone' => '081300000003'],
        ];

        foreach ($members as $m) {
            User::create(array_merge($m, [
                'password'  => Hash::make('password'),
                'role'      => 'member',
                'is_active' => true,
            ]));
        }
    }
}
