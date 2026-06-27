@extends('layouts.app')

@section('title', __('Notifications'))

@section('content')
<div class="bpr-page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h1>{{ __('Notifications') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                    <li class="breadcrumb-item active">{{ __('Notifications') }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <button type="button" class="btn btn-bpr-primary" id="markAllReadBtn">
                <i class="bi bi-check-all"></i> {{ __('Mark All as Read') }}
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="list-group list-group-flush" id="notificationsList">
            @forelse($notifications as $notification)
            @php
                $data = $notification->data ?? [];
                $icon = $data['icon'] ?? 'bi-bell';
                $color = $data['color'] ?? 'primary';
                $title = $data['title'] ?? $data['subject'] ?? __('Notification');
                $message = $data['message'] ?? $data['body'] ?? '';
                $isRead = !is_null($notification->read_at);
                $time = $notification->created_at->diffForHumans();
            @endphp
            <div class="list-group-item list-group-item-action d-flex align-items-start gap-3 py-3 notification-item {{ $isRead ? '' : 'bg-light' }}" data-id="{{ $notification->id }}">
                <span class="text-{{ $color }} fs-4 mt-1">
                    <i class="bi {{ $icon }}"></i>
                </span>
                <div class="flex-grow-1 min-width-0">
                    <div class="d-flex justify-content-between align-items-start">
                        <h6 class="mb-1 {{ $isRead ? '' : 'fw-bold' }}">{{ $title }}</h6>
                        <small class="text-muted text-nowrap ms-2">{{ $time }}</small>
                    </div>
                    <p class="mb-1 text-muted small">{{ $message }}</p>
                    @if(!$isRead)
                    <button type="button" class="btn btn-sm btn-outline-secondary mark-read-btn" data-id="{{ $notification->id }}">
                        {{ __('Mark as read') }}
                    </button>
                    @endif
                </div>
                @if(!$isRead)
                <span class="badge-dot bg-primary mt-2" style="width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;"></span>
                @endif
            </div>
            @empty
            <div class="text-center text-muted py-5">
                <i class="bi bi-bell-slash fs-1 d-block mb-2"></i>
                {{ __('No notifications.') }}
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.mark-read-btn').on('click', function() {
            var id = $(this).data('id');
            var item = $(this).closest('.notification-item');
            $.ajax({
                url: '/notifications/' + id + '/read',
                type: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    item.find('.badge-dot').remove();
                    item.find('.mark-read-btn').remove();
                    item.removeClass('bg-light');
                    item.find('h6').removeClass('fw-bold');
                }
            });
        });

        $('#markAllReadBtn').on('click', function() {
            $.ajax({
                url: '/notifications/read-all',
                type: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function() {
                    $('.notification-item').each(function() {
                        $(this).find('.badge-dot').remove();
                        $(this).find('.mark-read-btn').remove();
                        $(this).removeClass('bg-light');
                        $(this).find('h6').removeClass('fw-bold');
                    });
                }
            });
        });
    });
</script>
@endpush
