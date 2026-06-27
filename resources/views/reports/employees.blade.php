@extends('layouts.app')

@section('title', __('Employees Report'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Employees Report') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('reports.index') }}">{{ __('Reports') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Employees') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table" id="employeesReportTable">
                <thead>
                    <tr>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Full Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Department') }}</th>
                        <th>{{ __('Position') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Hire Date') }}</th>
                        <th>{{ __('Salary') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees ?? [] as $employee)
                    <tr>
                        <td>{{ $employee->code }}</td>
                        <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                        <td>{{ $employee->email }}</td>
                        <td>{{ $employee->department?->name ?? __('N/A') }}</td>
                        <td>{{ $employee->position?->name ?? __('N/A') }}</td>
                        <td>
                            @php
                                $badgeClasses = ['active' => 'success', 'inactive' => 'secondary', 'suspended' => 'warning', 'terminated' => 'danger'];
                            @endphp
                            <span class="badge bg-{{ $badgeClasses[$employee->status] ?? 'secondary' }}">{{ __(ucfirst($employee->status)) }}</span>
                        </td>
                        <td>{{ $employee->hire_date ? $employee->hire_date->format('M d, Y') : __('N/A') }}</td>
                        <td>{{ $employee->salary ? number_format($employee->salary, 2) : __('N/A') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">{{ __('No data available.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#employeesReportTable').DataTable({
            responsive: true,
            order: [[1, 'asc']],
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-sm btn-outline-secondary' },
                { extend: 'excel', className: 'btn btn-sm btn-outline-success' },
                { extend: 'pdf', className: 'btn btn-sm btn-outline-danger' },
                { extend: 'print', className: 'btn btn-sm btn-outline-info' }
            ]
        });
    });
</script>
@endpush
