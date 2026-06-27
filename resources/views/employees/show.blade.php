@extends('layouts.app')

@section('title', $employee->first_name . ' ' . $employee->last_name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $employee->first_name }} {{ $employee->last_name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">{{ __('Employees') }}</a></li>
                    <li class="breadcrumb-item active">{{ $employee->first_name }} {{ $employee->last_name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    {{-- Personal Info --}}
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Personal Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Full Name') }}</th>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Email') }}</th>
                        <td>{{ $employee->email }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Personal Email') }}</th>
                        <td>{{ $employee->personal_email ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Phone') }}</th>
                        <td>{{ $employee->phone ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Mobile') }}</th>
                        <td>{{ $employee->mobile ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Birth Date') }}</th>
                        <td>{{ $employee->birth_date ? $employee->birth_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Gender') }}</th>
                        <td>
                            @if($employee->gender == 'M') {{ __('Male') }}
                            @elseif($employee->gender == 'F') {{ __('Female') }}
                            @elseif($employee->gender == 'other') {{ __('Other') }}
                            @else {{ __('N/A') }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Blood Type') }}</th>
                        <td>{{ $employee->blood_type ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Address') }}</th>
                        <td>{{ $employee->address ?? __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Employment Info --}}
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Employment Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Code') }}</th>
                        <td>{{ $employee->code }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Department') }}</th>
                        <td>{{ $employee->department?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Position') }}</th>
                        <td>{{ $employee->position?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Branch') }}</th>
                        <td>{{ $employee->branch?->name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Hire Date') }}</th>
                        <td>{{ $employee->hire_date ? $employee->hire_date->format('M d, Y') : __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Status') }}</th>
                        <td>
                            @php
                                $badgeClasses = ['active' => 'success', 'inactive' => 'secondary', 'suspended' => 'warning', 'terminated' => 'danger'];
                                $badgeClass = $badgeClasses[$employee->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $badgeClass }}">{{ __(ucfirst($employee->status)) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('Salary') }}</th>
                        <td>{{ $employee->salary ? '$' . number_format($employee->salary, 2) : __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Identification --}}
        <div class="card mb-3">
            <div class="card-header">{{ __('Identification') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('ID Type') }}</th>
                        <td>
                            @if($employee->id_type == 'national_id') {{ __('National ID') }}
                            @elseif($employee->id_type == 'passport') {{ __('Passport') }}
                            @elseif($employee->id_type == 'driver_license') {{ __('Driver License') }}
                            @else {{ __('N/A') }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>{{ __('ID Number') }}</th>
                        <td>{{ $employee->id_number ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Nationality') }}</th>
                        <td>{{ $employee->nationality ?? __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Emergency Contact --}}
        <div class="card mb-3">
            <div class="card-header">{{ __('Emergency Contact') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Name') }}</th>
                        <td>{{ $employee->emergency_contact_name ?? __('N/A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Phone') }}</th>
                        <td>{{ $employee->emergency_contact_phone ?? __('N/A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __("Delete Employee") }}',
            '{{ __("Are you sure you want to delete :name?", ["name" => $employee->first_name . " " . $employee->last_name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
