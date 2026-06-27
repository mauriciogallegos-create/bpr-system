@extends('layouts.app')

@section('title', __('Edit Evaluation'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Edit Evaluation') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('evaluations.index') }}">{{ __('Evaluations') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Edit :name', ['name' => $evaluation->code]) }}</div>
    <div class="card-body">
        <form action="{{ route('evaluations.update', $evaluation) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="employee_id" class="form-label">{{ __('Employee') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required>
                        <option value="">{{ __('Select Employee') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('employee_id', $evaluation->employee_id) == $employee->id ? 'selected' : '' }}>{{ $employee->first_name }} {{ $employee->last_name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="evaluator_id" class="form-label">{{ __('Evaluator') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('evaluator_id') is-invalid @enderror" id="evaluator_id" name="evaluator_id" required>
                        <option value="">{{ __('Select Evaluator') }}</option>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" {{ old('evaluator_id', $evaluation->evaluator_id) == $employee->id ? 'selected' : '' }}>{{ $employee->first_name }} {{ $employee->last_name }}</option>
                        @endforeach
                    </select>
                    @error('evaluator_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="evaluation_date" class="form-label">{{ __('Evaluation Date') }} <span class="text-danger">*</span></label>
                    <input type="date" class="form-control @error('evaluation_date') is-invalid @enderror" id="evaluation_date" name="evaluation_date" value="{{ old('evaluation_date', $evaluation->evaluation_date ? $evaluation->evaluation_date->format('Y-m-d') : '') }}" required>
                    @error('evaluation_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="period" class="form-label">{{ __('Period') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('period') is-invalid @enderror" id="period" name="period" value="{{ old('period', $evaluation->period) }}" placeholder="{{ __('e.g. 2026-H1') }}" required>
                    @error('period') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">{{ __('Status') }} <span class="text-danger">*</span></label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="">{{ __('Select Status') }}</option>
                        <option value="pending" {{ old('status', $evaluation->status) == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                        <option value="in_progress" {{ old('status', $evaluation->status) == 'in_progress' ? 'selected' : '' }}>{{ __('In Progress') }}</option>
                        <option value="completed" {{ old('status', $evaluation->status) == 'completed' ? 'selected' : '' }}>{{ __('Completed') }}</option>
                        <option value="cancelled" {{ old('status', $evaluation->status) == 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-12">
                    <label for="comments" class="form-label">{{ __('Comments') }}</label>
                    <textarea class="form-control @error('comments') is-invalid @enderror" id="comments" name="comments" rows="3">{{ old('comments', $evaluation->comments) }}</textarea>
                    @error('comments') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">{{ __('Criteria Scores') }}</div>
                <div class="card-body">
                    @if($criteria->count() > 0)
                        @foreach($criteria as $criterion)
                        @php
                            $detail = $evaluation->details->where('evaluation_criterion_id', $criterion->id)->first();
                        @endphp
                        <div class="row g-3 mb-2 align-items-center">
                            <div class="col-md-4">
                                <label class="form-label mb-0">{{ $criterion->name }} (max: {{ $criterion->max_score }})</label>
                            </div>
                            <div class="col-md-2">
                                <input type="number" class="form-control" name="scores[{{ $criterion->id }}]" placeholder="{{ __('Score') }}" min="0" max="{{ $criterion->max_score }}" value="{{ old('scores.' . $criterion->id, $detail->score ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="comments[{{ $criterion->id }}]" placeholder="{{ __('Comment for :name', ['name' => $criterion->name]) }}" value="{{ old('comments.' . $criterion->id, $detail->comment ?? '') }}">
                            </div>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">{{ __('No evaluation criteria configured. Please create criteria first.') }}</p>
                    @endif
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-check-lg"></i> {{ __('Update') }}
                </button>
                <a href="{{ route('evaluations.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
