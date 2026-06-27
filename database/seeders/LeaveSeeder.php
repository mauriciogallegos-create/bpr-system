<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');
        $employees = Employee::where('status', 'active')->pluck('id')->toArray();
        $leaveTypes = LeaveType::pluck('id', 'code')->toArray();
        $users = User::pluck('id')->toArray();

        if (empty($employees) || empty($leaveTypes)) {
            return;
        }

        $statuses = ['approved', 'approved', 'approved', 'approved', 'pending', 'pending', 'rejected', 'cancelled'];
        $leaveReasons = [
            'Vacaciones familiares planeadas',
            'Malestar general y fiebre',
            'Cita médica programada',
            'Asuntos personales urgentes',
            'Participación en boda familiar',
            'Recuperación después de cirugía menor',
            'Atención a familiar enfermo',
            'Trámite de documentos oficiales',
            'Capacitación externa',
            'Descanso y recuperación',
            'Cuidado de hijos menores',
            'Emergencia familiar',
            'Mantenimiento del hogar',
            'Viaje de negocios personal',
            'Participación en evento deportivo',
        ];
        $rejectionReasons = [
            'No hay suficiente cobertura en el departamento',
            'La solicitud no cumple con el plazo mínimo de anticipación',
            'Ya ha utilizado todos los días disponibles para este tipo de permiso',
            'Fechas solicitadas coinciden con período crítico del proyecto',
            'No se proporcionó documentación médica suficiente',
        ];

        $leaveCount = 0;

        for ($i = 0; $i < 80 && $leaveCount < 70; $i++) {
            $employeeId = $employees[array_rand($employees)];
            $leaveTypeCode = array_rand($leaveTypes);
            $leaveTypeId = $leaveTypes[$leaveTypeCode];

            $maxDays = match ($leaveTypeCode) {
                'MATERNITY' => 98,
                'PATERNITY' => 10,
                'SICK' => 5,
                'BEREAVE' => 5,
                'PERSONAL' => 5,
                default => 15,
            };

            $daysCount = mt_rand(1, $maxDays);
            $startDate = Carbon::createFromTimestamp(mt_rand(
                Carbon::now()->subMonths(6)->timestamp,
                Carbon::now()->addMonth()->timestamp
            ));
            $endDate = $startDate->copy()->addDays($daysCount);

            $status = $statuses[array_rand($statuses)];

            $approvedBy = null;
            $approvedAt = null;
            $rejectionReason = null;

            if ($status === 'approved') {
                $approvedBy = !empty($users) ? $users[array_rand($users)] : null;
                $approvedAt = $startDate->copy()->subDays(mt_rand(1, 10))->format('Y-m-d H:i:s');
            } elseif ($status === 'rejected') {
                $approvedBy = !empty($users) ? $users[array_rand($users)] : null;
                $approvedAt = $startDate->copy()->subDays(mt_rand(1, 5))->format('Y-m-d H:i:s');
                $rejectionReason = $rejectionReasons[array_rand($rejectionReasons)];
            }

            $leaveCode = 'LV-' . strtoupper(substr(md5(uniqid()), 0, 8));

            try {
                Leave::create([
                    'code' => $leaveCode,
                    'employee_id' => $employeeId,
                    'leave_type_id' => $leaveTypeId,
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'days_count' => $daysCount,
                    'reason' => $leaveReasons[array_rand($leaveReasons)],
                    'status' => $status,
                    'approved_by' => $approvedBy,
                    'approved_at' => $approvedAt,
                    'rejection_reason' => $rejectionReason,
                    'created_by' => !empty($users) ? $users[array_rand($users)] : null,
                ]);
                $leaveCount++;
            } catch (\Exception $e) {
                continue;
            }
        }
    }
}
