@php
    $title = $title ?? '';
    $value = $value ?? '0';
    $icon = $icon ?? 'bi-people';
    $color = $color ?? 'primary';
    $link = $link ?? null;
    $percentage = $percentage ?? null;
    $id = $id ?? '';
    $borderClass = 'border-left-' . $color;
    $bgClass = 'bg-soft-' . $color;
    $cardId = $id ?: 'kpi-' . \Illuminate\Support\Str::slug($title);
@endphp

<div class="card kpi-card {{ $borderClass }}" id="{{ $cardId }}">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            <div class="kpi-icon {{ $bgClass }}">
                <i class="bi {{ $icon }}"></i>
            </div>
            <div class="flex-grow-1 min-width-0">
                <div class="kpi-label">{{ $title }}</div>
                <div class="kpi-value">{{ $value }}</div>
                @if($percentage !== null)
                    <div class="kpi-percentage">
                        @if($percentage > 0)
                            <span class="text-success">
                                <i class="bi bi-arrow-up"></i> {{ $percentage }}%
                            </span>
                        @elseif($percentage < 0)
                            <span class="text-danger">
                                <i class="bi bi-arrow-down"></i> {{ abs($percentage) }}%
                            </span>
                        @else
                            <span class="text-muted">
                                <i class="bi bi-dash"></i> 0%
                            </span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        @if($link)
            <a href="{{ $link }}" class="stretched-link"></a>
        @endif
    </div>
</div>