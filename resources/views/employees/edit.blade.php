@extends('layouts.app')

@section('title', __('Edit Employee'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Edit Employee') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">{{ __('Employees') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Edit Employee - :name', ['name' => $employee->first_name . ' ' . $employee->last_name]) }}</div>
    <div class="card-body">
        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Row 1: Personal Info --}}
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="first_name" class="form-label">{{ __('First Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name" name="first_name" value="{{ old('first_name', $employee->first_name) }}" required>
                    @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="last_name" class="form-label">{{ __('Last Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $employee->last_name) }}" required>
                    @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="email" class="form-label">{{ __('Email') }} <span class="text-danger">*</span></label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $employee->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 2: Employment --}}
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="hire_date" class="form-label">{{ __('Hire Date') }}</label>
                    <input type="date" class="form-control @error('hire_date') is-invalid @enderror" id="hire_date" name="hire_date" value="{{ old('hire_date', $employee->hire_date ? $employee->hire_date->format('Y-m-d') : '') }}">
                    @error('hire_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="position_id" class="form-label">{{ __('Position') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('position_id') is-invalid @enderror" id="position_id" name="position_id" required>
                        <option value="">{{ __('Select Position') }}</option>
                        @foreach($positions as $position)
                        <option value="{{ $position->id }}" {{ old('position_id', $employee->position_id) == $position->id ? 'selected' : '' }}>{{ $position->name }}</option>
                        @endforeach
                    </select>
                    @error('position_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="department_id" class="form-label">{{ __('Department') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('department_id') is-invalid @enderror" id="department_id" name="department_id" required>
                        <option value="">{{ __('Select Department') }}</option>
                        @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                        @endforeach
                    </select>
                    @error('department_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="branch_id" class="form-label">{{ __('Branch') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('branch_id') is-invalid @enderror" id="branch_id" name="branch_id" required>
                        <option value="">{{ __('Select Branch') }}</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 3: Salary, Gender, Status --}}
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="salary" class="form-label">{{ __('Salary') }}</label>
                    <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" id="salary" name="salary" value="{{ old('salary', $employee->salary) }}">
                    @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="gender" class="form-label">{{ __('Gender') }}</label>
                    <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender">
                        <option value="">{{ __('Select Gender') }}</option>
                        <option value="M" {{ old('gender', $employee->gender) == 'M' ? 'selected' : '' }}>{{ __('Male') }}</option>
                        <option value="F" {{ old('gender', $employee->gender) == 'F' ? 'selected' : '' }}>{{ __('Female') }}</option>
                        <option value="other" {{ old('gender', $employee->gender) == 'other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">{{ __('Status') }}</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                        <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>{{ __('Active') }}</option>
                        <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>{{ __('Inactive') }}</option>
                        <option value="suspended" {{ old('status', $employee->status) == 'suspended' ? 'selected' : '' }}>{{ __('Suspended') }}</option>
                        <option value="terminated" {{ old('status', $employee->status) == 'terminated' ? 'selected' : '' }}>{{ __('Terminated') }}</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 4: Contact --}}
            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="phone" class="form-label">{{ __('Phone') }}</label>
                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="mobile" class="form-label">{{ __('Mobile') }}</label>
                    <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" value="{{ old('mobile', $employee->mobile) }}">
                    @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="personal_email" class="form-label">{{ __('Personal Email') }}</label>
                    <input type="email" class="form-control @error('personal_email') is-invalid @enderror" id="personal_email" name="personal_email" value="{{ old('personal_email', $employee->personal_email) }}">
                    @error('personal_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 5: Identification --}}
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <label for="id_type" class="form-label">{{ __('ID Type') }}</label>
                    <select class="form-select @error('id_type') is-invalid @enderror" id="id_type" name="id_type">
                        <option value="">{{ __('Select ID Type') }}</option>
                        <option value="national_id" {{ old('id_type', $employee->id_type) == 'national_id' ? 'selected' : '' }}>{{ __('National ID') }}</option>
                        <option value="passport" {{ old('id_type', $employee->id_type) == 'passport' ? 'selected' : '' }}>{{ __('Passport') }}</option>
                        <option value="driver_license" {{ old('id_type', $employee->id_type) == 'driver_license' ? 'selected' : '' }}>{{ __('Driver License') }}</option>
                    </select>
                    @error('id_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="id_number" class="form-label">{{ __('ID Number') }}</label>
                    <input type="text" class="form-control @error('id_number') is-invalid @enderror" id="id_number" name="id_number" value="{{ old('id_number', $employee->id_number) }}">
                    @error('id_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="nationality" class="form-label">{{ __('Nationality') }}</label>
                    <input type="text" class="form-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality" value="{{ old('nationality', $employee->nationality) }}">
                    @error('nationality') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label for="birth_date" class="form-label">{{ __('Birth Date') }}</label>
                    <input type="date" class="form-control @error('birth_date') is-invalid @enderror" id="birth_date" name="birth_date" value="{{ old('birth_date', $employee->birth_date ? $employee->birth_date->format('Y-m-d') : '') }}">
                    @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 6: Address & Emergency --}}
            <div class="row g-3 mb-3">
                <div class="col-md-12">
                    <label for="address" class="form-label">{{ __('Address') }}</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="2">{{ old('address', $employee->address) }}</textarea>
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="emergency_contact_name" class="form-label">{{ __('Emergency Contact Name') }}</label>
                    <input type="text" class="form-control @error('emergency_contact_name') is-invalid @enderror" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}">
                    @error('emergency_contact_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="emergency_contact_phone" class="form-label">{{ __('Emergency Contact Phone') }}</label>
                    <input type="text" class="form-control @error('emergency_contact_phone') is-invalid @enderror" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}">
                    @error('emergency_contact_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Row 7: Blood Type --}}
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="blood_type" class="form-label">{{ __('Blood Type') }}</label>
                    <select class="form-select @error('blood_type') is-invalid @enderror" id="blood_type" name="blood_type">
                        <option value="">{{ __('Select Blood Type') }}</option>
                        <option value="A+" {{ old('blood_type', $employee->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                        <option value="A-" {{ old('blood_type', $employee->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                        <option value="B+" {{ old('blood_type', $employee->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                        <option value="B-" {{ old('blood_type', $employee->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                        <option value="AB+" {{ old('blood_type', $employee->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                        <option value="AB-" {{ old('blood_type', $employee->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                        <option value="O+" {{ old('blood_type', $employee->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                        <option value="O-" {{ old('blood_type', $employee->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                    </select>
                    @error('blood_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-check-lg"></i> {{ __('Update') }}
                </button>
                <a href="{{ route('employees.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
