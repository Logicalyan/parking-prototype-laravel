<?php

namespace Database\Seeders;

use App\Models\Gate;
use App\Models\OperatorGate;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperatorGateSeeder extends Seeder
{
    public function run(): void
    {
        $operators = User::where('role', 'operator')->get();
        $gates     = Gate::all();

        if ($operators->isEmpty() || $gates->isEmpty()) return;

        // Assign today
        $assignments = [
            ['operator' => 'budi@parkir.com',  'gate_code' => 'MAL-IN-01',  'shift' => ['08:00', '16:00']],
            ['operator' => 'siti@parkir.com',   'gate_code' => 'MAL-IN-02',  'shift' => ['08:00', '16:00']],
            ['operator' => 'agus@parkir.com',   'gate_code' => 'MAL-OUT-01', 'shift' => ['08:00', '16:00']],
            ['operator' => 'dewi@parkir.com',   'gate_code' => 'MAL-OUT-02', 'shift' => ['08:00', '16:00']],
        ];

        foreach ($assignments as $a) {
            $user = User::where('email', $a['operator'])->first();
            $gate = Gate::where('code', $a['gate_code'])->first();

            if (!$user || !$gate) continue;

            OperatorGate::updateOrCreate(
                ['user_id' => $user->id, 'gate_id' => $gate->id, 'assigned_date' => today()],
                [
                    'shift_start' => $a['shift'][0],
                    'shift_end'   => $a['shift'][1],
                    'is_active'   => true,
                ]
            );
        }
    }
}
