@extends('layouts.app')

@section('title', __('Edit Leave'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Edit Leave') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('leaves.index') }}">{{ __('Leaves') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Leave Information') }}</div>
    <div class="card-body">
        <form action="{{ route('leaves.update', $leave) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="employee_id" class="form-label">{{ __('Employee') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                        <option value="">{{ __('Select Employee') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id', $leave->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->code }})</option>
                        @endforeach
                    </select>
                    @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="leave_type_id" class="form-label">{{ __('Leave Type') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('leave_type_id') is-invalid @enderror" id="leave_type_id" name="leave_type_id" required>
                        <option value="">{{ __('Select Leave Type') }}</option>
                        @foreach($leaveTypes as $leaveType)
                        <option value="{{ $leaveType->id }}" {{ old('leave_type_id', $leave->leave_type_id) == $leaveType->id ? 'selected' : '' }}>{{ $leaveType->name }}</option>
                        @endforeach
                    </select>
                    @error('leave_type_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="start_date" class="form-label">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date', $leave->start_date ? $leave->start_date->format('Y-m-d') : '') }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">{{ __('End Date') }} <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date', $leave->end_date ? $leave->end_date->format('Y-m-d') : '') }}" required>
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label for="reason" class="form-label">{{ __('Reason') }}</label>
                    <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="3">{{ old('reason', $leave->reason) }}</textarea>
                    @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @if(isset($leaveBalance) && count($leaveBalance) > 0)
            <div class="mt-4">
                <h6>{{ __('Leave Balance') }}</h6>
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>{{ __('Leave Type') }}</th>
                            <th>{{ __('Total Days') }}</th>
                            <th>{{ __('Used Days') }}</th>
                            <th>{{ __('Remaining Days') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveBalance as $balance)
                        <tr>
                            <td>{{ $balance['type'] }}</td>
                            <td>{{ $balance['total'] }}</td>
                            <td>{{ $balance['used'] }}</td>
                            <td>
                                <span class="badge bg-{{ $balance['remaining'] > 0 ? 'success' : 'danger' }}">
                                    {{ $balance['remaining'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-check-lg"></i> {{ __('Update') }}
                </button>
                <a href="{{ route('leaves.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
