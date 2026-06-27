@extends('layouts.app')
@section('title', $employee->first_name . ' ' . $employee->last_name . ' - ' . __('Attendance'))
@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $employee->first_name }} {{ $employee->last_name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">{{ __('Employees') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.show', $employee) }}">{{ $employee->first_name }} {{ $employee->last_name }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Attendance') }}</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> {{ __('Back') }}</a>
    </div>
</div>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-calendar-check me-2"></i>{{ __('Attendance Records') }}</span>
        <form method="GET" class="d-flex gap-2 align-items-center">
            <select name="month" class="form-select form-select-sm" style="width:auto;">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ request('month', now()->month) == $m ? 'selected' : '' }}>{{ Carbon\Carbon::create()->month($m)->format('F') }}</option>
                @endfor
            </select>
            <select name="year" class="form-select form-select-sm" style="width:auto;">
                @for($y = now()->year - 5; $y <= now()->year; $y++)
                    <option value="{{ $y }}" {{ request('year', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-sm btn-bpr-primary">{{ __('Filter') }}</button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr><th>{{ __('Date') }}</th><th>{{ __('Check In') }}</th><th>{{ __('Check Out') }}</th><th>{{ __('Status') }}</th><th>{{ __('Late (min)') }}</th><th>{{ __('Overtime (min)') }}</th></tr>
                </thead>
                <tbody>
                    @forelse($attendances as $a)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($a->date)->format('M d, Y') }}</td>
                        <td>{{ $a->check_in ? \Carbon\Carbon::parse($a->check_in)->format('H:i') : __('N/A') }}</td>
                        <td>{{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->format('H:i') : __('N/A') }}</td>
                        <td>
                            @php $colors = ['present'=>'success','late'=>'warning','overtime'=>'info','absent'=>'danger','half_day'=>'secondary']; @endphp
                            <span class="badge bg-{{ $colors[$a->status] ?? 'secondary' }}">{{ __(ucfirst(str_replace('_',' ',$a->status))) }}</span>
                        </td>
                        <td>{{ $a->late_minutes ?? 0 }}</td>
                        <td>{{ $a->overtime_minutes ?? 0 }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">{{ __('No attendance records found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
