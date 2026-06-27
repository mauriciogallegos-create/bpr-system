<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['code' => 'HR', 'name' => 'Human Resources', 'description' => 'Manages employee relations, recruitment, and personnel matters'],
            ['code' => 'IT', 'name' => 'IT/Systems', 'description' => 'Information technology and systems administration'],
            ['code' => 'FIN', 'name' => 'Finance', 'description' => 'Financial planning, analysis, and management'],
            ['code' => 'ACC', 'name' => 'Accounting', 'description' => 'Financial record keeping, payroll, and tax compliance'],
            ['code' => 'MKT', 'name' => 'Marketing', 'description' => 'Brand management, advertising, and market research'],
            ['code' => 'SAL', 'name' => 'Sales', 'description' => 'Revenue generation and client acquisition'],
            ['code' => 'OPS', 'name' => 'Operations', 'description' => 'Day-to-day business operations and process management'],
            ['code' => 'LOG', 'name' => 'Logistics', 'description' => 'Supply chain, inventory, and distribution management'],
            ['code' => 'LEG', 'name' => 'Legal', 'description' => 'Legal compliance, contracts, and corporate law'],
            ['code' => 'CS', 'name' => 'Customer Service', 'description' => 'Customer support and client relations'],
            ['code' => 'R&D', 'name' => 'Research & Development', 'description' => 'Product innovation and research initiatives'],
            ['code' => 'QA', 'name' => 'Quality Assurance', 'description' => 'Quality control and process improvement'],
            ['code' => 'PROD', 'name' => 'Production', 'description' => 'Manufacturing and production operations'],
            ['code' => 'PUR', 'name' => 'Purchasing', 'description' => 'Procurement and vendor management'],
            ['code' => 'MNT', 'name' => 'Maintenance', 'description' => 'Facility and equipment maintenance'],
            ['code' => 'SEC', 'name' => 'Security', 'description' => 'Corporate security and safety'],
            ['code' => 'ADM', 'name' => 'Administration', 'description' => 'General administrative support'],
            ['code' => 'MED', 'name' => 'Medical', 'description' => 'Occupational health and medical services'],
            ['code' => 'TRN', 'name' => 'Training', 'description' => 'Employee training and development programs'],
            ['code' => 'COM', 'name' => 'Communications', 'description' => 'Internal and external communications'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['code' => $dept['code']], $dept);
        }
    }
}
