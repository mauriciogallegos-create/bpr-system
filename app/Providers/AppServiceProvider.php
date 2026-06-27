<?php

namespace App\Providers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\Leave;
use App\Models\Position;
use App\Models\Shift;
use App\Models\Training;
use App\Models\User;
use App\Models\Vacation;
use App\Policies\AttendancePolicy;
use App\Policies\BranchPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\EvaluationPolicy;
use App\Policies\LeavePolicy;
use App\Policies\PositionPolicy;
use App\Policies\ShiftPolicy;
use App\Policies\TrainingPolicy;
use App\Policies\UserPolicy;
use App\Policies\VacationPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->registerPolicies();
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Employee::class, EmployeePolicy::class);
        Gate::policy(Department::class, DepartmentPolicy::class);
        Gate::policy(Position::class, PositionPolicy::class);
        Gate::policy(Branch::class, BranchPolicy::class);
        Gate::policy(Shift::class, ShiftPolicy::class);
        Gate::policy(Attendance::class, AttendancePolicy::class);
        Gate::policy(Leave::class, LeavePolicy::class);
        Gate::policy(Vacation::class, VacationPolicy::class);
        Gate::policy(Training::class, TrainingPolicy::class);
        Gate::policy(Evaluation::class, EvaluationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
    }
}
