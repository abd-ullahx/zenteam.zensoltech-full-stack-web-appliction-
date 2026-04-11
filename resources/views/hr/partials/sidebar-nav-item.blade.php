@php
    // Handle activeRoutes as array - spread it for routeIs
    $activeRoutesList = $activeRoutes ?? ($item['activeRoutes'] ?? []);
    $isActive = is_array($activeRoutesList) 
        ? request()->routeIs(...$activeRoutesList) 
        : request()->routeIs($activeRoutesList);
    $routeName = $route ?? ($item['route'] ?? '#');
    $iconSvg = $icon ?? ($item['icon'] ?? '');
    $labelText = $label ?? ($item['label'] ?? '');
    $indicatorFlag = $indicator ?? ($item['indicator'] ?? false);
    $badgeCount = $badge ?? ($item['badge'] ?? null);
    $mobileClasses = $mobile ? 'py-3' : 'py-2 px-3 mb-1 rounded';
    $baseClasses = $mobile ? '' : 'gap-2';
    $activeStyle = $isActive ? 'background: #2C4C7C; color: white !important;' : '';
@endphp

<li class="nav-item {{ $mobile ? '' : 'mb-1' }}">
    <a class="nav-link d-flex align-items-center {{ $baseClasses }} {{ $mobileClasses }} {{ $isActive ? 'active' : '' }}"
       href="{{ route($routeName) }}"
       style="color: #C0D0E6; {{ $activeStyle }}">
        {!! $iconSvg !!}
        <span>{{ $labelText }}</span>
        @if($badgeCount)
            <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 10px; min-width: 20px; height: 20px; display: flex; align-items: center; justify-content: center;">{{ $badgeCount }}</span>
        @endif
        @if($indicatorFlag)
            <i class="fas fa-circle text-success ms-auto" style="font-size: 8px;"></i>
        @endif
    </a>
</li>
