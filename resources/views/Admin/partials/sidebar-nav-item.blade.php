@php
    $isActive = false;
    foreach($activeRoutes as $activeRoute) {
        if(request()->routeIs($activeRoute)) {
            $isActive = true;
            break;
        }
    }
    $activeClass = $isActive ? 'active' : '';
@endphp

<li class="nav-item mb-1">
    <a href="{{ route($route) }}"
       class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded {{ $activeClass }}"
       style="transition: all 0.2s ease; color: {{ $isActive ? '#fff' : '#a5d8ff' }}; {{ $isActive ? 'background: rgba(255,255,255,0.15);' : '' }}">
        <span style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;">
            {!! $icon !!}
        </span>
        <span class="fw-medium" style="font-size: 0.95rem;">{{ $label }}</span>
        @if(isset($badge) && $badge)
            <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 0.65rem; padding: 0.25em 0.6em;">{{ $badge }}</span>
        @endif
    </a>
</li>
