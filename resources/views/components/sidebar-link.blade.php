@props([
    'href' => '#',
    'icon' => 'bi-circle',
    'label' => '',
    'active' => false,
    'submenu' => [],
])

@php
    $hasSubmenu = count($submenu) > 0;
    $submenuId = 'submenu-' . \Illuminate\Support\Str::slug($label);
    $isSubmenuActive = false;
    if ($hasSubmenu) {
        foreach ($submenu as $sub) {
            $subActive = $sub['active'] ?? false;
            if ($subActive) { $isSubmenuActive = true; break; }
        }
    }
    $isActive = $active || $isSubmenuActive;
@endphp

<li class="nav-item-bpr">
    @if($hasSubmenu)
        <a href="#{{ $submenuId }}"
           class="nav-link-bpr {{ $isActive ? 'active' : '' }}"
           data-bs-toggle="collapse"
           role="button"
           aria-expanded="{{ $isSubmenuActive ? 'true' : 'false' }}">
            <i class="bi {{ $icon }}"></i>
            <span>{{ $label }}</span>
            <i class="bi bi-chevron-right submenu-arrow {{ $isSubmenuActive ? 'open' : '' }}"></i>
        </a>
        <div class="collapse submenu-bpr {{ $isSubmenuActive ? 'show' : '' }}" id="{{ $submenuId }}">
            <ul class="list-unstyled mb-0">
                @foreach($submenu as $sub)
                    @php
                        $subHref = $sub['href'] ?? '#';
                        $subLabel = $sub['label'] ?? '';
                        $subActive = $sub['active'] ?? false;
                    @endphp
                    <li>
                        <a href="{{ $subHref }}"
                           class="nav-link-bpr {{ $subActive ? 'active' : '' }}">
                            {{ $subLabel }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <a href="{{ $href }}"
           class="nav-link-bpr {{ $isActive ? 'active' : '' }}">
            <i class="bi {{ $icon }}"></i>
            <span>{{ $label }}</span>
        </a>
    @endif
</li>