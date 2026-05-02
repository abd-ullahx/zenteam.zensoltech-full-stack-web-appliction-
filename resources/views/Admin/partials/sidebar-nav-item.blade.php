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
       class="nav-link d-flex align-items-center gap-3 py-3 px-3 rounded text-white-50 {{ $activeClass }}"
       style="transition: all 0.2s ease; {{ $isActive ? 'background: rgba(255,255,255,0.1); color: white !important; border-left: 3px solid #fff;' : '' }}">
        <span style="width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;">
            {!! $icon !!}
        </span>
        <span class="small fw-medium">{{ $label }}</span>
        @if(isset($badge) && $badge)
            <span class="badge bg-danger ms-auto rounded-pill" style="font-size: 0.65rem; padding: 0.25em 0.6em;">{{ $badge }}</span>
        @endif
    </a>
</li>
