<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeSchedule;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $activeEmployees = Employee::where('status', 'active')->pluck('id')->toArray();
        $shifts = Shift::all()->keyBy('id');
        $users = User::pluck('id')->toArray();

        if (empty($activeEmployees)) {
            return;
        }

        foreach ($shifts as $shift) {
            $empCount = min(count($activeEmployees), (int)ceil(count($activeEmployees) / $shifts->count()));
            $shiftEmployees = array_slice($activeEmployees, 0, $empCount);

            foreach ($shiftEmployees as $empId) {
                EmployeeSchedule::firstOrCreate(
                    [
                        'employee_id' => $empId,
                        'shift_id' => $shift->id,
                    ],
                    [
                        'effective_from' => Carbon::now()->subMonths(6)->format('Y-m-d'),
                        'effective_to' => null,
                        'is_active' => true,
                    ]
                );
            }
        }

        $schedules = EmployeeSchedule::where('is_active', true)->get()->groupBy('employee_id');
        $statuses = ['present', 'present', 'present', 'present', 'present', 'present', 'present', 'late', 'late', 'absent', 'absent', 'half_day', 'permit'];

        $startDate = Carbon::now()->subMonths(3)->startOfMonth();
        $endDate = Carbon::now()->subDay();

        $registeredBy = !empty($users) ? $users[array_rand($users)] : null;

        $attendanceCount = 0;

        foreach ($schedules as $empId => $empSchedules) {
            if ($attendanceCount >= 600) {
                break;
            }

            $current = $startDate->copy();

            while ($current->lte($endDate) && $attendanceCount < 600) {
                if ($current->isWeekend()) {
                    $current->addDay();
                    continue;
                }

                $dayOfWeek = $current->dayOfWeek;
                $schedule = $empSchedules->first();

                if (!$schedule || !$schedule->shift_id || !isset($shifts[$schedule->shift_id])) {
                    $current->addDay();
                    continue;
                }

                $shift = $shifts[$schedule->shift_id];
                $expectedIn = $shift->start_time;
                $expectedOut = $shift->end_time;
                $tolerance = $shift->tolerance_minutes ?? 15;

                $status = $statuses[array_rand($statuses)];
                $dateStr = $current->format('Y-m-d');

                $existingAtt = Attendance::where('employee_id', $empId)
                    ->where('date', $dateStr)
                    ->first();
                if ($existingAtt) {
                    $current->addDay();
                    continue;
                }

                $checkIn = null;
                $checkOut = null;
                $lateMinutes = 0;
                $overtimeMinutes = 0;
                $notes = null;

                if ($status === 'present' || $status === 'late' || $status === 'overtime' || $status === 'half_day' || $status === 'permit') {
                    $baseHour = (int)substr($expectedIn, 0, 2);
                    $baseMin = (int)substr($expectedIn, 3, 2);

                    if ($status === 'late') {
                        $lateMins = mt_rand(5, min(120, $tolerance + 30));
                        $checkIn = sprintf('%02d:%02d:00', $baseHour, $baseMin + $lateMins);
                        $lateMinutes = $lateMins;
                        $notes = 'Llegó tarde';
                    } elseif ($status === 'present') {
                        $checkIn = sprintf('%02d:%02d:00', $baseHour - (mt_rand(0, 1) ? mt_rand(0, 15) : 0), $baseMin + mt_rand(0, 5));
                    } elseif ($status === 'overtime') {
                        $checkIn = sprintf('%02d:%02d:00', $baseHour, $baseMin + mt_rand(0, 5));
                        $overtimeMinutes = mt_rand(30, 180);
                        $notes = 'Horas extra trabajadas';
                    } elseif ($status === 'half_day') {
                        $checkIn = sprintf('%02d:%02d:00', $baseHour, $baseMin + mt_rand(0, 5));
                        $checkOut = sprintf('%02d:%02d:00', $baseHour + 4, $baseMin);
                        $notes = 'Medio día';
                    } elseif ($status === 'permit') {
                        $checkIn = sprintf('%02d:%02d:00', $baseHour, $baseMin + mt_rand(0, 5));
                        $notes = 'Con permiso';
                    }

                    if ($status !== 'half_day') {
                        $outHour = (int)substr($expectedOut, 0, 2);
                        $outMin = (int)substr($expectedOut, 3, 2);

                        if ($status === 'overtime') {
                            $extraHours = (int)($overtimeMinutes / 60);
                            $extraMins = $overtimeMinutes % 60;
                            $checkOut = sprintf('%02d:%02d:00', $outHour + $extraHours, $outMin + $extraMins);
                        } elseif ($status === 'present' || $status === 'late' || $status === 'permit') {
                            $checkOut = sprintf('%02d:%02d:00', $outHour + (mt_rand(0, 1) ? 0 : mt_rand(-1, 1)), $outMin + mt_rand(0, 15));
                        }
                    }
                }

                Attendance::create([
                    'employee_id' => $empId,
                    'date' => $dateStr,
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $status,
                    'late_minutes' => $lateMinutes,
                    'overtime_minutes' => $overtimeMinutes,
                    'expected_check_in' => $expectedIn,
                    'expected_check_out' => $expectedOut,
                    'notes' => $notes,
                    'registered_by' => $registeredBy,
                ]);

                $attendanceCount++;
                $current->addDay();
            }
        }
    }
}
