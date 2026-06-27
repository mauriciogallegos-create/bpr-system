<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\SalaryHistory;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected string $type;
    protected array $params;

    public function __construct(string $type, Request $request)
    {
        $this->type = $type;
        $this->params = $request->all();
    }

    public function collection()
    {
        return match ($this->type) {
            'employees' => Employee::with(['position', 'department', 'branch'])->get(),
            'attendance' => Attendance::with('employee')
                ->when($this->params['year'] ?? null, fn($q, $y) => $q->whereYear('date', $y))
                ->when($this->params['month'] ?? null, fn($q, $m) => $q->whereMonth('date', $m))
                ->get(),
            'salaries' => SalaryHistory::with('employee')->get(),
            'evaluations' => Evaluation::with(['employee', 'evaluator'])->get(),
            default => collect(),
        };
    }

    public function headings(): array
    {
        return match ($this->type) {
            'employees' => ['ID', 'Code', 'Name', 'Email', 'Position', 'Department', 'Branch', 'Status'],
            'attendance' => ['ID', 'Employee', 'Date', 'Check In', 'Check Out', 'Status'],
            'salaries' => ['ID', 'Employee', 'Previous', 'New', 'Change Type', 'Effective Date'],
            'evaluations' => ['ID', 'Employee', 'Evaluator', 'Date', 'Period', 'Score'],
            default => [],
        };
    }

    public function map($row): array
    {
        return match ($this->type) {
            'employees' => [
                $row->id,
                $row->code,
                $row->first_name . ' ' . $row->last_name,
                $row->email,
                $row->position?->name,
                $row->department?->name,
                $row->branch?->name,
                $row->status,
            ],
            'attendance' => [
                $row->id,
                $row->employee?->first_name . ' ' . $row->employee?->last_name,
                $row->date,
                $row->check_in,
                $row->check_out,
                $row->status,
            ],
            'salaries' => [
                $row->id,
                $row->employee?->first_name . ' ' . $row->employee?->last_name,
                $row->previous_salary,
                $row->new_salary,
                $row->change_type,
                $row->effective_date,
            ],
            'evaluations' => [
                $row->id,
                $row->employee?->first_name . ' ' . $row->employee?->last_name,
                $row->evaluator?->first_name . ' ' . $row->evaluator?->last_name,
                $row->evaluation_date,
                $row->period,
                $row->overall_score,
            ],
            default => [],
        };
    }
}