@extends('layouts.app')

@section('title', __('Create Vacation'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Create Vacation') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('vacations.index') }}">{{ __('Vacations') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Create') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Vacation Information') }}</div>
    <div class="card-body">
        <form action="{{ route('vacations.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="employee_id" class="form-label">{{ __('Employee') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                        <option value="">{{ __('Select Employee') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->first_name }} {{ $employee->last_name }} ({{ $employee->code }})</option>
                        @endforeach
                    </select>
                    @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="start_date" class="form-label">{{ __('Start Date') }} <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="end_date" class="form-label">{{ __('End Date') }} <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-12">
                    <label for="reason" class="form-label">{{ __('Reason') }}</label>
                    <textarea class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" rows="3">{{ old('reason') }}</textarea>
                    @error('reason') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @if(isset($availableVacationDays))
            <div class="mt-4">
                <div class="alert alert-info">
                    <strong>{{ __('Available Vacation Days:') }}</strong> {{ $availableVacationDays }}
                </div>
            </div>
            @endif

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-check-lg"></i> {{ __('Save') }}
                </button>
                <a href="{{ route('vacations.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
