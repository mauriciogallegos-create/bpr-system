<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Models\Shift;

class ScheduleService
{
    public function all()
    {
        return \App\Models\EmployeeSchedule::all();
    }

    public function paginate(int $perPage = 15)
    {
        return \App\Models\EmployeeSchedule::with(['employee', 'shift'])->paginate($perPage);
    }

    public function findById(int $id): ?\App\Models\EmployeeSchedule
    {
        return \App\Models\EmployeeSchedule::find($id);
    }

    public function create(array $data): \App\Models\EmployeeSchedule
    {
        return \App\Models\EmployeeSchedule::create($data);
    }

    public function update(int $id, array $data): ?\App\Models\EmployeeSchedule
    {
        $schedule = \App\Models\EmployeeSchedule::find($id);
        if ($schedule) {
            $schedule->update($data);
        }
        return $schedule;
    }

    public function delete(int $id): bool
    {
        return \App\Models\EmployeeSchedule::destroy($id) > 0;
    }

    public function getFormData(): array
    {
        return [
            'employees' => Employee::where('status', 'active')->get(),
            'shifts' => Shift::where('is_active', true)->get(),
        ];
    }

    public function getDataTable($request): array
    {
        return $this->paginate(15)->toArray();
    }
}
