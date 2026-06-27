@extends('layouts.app')

@section('title', __('Settings'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Settings') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Settings') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<form action="{{ route('settings.update') }}" method="POST">
    @csrf
    @method('PUT')

    @forelse($settings as $group => $groupSettings)
    <div class="card mb-3">
        <div class="card-header">
            <i class="bi bi-gear me-2"></i>{{ __(ucfirst($group)) }}
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($groupSettings as $setting)
                <div class="col-md-6">
                    <label for="setting_{{ $setting->key }}" class="form-label">{{ $setting->label ?? __(ucwords(str_replace('_', ' ', $setting->key))) }}</label>
                    <input type="text" class="form-control @error('settings.' . $setting->key) is-invalid @enderror"
                        id="setting_{{ $setting->key }}"
                        name="settings[{{ $setting->key }}]"
                        value="{{ old('settings.' . $setting->key, $setting->value) }}">
                    @error('settings.' . $setting->key) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($setting->description)
                    <div class="form-text">{{ $setting->description }}</div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @empty
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
            {{ __('No settings configured.') }}
        </div>
    </div>
    @endforelse

    @if($settings->isNotEmpty())
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-bpr-primary">
            <i class="bi bi-check-lg"></i> {{ __('Save Settings') }}
        </button>
    </div>
    @endif
</form>
@endsection
