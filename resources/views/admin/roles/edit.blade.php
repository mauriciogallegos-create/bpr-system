@extends('layouts.app')

@section('title', __('Edit Role'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Edit Role') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">{{ __('Roles') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Edit') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">{{ __('Edit Role - :name', ['name' => $role->name]) }}</div>
    <div class="card-body">
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">{{ __('Role Name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="guard_name" class="form-label">{{ __('Guard Name') }}</label>
                    <input type="text" class="form-control @error('guard_name') is-invalid @enderror" id="guard_name" name="guard_name" value="{{ old('guard_name', $role->guard_name) }}">
                    @error('guard_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('Permissions') }}</label>
                @php
                    $rolePermIds = $role->permissions->pluck('id')->toArray();
                    $grouped = $permissions->groupBy(function($perm) {
                        return explode('.', $perm->name)[0] ?? 'general';
                    });
                @endphp
                <div class="row g-3">
                    @foreach($grouped as $group => $perms)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                            <div class="card-header py-2">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input perm-group-check" id="group_{{ \Illuminate\Support\Str::slug($group) }}" data-group="{{ $group }}">
                                    <label class="form-check-label fw-semibold" for="group_{{ \Illuminate\Support\Str::slug($group) }}">{{ __(ucfirst($group)) }}</label>
                                </div>
                            </div>
                            <div class="card-body py-2">
                                @foreach($perms as $perm)
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input perm-check" name="permissions[]" value="{{ $perm->id }}" id="perm_{{ $perm->id }}" data-group="{{ $group }}"
                                        {{ in_array($perm->id, old('permissions', $rolePermIds)) ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="perm_{{ $perm->id }}">{{ $perm->name }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @error('permissions') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-bpr-primary">
                    <i class="bi bi-check-lg"></i> {{ __('Update') }}
                </button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.perm-group-check').on('change', function() {
            var group = $(this).data('group');
            $('.perm-check[data-group="' + group + '"]').prop('checked', $(this).is(':checked'));
        });

        $('.perm-check').on('change', function() {
            var group = $(this).data('group');
            var total = $('.perm-check[data-group="' + group + '"]').length;
            var checked = $('.perm-check[data-group="' + group + '"]:checked').length;
            $('.perm-group-check[data-group="' + group + '"]').prop('checked', total === checked);
        });

        $('.perm-group-check').each(function() {
            var group = $(this).data('group');
            var total = $('.perm-check[data-group="' + group + '"]').length;
            var checked = $('.perm-check[data-group="' + group + '"]:checked').length;
            $(this).prop('checked', total === checked);
        });
    });
</script>
@endpush
