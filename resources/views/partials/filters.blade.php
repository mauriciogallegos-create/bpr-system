@php
    $filters = $filters ?? [];
    $id = $id ?? 'filterForm';
@endphp

<div class="card mb-3">
    <div class="card-body py-3">
        <form id="{{ $id }}" class="row g-2 align-items-end">
            @foreach($filters as $filter)
                @php
                    $name = $filter['name'] ?? '';
                    $type = $filter['type'] ?? 'text';
                    $label = $filter['label'] ?? ucfirst(str_replace('_', ' ', $name));
                    $placeholder = $filter['placeholder'] ?? __('Search :label...', ['label' => $label]);
                    $options = $filter['options'] ?? [];
                    $value = $filter['value'] ?? (request()->get($name) ?? '');
                    $colClass = $filter['col'] ?? 'col-md-3 col-sm-6';
                @endphp

                <div class="{{ $colClass }}">
                    <label for="filter_{{ $name }}" class="form-label form-label-sm small mb-1">{{ $label }}</label>

                    @if($type === 'select' || $type === 'dropdown')
                        <select name="{{ $name }}" id="filter_{{ $name }}" class="form-select form-select-sm">
                            <option value="">{{ __('-- All --') }}</option>
                            @foreach($options as $optValue => $optLabel)
                                <option value="{{ $optValue }}" {{ $value == $optValue ? 'selected' : '' }}>
                                    {{ $optLabel }}
                                </option>
                            @endforeach
                        </select>

                    @elseif($type === 'date')
                        <input type="date" name="{{ $name }}" id="filter_{{ $name }}"
                               class="form-control form-control-sm" value="{{ $value }}">

                    @elseif($type === 'daterange')
                        <div class="input-group input-group-sm">
                            <input type="date" name="{{ $name }}_from" id="filter_{{ $name }}_from"
                                   class="form-control" value="{{ request()->get($name . '_from') }}" placeholder="{{ __('From') }}">
                            <span class="input-group-text">-</span>
                            <input type="date" name="{{ $name }}_to" id="filter_{{ $name }}_to"
                                   class="form-control" value="{{ request()->get($name . '_to') }}" placeholder="{{ __('To') }}">
                        </div>

                    @elseif($type === 'checkbox')
                        <div class="form-check form-switch mt-2">
                            <input type="checkbox" name="{{ $name }}" id="filter_{{ $name }}"
                                   class="form-check-input" value="1" {{ $value ? 'checked' : '' }}>
                        </div>

                    @else
                        <input type="text" name="{{ $name }}" id="filter_{{ $name }}"
                               class="form-control form-control-sm"
                               placeholder="{{ $placeholder }}"
                               value="{{ $value }}">
                    @endif
                </div>
            @endforeach

            {{-- Action Buttons --}}
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-bpr-primary">
                    <i class="bi bi-funnel me-1"></i> {{ __('Filter') }}
                </button>
                <button type="reset" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-x-circle me-1"></i> {{ __('Clear') }}
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var filterForm = document.getElementById('{{ $id }}');

        if (filterForm) {
            filterForm.addEventListener('reset', function(e) {
                // Allow native reset to clear fields
                setTimeout(function() {
                    // Trigger filter reload after reset
                    var event = new Event('submit');
                    filterForm.dispatchEvent(event);
                }, 50);
            });

            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();

                var formData = new FormData(filterForm);
                var params = new URLSearchParams();

                for (var pair of formData.entries()) {
                    if (pair[1] !== '' && pair[1] !== null) {
                        params.append(pair[0], pair[1]);
                    }
                }

                var queryString = params.toString();
                var url = window.location.pathname + (queryString ? '?' + queryString : '');
                window.location.href = url;
            });

            // Auto-submit on select change if configured
            filterForm.querySelectorAll('select[data-auto-submit]').forEach(function(select) {
                select.addEventListener('change', function() {
                    filterForm.dispatchEvent(new Event('submit'));
                });
            });
        }
    });
</script>
@endpush