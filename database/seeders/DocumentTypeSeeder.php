<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'code' => 'ID_CARD',
                'name' => 'ID Card',
                'description' => 'Government-issued identification card',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'code' => 'PASSPORT',
                'name' => 'Passport',
                'description' => 'International travel passport',
                'is_required' => false,
                'is_active' => true,
            ],
            [
                'code' => 'DRV_LIC',
                'name' => "Driver's License",
                'description' => 'Official driving license',
                'is_required' => false,
                'is_active' => true,
            ],
            [
                'code' => 'PROF_CERT',
                'name' => 'Professional Certificate',
                'description' => 'Professional certification or license',
                'is_required' => true,
                'is_active' => true,
            ],
            [
                'code' => 'ACAD_DEG',
                'name' => 'Academic Degree',
                'description' => 'University degree or academic diploma',
                'is_required' => true,
                'is_active' => true,
            ],
        ];

        foreach ($types as $type) {
            DocumentType::firstOrCreate(['code' => $type['code']], $type);
        }
    }
}
