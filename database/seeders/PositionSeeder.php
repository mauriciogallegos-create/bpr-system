<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $deptMap = Department::pluck('id', 'code')->toArray();

        $positions = [
            // HR (code: HR)
            ['code' => 'HRC', 'name' => 'HR Coordinator', 'department_code' => 'HR', 'salary_min' => 18000, 'salary_max' => 28000],
            ['code' => 'HRS', 'name' => 'HR Specialist', 'department_code' => 'HR', 'salary_min' => 22000, 'salary_max' => 35000],
            ['code' => 'HRM', 'name' => 'HR Manager', 'department_code' => 'HR', 'salary_min' => 35000, 'salary_max' => 55000],
            // IT (code: IT)
            ['code' => 'JSE', 'name' => 'Junior Software Engineer', 'department_code' => 'IT', 'salary_min' => 20000, 'salary_max' => 35000],
            ['code' => 'SSE', 'name' => 'Senior Software Engineer', 'department_code' => 'IT', 'salary_min' => 35000, 'salary_max' => 55000],
            ['code' => 'ITM', 'name' => 'IT Manager', 'department_code' => 'IT', 'salary_min' => 45000, 'salary_max' => 70000],
            ['code' => 'SAD', 'name' => 'Systems Administrator', 'department_code' => 'IT', 'salary_min' => 25000, 'salary_max' => 40000],
            // Finance (code: FIN)
            ['code' => 'FAN', 'name' => 'Financial Analyst', 'department_code' => 'FIN', 'salary_min' => 25000, 'salary_max' => 40000],
            ['code' => 'FINM', 'name' => 'Finance Manager', 'department_code' => 'FIN', 'salary_min' => 40000, 'salary_max' => 65000],
            ['code' => 'CFO', 'name' => 'VP of Finance', 'department_code' => 'FIN', 'salary_min' => 70000, 'salary_max' => 100000],
            // Accounting (code: ACC)
            ['code' => 'ACC', 'name' => 'Accountant', 'department_code' => 'ACC', 'salary_min' => 20000, 'salary_max' => 35000],
            ['code' => 'SRACC', 'name' => 'Senior Accountant', 'department_code' => 'ACC', 'salary_min' => 30000, 'salary_max' => 50000],
            // Marketing (code: MKT)
            ['code' => 'MKS', 'name' => 'Marketing Specialist', 'department_code' => 'MKT', 'salary_min' => 20000, 'salary_max' => 35000],
            ['code' => 'MKM', 'name' => 'Marketing Manager', 'department_code' => 'MKT', 'salary_min' => 35000, 'salary_max' => 55000],
            // Sales (code: SAL)
            ['code' => 'SALR', 'name' => 'Sales Representative', 'department_code' => 'SAL', 'salary_min' => 18000, 'salary_max' => 30000],
            ['code' => 'SLSM', 'name' => 'Sales Manager', 'department_code' => 'SAL', 'salary_min' => 35000, 'salary_max' => 55000],
            ['code' => 'SLSD', 'name' => 'Sales Director', 'department_code' => 'SAL', 'salary_min' => 55000, 'salary_max' => 85000],
            // Operations (code: OPS)
            ['code' => 'OPSM', 'name' => 'Operations Manager', 'department_code' => 'OPS', 'salary_min' => 35000, 'salary_max' => 55000],
            ['code' => 'OPSA', 'name' => 'Operations Analyst', 'department_code' => 'OPS', 'salary_min' => 22000, 'salary_max' => 35000],
            // Logistics (code: LOG)
            ['code' => 'LOGC', 'name' => 'Logistics Coordinator', 'department_code' => 'LOG', 'salary_min' => 20000, 'salary_max' => 32000],
            ['code' => 'LOGM', 'name' => 'Logistics Manager', 'department_code' => 'LOG', 'salary_min' => 35000, 'salary_max' => 55000],
            // Legal (code: LEG)
            ['code' => 'LEGC', 'name' => 'Legal Counsel', 'department_code' => 'LEG', 'salary_min' => 40000, 'salary_max' => 65000],
            // Customer Service (code: CS)
            ['code' => 'CSR', 'name' => 'Customer Service Representative', 'department_code' => 'CS', 'salary_min' => 15000, 'salary_max' => 25000],
            ['code' => 'CSM', 'name' => 'Customer Service Manager', 'department_code' => 'CS', 'salary_min' => 28000, 'salary_max' => 45000],
            // R&D (code: R&D)
            ['code' => 'RDS', 'name' => 'R&D Specialist', 'department_code' => 'R&D', 'salary_min' => 30000, 'salary_max' => 50000],
            // QA (code: QA)
            ['code' => 'QAA', 'name' => 'QA Analyst', 'department_code' => 'QA', 'salary_min' => 20000, 'salary_max' => 35000],
            // Production (code: PROD)
            ['code' => 'PRODM', 'name' => 'Production Manager', 'department_code' => 'PROD', 'salary_min' => 30000, 'salary_max' => 50000],
            // Administration (code: ADM)
            ['code' => 'ADMA', 'name' => 'Administrative Assistant', 'department_code' => 'ADM', 'salary_min' => 15000, 'salary_max' => 25000],
            ['code' => 'ADMM', 'name' => 'Administration Manager', 'department_code' => 'ADM', 'salary_min' => 28000, 'salary_max' => 45000],
            // Training (code: TRN)
            ['code' => 'TRNS', 'name' => 'Training Specialist', 'department_code' => 'TRN', 'salary_min' => 22000, 'salary_max' => 35000],
        ];

        foreach ($positions as $pos) {
            $deptId = $deptMap[$pos['department_code']] ?? null;
            Position::firstOrCreate(['code' => $pos['code']], [
                'name' => $pos['name'],
                'department_id' => $deptId,
                'salary_min' => $pos['salary_min'],
                'salary_max' => $pos['salary_max'],
                'description' => $pos['name'] . ' position in the ' . ($pos['department_code'] ?? 'Unknown') . ' department',
                'is_active' => true,
            ]);
        }
    }
}
