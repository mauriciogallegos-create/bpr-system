@extends('layouts.app')

@section('title', $role->name)

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ $role->name }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">{{ __('Roles') }}</a></li>
                    <li class="breadcrumb-item active">{{ $role->name }}</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Role Information') }}</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 140px;">{{ __('Name') }}</th>
                        <td>{{ $role->name }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Guard') }}</th>
                        <td><span class="badge bg-secondary">{{ $role->guard_name }}</span></td>
                    </tr>
                    <tr>
                        <th>{{ __('Created') }}</th>
                        <td>{{ $role->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('Updated') }}</th>
                        <td>{{ $role->updated_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card mb-3">
            <div class="card-header">{{ __('Users with this Role') }}</div>
            <div class="card-body">
                @if($role->users->count())
                    <ul class="list-group list-group-flush">
                        @foreach($role->users as $user)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            {{ $user->name }}
                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">{{ __('No users assigned to this role.') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header">{{ __('Permissions') }} ({{ $role->permissions->count() }})</div>
    <div class="card-body">
        @php
            $grouped = $role->permissions->groupBy(function($perm) {
                return explode('.', $perm->name)[0] ?? 'general';
            });
        @endphp
        @if($grouped->count())
            <div class="row g-3">
                @foreach($grouped as $group => $perms)
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-header py-2 fw-semibold">{{ __(ucfirst($group)) }}</div>
                        <div class="card-body py-2">
                            @foreach($perms as $perm)
                            <span class="badge bg-primary mb-1">{{ $perm->name }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-muted mb-0">{{ __('No permissions assigned.') }}</p>
        @endif
    </div>
</div>

<div class="d-flex gap-2">
    <a href="{{ route('roles.edit', $role) }}" class="btn btn-bpr-primary">
        <i class="bi bi-pencil"></i> {{ __('Edit') }}
    </a>
    <button type="button" class="btn btn-danger"
        onclick="confirmDialog(
            '{{ __('Delete Role') }}',
            '{{ __('Are you sure you want to delete :name?', ['name' => $role->name]) }}',
            function() { document.getElementById('delete-form').submit(); }
        )">
        <i class="bi bi-trash"></i> {{ __('Delete') }}
    </button>
    <a href="{{ route('roles.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
</div>

<form id="delete-form" action="{{ route('roles.destroy', $role) }}" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection
