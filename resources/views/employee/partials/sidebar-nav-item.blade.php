@php
    // Handle activeRoutes as array - spread it for routeIs
    $isActive = is_array($activeRoutes) 
        ? request()->routeIs(...$activeRoutes) 
        : request()->routeIs($activeRoutes);
    $mobileClasses = $mobile ? 'py-3' : 'py-2 px-3 mb-1 rounded';
    $baseClasses = $mobile ? '' : 'gap-2';
    $activeStyle = $isActive ? 'background: #2C4C7C; color: white;' : '';
    $showIndicator = $indicator && $hasOfferLetter;
    $badgeCount = $badge ?? null;
@endphp

<li class="nav-item {{ $mobile ? '' : 'mb-1' }}">
    <a class="nav-link d-flex align-items-center {{ $baseClasses }} {{ $mobileClasses }} {{ $isActive ? 'active' : '' }}"
       href="{{ route($route) }}"
       style="color: {{ $showIndicator ? '#10B981' : '#C0D0E6' }}; {{ $activeStyle }}">
        {!! $icon !!}
        <span>{{ $label }}</span>
        @if($badgeCount)
            <span class="badge bg-danger ms-auto" style="font-size: 10px; padding: 4px 8px;">{{ $badgeCount }}</span>
        @elseif($showIndicator)
            <i class="fas fa-circle text-success ms-auto" style="font-size: 8px;"></i>
        @endif
    </a>
</li>
