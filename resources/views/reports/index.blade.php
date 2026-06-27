@extends('layouts.app')

@section('title', __('Reports'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Reports') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Reports') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-4 col-md-6">
        <a href="{{ route('reports.employees') }}" class="text-decoration-none">
            <div class="card kpi-card border-left-primary h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-primary">
                        <i class="bi bi-people"></i>
                    </div>
                    <div>
                        <div class="kpi-label">{{ __('Employees Report') }}</div>
                        <p class="text-muted small mb-0">{{ __('View employee listing with export options') }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="{{ route('reports.attendance') }}" class="text-decoration-none">
            <div class="card kpi-card border-left-success h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-success">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <div>
                        <div class="kpi-label">{{ __('Attendance Report') }}</div>
                        <p class="text-muted small mb-0">{{ __('Attendance records with date range filter') }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="{{ route('reports.departments') }}" class="text-decoration-none">
            <div class="card kpi-card border-left-info h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-info">
                        <i class="bi bi-building"></i>
                    </div>
                    <div>
                        <div class="kpi-label">{{ __('Department Report') }}</div>
                        <p class="text-muted small mb-0">{{ __('Department summaries with statistics') }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="{{ route('reports.salaries') }}" class="text-decoration-none">
            <div class="card kpi-card border-left-warning h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-warning">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <div>
                        <div class="kpi-label">{{ __('Salary Report') }}</div>
                        <p class="text-muted small mb-0">{{ __('Salary details and breakdowns') }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-4 col-md-6">
        <a href="{{ route('reports.evaluations') }}" class="text-decoration-none">
            <div class="card kpi-card border-left-danger h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="kpi-icon bg-soft-danger">
                        <i class="bi bi-star"></i>
                    </div>
                    <div>
                        <div class="kpi-label">{{ __('Evaluation Report') }}</div>
                        <p class="text-muted small mb-0">{{ __('Employee evaluation scores and ratings') }}</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
