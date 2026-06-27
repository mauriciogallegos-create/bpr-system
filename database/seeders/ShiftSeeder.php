<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            [
                'code' => 'MORN',
                'name' => 'Morning',
                'start_time' => '06:00:00',
                'end_time' => '14:00:00',
                'tolerance_minutes' => 15,
                'description' => 'Morning shift from 6:00 AM to 2:00 PM',
                'is_active' => true,
            ],
            [
                'code' => 'AFTN',
                'name' => 'Afternoon',
                'start_time' => '14:00:00',
                'end_time' => '22:00:00',
                'tolerance_minutes' => 15,
                'description' => 'Afternoon shift from 2:00 PM to 10:00 PM',
                'is_active' => true,
            ],
            [
                'code' => 'NGHT',
                'name' => 'Night',
                'start_time' => '22:00:00',
                'end_time' => '06:00:00',
                'tolerance_minutes' => 10,
                'description' => 'Night shift from 10:00 PM to 6:00 AM',
                'is_active' => true,
            ],
        ];

        foreach ($shifts as $shift) {
            Shift::firstOrCreate(['code' => $shift['code']], $shift);
        }
    }
}
