<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');

        $departmentIds = Department::pluck('id')->toArray();
        $positionIds = Position::pluck('id')->toArray();
        $branchIds = Branch::pluck('id')->toArray();

        $statuses = ['active', 'active', 'active', 'active', 'active', 'active', 'active', 'active', 'inactive', 'suspended'];
        $genders = ['male', 'female', 'other'];
        $idTypes = ['national_id', 'passport', 'driver_license'];
        $nationalities = ['Mexican', 'Mexican', 'Mexican', 'Mexican', 'American', 'Colombian', 'Argentine', 'Spanish'];
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $firstNames = [
            'Carlos', 'María', 'José', 'Ana', 'Juan', 'Laura', 'Miguel', 'Sofía', 'Fernando', 'Diana',
            'Alejandro', 'Rosa', 'Manuel', 'Carmen', 'Jorge', 'Patricia', 'Luis', 'Elena', 'Pedro', 'Verónica',
            'Ricardo', 'Silvia', 'Daniel', 'Gabriela', 'Alberto', 'Mónica', 'Raúl', 'Claudia', 'Eduardo', 'Adriana',
            'Francisco', 'Liliana', 'Javier', 'Mariana', 'Arturo', 'Brenda', 'Rafael', 'Alejandra', 'Enrique', 'Cecilia',
            'Víctor', 'Paola', 'Héctor', 'Marisol', 'Sergio', 'Ximena', 'Guillermo', 'Fernanda', 'Oscar', 'Lucía',
            'Pablo', 'Teresa', 'Hugo', 'Natalia', 'David', 'Lorena', 'Jesús', 'Alicia', 'Iván', 'Ruth',
            'Andrés', 'Esperanza', 'Marco', 'Elisa', 'Roberto', 'Martha', 'Ramón', 'Isabel', 'Rubén', 'Gloria',
            'Gerardo', 'Leticia', 'Felipe', 'Guadalupe', 'Emmanuel', 'Yolanda', 'Moisés', 'Beatriz', 'Tomas', 'Cristina',
            'Santiago', 'Angélica', 'Ignacio', 'Rocío', 'Ángel', 'Miriam', 'Erick', 'Margarita', 'Ismael', 'Rebeca',
            'Armando', 'Graciela', 'Lorenzo', 'Susana', 'Saúl', 'Esther', 'Abel', 'Lourdes', 'Ulises', 'Reyna',
        ];
        $lastNames = [
            'García', 'Rodríguez', 'Martínez', 'López', 'Hernández', 'González', 'Pérez', 'Sánchez', 'Ramírez', 'Cruz',
            'Flores', 'Morales', 'Vázquez', 'Jiménez', 'Reyes', 'Torres', 'Díaz', 'Gutiérrez', 'Mendoza', 'Ruiz',
            'Aguilar', 'Moreno', 'Ortiz', 'Castillo', 'Álvarez', 'Romero', 'Medina', 'Chávez', 'Rivera', 'Vargas',
            'Castro', 'Guzmán', 'Salazar', 'Delgado', 'Paredes', 'Rojas', 'Molina', 'Navarro', 'Ortega', 'Ramos',
            'Cortés', 'Rivas', 'Miranda', 'Soto', 'Núñez', 'Valencia', 'Peña', 'Campos', 'Santos', 'Espinoza',
            'Zamora', 'Valdez', 'Cervantes', 'Meza', 'Rangel', 'Vera', 'Acosta', 'Márquez', 'Gallegos', 'Velázquez',
            'Contreras', 'Padilla', 'Carranza', 'Sierra', 'Avila', 'Bautista', 'Ríos', 'Escobar', 'Solís', 'Monroy',
            'Orozco', 'Huerta', 'Fuentes', 'Barajas', 'Arce', 'Corona', 'Tejeda', 'Palacios', 'Zúñiga', 'Vallejo',
            'Ocampo', 'Plata', 'Tovar', 'Galván', 'Carrillo', 'Pantoja', 'Dueñas', 'Nava', 'Calderón', 'Peña',
            'Quintero', 'Angulo', 'Tapia', 'Rosales', 'Ibarra', 'Saucedo', 'Solorio', 'Ojeda', 'Montoya', 'Arreola',
        ];

        $employeeNames = [];
        $usedEmails = [];

        $existingUser = User::where('email', 'admin@bpr.com')->first();
        if (!$existingUser) {
            $adminUser = User::create([
                'username' => 'admin',
                'email' => 'admin@bpr.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
            $adminUser->assignRole('Super Admin');
        } else {
            $adminUser = $existingUser;
            if (!$adminUser->hasRole('Super Admin')) {
                $adminUser->assignRole('Super Admin');
            }
        }

        $hrUser = User::firstOrCreate(
            ['email' => 'hr@bpr.com'],
            [
                'username' => 'hrmanager',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );
        if (!$hrUser->hasRole('HR Manager')) {
            $hrUser->assignRole('HR Manager');
        }

        $userEmails = ['admin@bpr.com', 'hr@bpr.com'];
        $employeeUsers = [];
        for ($i = 0; $i < 20; $i++) {
            $empEmail = $faker->unique()->safeEmail();
            $empUsername = explode('@', $empEmail)[0];
            $empUser = User::create([
                'username' => substr($empUsername, 0, 50),
                'email' => $empEmail,
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
            $userEmails[] = $empEmail;
            $employeeUsers[] = $empUser;
        }

        $departmentPositions = [];
        foreach ($departmentIds as $deptId) {
            $deptPositions = Position::where('department_id', $deptId)->pluck('id')->toArray();
            if (!empty($deptPositions)) {
                $departmentPositions[$deptId] = $deptPositions;
            }
        }

        $employeeIds = [];
        $userIndex = 0;

        $adminEmployee = Employee::firstOrCreate(
            ['code' => 'EMP00001'],
            [
                'user_id' => $adminUser->id,
                'first_name' => 'Admin',
                'last_name' => 'BPR',
                'email' => 'admin@bpr.com',
                'personal_email' => 'admin.personal@example.com',
                'phone' => '+52 55 1111 1111',
                'mobile' => '+52 55 1111 1112',
                'hire_date' => '2020-01-01',
                'position_id' => $this->pickRandom($positionIds),
                'branch_id' => $this->pickRandom($branchIds),
                'department_id' => $this->pickRandom($departmentIds),
                'salary' => 85000,
                'status' => 'active',
                'gender' => 'male',
                'birth_date' => '1985-06-15',
                'id_number' => 'ADM850615' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
                'id_type' => 'national_id',
                'nationality' => 'Mexican',
                'address' => 'Av. Reforma 100, Col. Centro, Ciudad de México',
                'emergency_contact_name' => 'María BPR',
                'emergency_contact_phone' => '+52 55 1111 1113',
                'blood_type' => 'O+',
                'vacation_days_available' => 22,
            ]
        );
        $employeeIds[] = $adminEmployee->id;

        $hrEmployee = Employee::firstOrCreate(
            ['code' => 'EMP00002'],
            [
                'user_id' => $hrUser->id,
                'first_name' => 'Recursos',
                'last_name' => 'Humanos',
                'email' => 'hr@bpr.com',
                'personal_email' => 'rh.personal@example.com',
                'phone' => '+52 55 2222 2222',
                'mobile' => '+52 55 2222 2223',
                'hire_date' => '2020-03-15',
                'position_id' => Position::where('code', 'HRM')->value('id'),
                'branch_id' => $this->pickRandom($branchIds),
                'department_id' => Department::where('code', 'HR')->value('id'),
                'salary' => 52000,
                'status' => 'active',
                'gender' => 'female',
                'birth_date' => '1988-09-20',
                'id_number' => 'RH880920' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT),
                'id_type' => 'national_id',
                'nationality' => 'Mexican',
                'address' => 'Calle Durango 200, Col. Roma, Ciudad de México',
                'emergency_contact_name' => 'Carlos Humanos',
                'emergency_contact_phone' => '+52 55 2222 2224',
                'blood_type' => 'A+',
                'vacation_days_available' => 20,
            ]
        );
        $employeeIds[] = $hrEmployee->id;

        $createdCount = 0;
        $maxAttempts = 250;
        $attempt = 0;
        $i = 3;

        while ($createdCount < 110 && $attempt < $maxAttempts) {
            $attempt++;
            $code = 'EMP' . str_pad($i, 5, '0', STR_PAD_LEFT);

            if (Employee::where('code', $code)->exists()) {
                $i++;
                continue;
            }

            $fnIndex = array_rand($firstNames);
            $lnIndex = array_rand($lastNames);
            $firstName = $firstNames[$fnIndex];
            $lastName1 = $lastNames[$lnIndex];

            $emailLocal = strtolower(str_replace(' ', '.', $firstName . '.' . $lastName1)) . $i . mt_rand(10, 99);
            $email = $emailLocal . '@bpr.com';
            $personalEmail = $emailLocal . '@personal.com';

            $deptId = $departmentPositions ? array_rand($departmentPositions) : $this->pickRandom($departmentIds);
            $posIds = $departmentPositions[$deptId] ?? $positionIds;
            $posId = $this->pickRandom($posIds);
            $branchId = $this->pickRandom($branchIds);

            $hireDate = Carbon::createFromTimestamp(mt_rand(
                Carbon::create(2018, 1, 1)->timestamp,
                Carbon::create(2025, 12, 1)->timestamp
            ));
            $birthDate = Carbon::createFromTimestamp(mt_rand(
                Carbon::create(1965, 1, 1)->timestamp,
                Carbon::create(2000, 12, 31)->timestamp
            ));

            $salary = mt_rand(150, 800) * 100;
            $status = $statuses[array_rand($statuses)];
            $gender = $genders[array_rand($genders)];
            $idType = $idTypes[array_rand($idTypes)];

            $userId = null;
            if ($userIndex < count($employeeUsers)) {
                $userId = $employeeUsers[$userIndex]->id;
                $userIndex++;
            }

            $idNumber = strtoupper(substr($lastName1, 0, 2) . substr($firstName, 0, 2)) . $birthDate->format('ymd') . str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);

            if (Employee::where('id_number', $idNumber)->exists()) {
                $idNumber = 'EMP' . str_pad($i, 5, '0', STR_PAD_LEFT) . $birthDate->format('y');
            }

            $employeeData = [
                'code' => $code,
                'user_id' => $userId,
                'first_name' => $firstName,
                'last_name' => $lastName1,
                'email' => $email,
                'personal_email' => $personalEmail,
                'phone' => '+52 ' . mt_rand(55, 999) . ' ' . mt_rand(1000, 9999) . ' ' . mt_rand(1000, 9999),
                'mobile' => '+52 ' . mt_rand(55, 999) . ' ' . mt_rand(1000, 9999) . ' ' . mt_rand(1000, 9999),
                'hire_date' => $hireDate->format('Y-m-d'),
                'position_id' => $posId,
                'branch_id' => $branchId,
                'department_id' => $deptId,
                'salary' => $salary,
                'status' => $status,
                'gender' => $gender,
                'birth_date' => $birthDate->format('Y-m-d'),
                'id_number' => $idNumber,
                'id_type' => $idType,
                'nationality' => $nationalities[array_rand($nationalities)],
                'address' => $faker->address(),
                'emergency_contact_name' => $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)],
                'emergency_contact_phone' => '+52 ' . mt_rand(55, 999) . ' ' . mt_rand(1000, 9999) . ' ' . mt_rand(1000, 9999),
                'blood_type' => $bloodTypes[array_rand($bloodTypes)],
                'vacation_days_available' => mt_rand(15, 25),
            ];

            try {
                $employee = Employee::create($employeeData);
                $employeeIds[] = $employee->id;
                $createdCount++;
            } catch (\Exception $e) {
                $i++;
                continue;
            }

            $i++;
        }

        $hrDept = Department::where('code', 'HR')->first();
        if ($hrDept && !$hrDept->manager_id) {
            $hrDept->manager_id = $hrEmployee->id;
            $hrDept->save();
        }

        $itDept = Department::where('code', 'IT')->first();
        if ($itDept && !$itDept->manager_id) {
            $itManager = Employee::where('department_id', $itDept->id)
                ->whereHas('position', fn($q) => $q->whereIn('code', ['ITM']))
                ->first();
            if ($itManager) {
                $itDept->manager_id = $itManager->id;
                $itDept->save();
            }
        }

        $finDept = Department::where('code', 'FIN')->first();
        if ($finDept && !$finDept->manager_id) {
            $finManager = Employee::where('department_id', $finDept->id)
                ->whereHas('position', fn($q) => $q->whereIn('code', ['FINM', 'CFO']))
                ->first();
            if ($finManager) {
                $finDept->manager_id = $finManager->id;
                $finDept->save();
            }
        }
    }

    private function pickRandom(array $array): mixed
    {
        return $array[array_rand($array)];
    }
}
