<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'code' => 'HQ',
                'name' => 'Main Headquarters',
                'address' => 'Av. Principal 1234, Torre BPR, Piso 15, Ciudad de México',
                'phone' => '+52 55 1234 5678',
                'email' => 'hq@bpr.com',
                'is_active' => true,
            ],
            [
                'code' => 'NTH',
                'name' => 'North Branch',
                'address' => 'Blvd. Norte 567, Col. Industrial, Monterrey, NL',
                'phone' => '+52 81 9876 5432',
                'email' => 'norte@bpr.com',
                'is_active' => true,
            ],
            [
                'code' => 'STH',
                'name' => 'South Branch',
                'address' => 'Calle Sur 890, Zona Centro, Mérida, Yucatán',
                'phone' => '+52 999 345 6789',
                'email' => 'sur@bpr.com',
                'is_active' => true,
            ],
            [
                'code' => 'EST',
                'name' => 'East Branch',
                'address' => 'Av. Oriente 234, Col. Del Valle, Cancún, QR',
                'phone' => '+52 998 765 4321',
                'email' => 'este@bpr.com',
                'is_active' => true,
            ],
            [
                'code' => 'WST',
                'name' => 'West Branch',
                'address' => 'Poniente 5678, Col. Moderna, Guadalajara, Jal',
                'phone' => '+52 33 2468 1357',
                'email' => 'oeste@bpr.com',
                'is_active' => true,
            ],
        ];

        foreach ($branches as $branch) {
            Branch::firstOrCreate(['code' => $branch['code']], $branch);
        }
    }
}
