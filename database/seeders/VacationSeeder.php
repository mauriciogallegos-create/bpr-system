<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use App\Models\Vacation;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class VacationSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('es_MX');
        $employees = Employee::where('status', 'active')->pluck('id')->toArray();
        $users = User::pluck('id')->toArray();

        if (empty($employees)) {
            return;
        }

        $statuses = ['approved', 'approved', 'approved', 'approved', 'taken', 'taken', 'taken', 'pending', 'pending', 'rejected', 'cancelled'];
        $reasons = [
            'Vacaciones anuales',
            'Viaje familiar al extranjero',
            'Descanso y recreación',
            'Vacaciones de verano',
            'Viaje con amigos',
            'Vacaciones de invierno',
            'Viaje de fin de año',
            'Días de descanso programados',
            'Vacaciones en la playa',
            'Vacaciones en el campo',
            'Viaje de bodas',
            'Visita a familiares en el extranjero',
            'Vacaciones de Semana Santa',
            'Puente vacacional',
        ];
        $rejectionReasons = [
            'Período bloqueado por cierre fiscal',
            'No hay suficiente personal disponible',
            'Coincide con lanzamiento de proyecto importante',
            'Ya se han agotado los días de vacaciones disponibles',
            'Se requiere reprogramar para fecha posterior',
        ];

        $vacationCount = 0;

        for ($i = 0; $i < 130 && $vacationCount < 100; $i++) {
            $employeeId = $employees[array_rand($employees)];
            $daysCount = mt_rand(3, 14);
            $startDate = Carbon::createFromTimestamp(mt_rand(
                Carbon::now()->subMonths(6)->timestamp,
                Carbon::now()->addMonths(3)->timestamp
            ));
            $endDate = $startDate->copy()->addDays($daysCount);

            $status = $statuses[array_rand($statuses)];

            $approvedBy = null;
            $approvedAt = null;
            $rejectionReason = null;

            if (in_array($status, ['approved', 'taken'])) {
                $approvedBy = !empty($users) ? $users[array_rand($users)] : null;
                $approvedAt = $startDate->copy()->subDays(mt_rand(3, 20))->format('Y-m-d H:i:s');
            } elseif ($status === 'rejected') {
                $approvedBy = !empty($users) ? $users[array_rand($users)] : null;
                $approvedAt = $startDate->copy()->subDays(mt_rand(1, 5))->format('Y-m-d H:i:s');
                $rejectionReason = $rejectionReasons[array_rand($rejectionReasons)];
            }

            $vacCode = 'VAC-' . strtoupper(substr(md5(uniqid()), 0, 8));

            try {
                Vacation::create([
                    'code' => $vacCode,
                    'employee_id' => $employeeId,
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'days_count' => $daysCount,
                    'reason' => $reasons[array_rand($reasons)],
                    'status' => $status,
                    'approved_by' => $approvedBy,
                    'approved_at' => $approvedAt,
                    'rejection_reason' => $rejectionReason,
                    'created_by' => !empty($users) ? $users[array_rand($users)] : null,
                ]);
                $vacationCount++;
            } catch (\Exception $e) {
                continue;
            }
        }
    }
}
