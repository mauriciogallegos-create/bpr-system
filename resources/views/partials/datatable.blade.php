@php
    $id = $id ?? 'dataTable';
    $columns = $columns ?? [];
    $route = $route ?? '';
    $createRoute = $createRoute ?? null;
    $title = $title ?? '';
    $filters = $filters ?? null;
@endphp

<div class="card">
    @if($title || $createRoute)
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            @if($title)
                <span>{{ $title }}</span>
            @endif
            @if($createRoute)
                <a href="{{ $createRoute }}" class="btn btn-sm btn-bpr-primary">
                    <i class="bi bi-plus-lg me-1"></i> {{ __('Create New') }}
                </a>
            @endif
        </div>
    @endif
    <div class="card-body">
        {{ $filters ?? '' }}

        <div class="table-responsive">
            <table id="{{ $id }}" class="table table-hover w-100" style="font-size:0.875rem;">
                <thead>
                    <tr>
                        @foreach($columns as $col)
                            <th>{{ $col['label'] }}</th>
                        @endforeach
                        @if(isset($actions) && $actions)
                            <th style="width:100px;">{{ __('Actions') }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    {{ $slot ?? '' }}
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var table = $('#{{ $id }}');

        @if($route)
        // AJAX source
        table.DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ $route }}',
                type: 'GET',
                error: function(xhr, error, thrown) {
                    console.warn('DataTable error:', error);
                }
            },
            columns: [
                @foreach($columns as $col)
                    {
                        data: '{{ $col['data'] }}',
                        name: '{{ $col['name'] ?? $col['data'] }}',
                        orderable: {{ ($col['orderable'] ?? true) ? 'true' : 'false' }},
                        searchable: {{ ($col['searchable'] ?? true) ? 'true' : 'false' }},
                        @if(isset($col['className']))
                        className: '{{ $col['className'] }}',
                        @endif
                        @if(isset($col['render']))
                        render: {{ $col['render'] }},
                        @endif
                    },
                @endforeach
                @if(isset($actions) && $actions)
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                    },
                @endif
            ],
            responsive: true,
            language: {
                search: '<i class="bi bi-search me-1"></i>',
                searchPlaceholder: '{{ __("Search...") }}',
                lengthMenu: '{{ __("_MENU_ records per page") }}',
                info: '{{ __("Showing _START_ to _END_ of _TOTAL_ entries") }}',
                infoEmpty: '{{ __("No entries found") }}',
                infoFiltered: '{{ __("(filtered from _MAX_ total entries)") }}',
                zeroRecords: '{{ __("No matching records found") }}',
                paginate: {
                    first: '<i class="bi bi-chevron-double-left"></i>',
                    previous: '<i class="bi bi-chevron-left"></i>',
                    next: '<i class="bi bi-chevron-right"></i>',
                    last: '<i class="bi bi-chevron-double-right"></i>',
                }
            },
            dom: '<"row g-3 mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row g-3 mt-2"<"col-md-6"i><"col-md-6"p>>',
            pageLength: 25,
            @if(isset($order))
            order: {{ json_encode($order) }},
            @endif
        });
        @else
        // Static data
        table.DataTable({
            responsive: true,
            language: {
                search: '<i class="bi bi-search me-1"></i>',
                searchPlaceholder: '{{ __("Search...") }}',
                lengthMenu: '{{ __("_MENU_ records per page") }}',
                info: '{{ __("Showing _START_ to _END_ of _TOTAL_ entries") }}',
                infoEmpty: '{{ __("No entries found") }}',
                infoFiltered: '{{ __("(filtered from _MAX_ total entries)") }}',
                zeroRecords: '{{ __("No matching records found") }}',
                paginate: {
                    first: '<i class="bi bi-chevron-double-left"></i>',
                    previous: '<i class="bi bi-chevron-left"></i>',
                    next: '<i class="bi bi-chevron-right"></i>',
                    last: '<i class="bi bi-chevron-double-right"></i>',
                }
            },
            dom: '<"row g-3 mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row g-3 mt-2"<"col-md-6"i><"col-md-6"p>>',
            pageLength: 25,
        });
        @endif
    });
</script>
@endpush