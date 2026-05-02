<!-- ================= NAVBAR ================= -->
<nav class="fixed top-0 left-0 right-0 h-[75px] flex items-center justify-between px-6 
            bg-gradient-to-r from-[#317764] to-[#23428E] z-50 shadow">

    <!-- Logo -->
    <div class="flex items-center gap-3">
        <div class="bg-white rounded-lg p-1 shadow w-10 h-10 flex items-center justify-center">
            <img src="{{ asset('images/zenteams-icon-smaller.png') }}">
        </div>
        <div>
            <h1 class="text-white font-bold text-sm">Zen Teams</h1>
            <p class="text-white/70 text-[10px] uppercase">Zenson Project</p>
        </div>
    </div>

    <!-- Notifications -->
    <div class="flex items-center gap-3 relative">
        <button onclick="toggleNotificationDropdown()" 
                class="relative bg-white/10 p-2 rounded-full border border-white/10 hover:bg-white/20 transition">
            <i class="fas fa-bell text-white"></i>
            @if(auth()->user()->notifications()->unread()->count() > 0)
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                    {{ auth()->user()->notifications()->unread()->count() > 9 ? '9+' : auth()->user()->notifications()->unread()->count() }}
                </span>
            @endif
        </button>

        <!-- Notification Dropdown -->
        <div id="notificationDropdown" class="hidden absolute right-0 top-12 w-80 bg-white rounded-lg shadow-lg max-h-96 overflow-hidden">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                <h3 class="font-semibold text-gray-800">Notifications</h3>
            </div>
            <div class="max-h-64 overflow-y-auto">
                @php
                    $notifications = auth()->user()->notifications()->latest()->limit(10)->get();
                @endphp
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                        <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50 {{ !$notification->is_read ? 'bg-blue-50' : '' }}">
                            <div class="flex items-start gap-3">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $notification->title }}</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $notification->message }}</p>
                                    <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                                </div>
                                @if(!$notification->is_read)
                                    <button onclick="markAsRead({{ $notification->id }})" class="text-blue-500 hover:text-blue-700">
                                        <i class="fas fa-check text-xs"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-bell-slash text-2xl mb-2"></i>
                        <p class="text-sm">No notifications</p>
                    </div>
                @endif
            </div>
            <div class="bg-gray-50 px-4 py-2 border-t border-gray-200">
                <a href="/admin/notifications" class="text-sm text-blue-600 hover:text-blue-800 font-medium">View all notifications</a>
            </div>
        </div>
    </div>

    <!-- Profile -->
    <div class="flex items-center gap-3 relative">
        <button onclick="toggleDropdown()" 
                class="flex items-center gap-3 bg-white/10 px-3 py-1 rounded-full border border-white/10">
            
            <div class="hidden sm:block text-right">
                <p class="text-white text-xs font-semibold">{{ Auth::user()->name }}</p>
                <p class="text-white/60 text-[10px]">{{ now()->format('h:i A') }}</p>
            </div>

            <div class="bg-white w-9 h-9 rounded-full flex items-center justify-center">
                <i class="fas fa-user-tie text-black"></i>
            </div>
        </button>

        <!-- Dropdown -->
        <div id="dropdownMenu" class="hidden absolute right-0 top-12 w-40 bg-white rounded shadow">
            <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">My Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-gray-100">
                    Logout
                </button>
            </form>
        </div>

        <!-- Mobile Toggle -->
        <button onclick="toggleSidebar()" class="lg:hidden text-white text-xl">
            ☰
        </button>
    </div>
</nav>

<!-- ================= SIDEBAR ================= -->
<div id="sidebar"
     class="fixed top-[75px] left-0 w-[280px] h-full 
            bg-gradient-to-b from-[#01193d] to-[#01193b] 
            text-white transform lg:translate-x-0 -translate-x-full 
            transition duration-300 z-40">

    <div class="flex flex-col h-full">

        <ul class="flex-1 mt-4 space-y-1">

            <li>
                <a href="/admin/dashboard"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/dashboard') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="/admin/user"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/user*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>

            <!-- <li>
                <a href="/admin/role"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/role*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-user-shield"></i> Role & Permissions
                </a>
            </li> -->

            <li>
                <a href="/admin/condidates"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/condidates*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-user-tie"></i> Candidates
                </a>
            </li>

            <li>
                <a href="/admin/approval"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/approval*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-file-signature"></i> Approvals
                </a>
            </li>

            <li>
                <a href="/admin/workflow"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/workflow*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-project-diagram"></i> WorkFlow
                </a>
            </li>

            <li>
                <a href="/admin/attendance"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/attendance*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-user-check"></i> Attendance
                </a>
            </li>

            <li>
                <a href="/admin/leavea"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/leavea*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-user-clock"></i> Leaves
                </a>
            </li>

            <li>
                <a href="/admin/reports"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/reports*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            </li>

            <li>
                <a href="/admin/auditlog"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/auditlog*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-clipboard-list"></i> Audit log
                </a>
            </li>

            <li>
                <a href="/admin/setting"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('admin/setting*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10' }}">
                    <i class="fas fa-cog"></i> Setting
                </a>
            </li>

        </ul>

        <!-- Footer -->
        <div class="p-4 text-xs text-white/60">
            v2.4.0-PRO
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}

function toggleDropdown() {
    const menu = document.getElementById('dropdownMenu');
    menu.classList.toggle('hidden');
}

function toggleNotificationDropdown() {
    const dropdown = document.getElementById('notificationDropdown');
    dropdown.classList.toggle('hidden');
    
    // Close other dropdowns
    document.getElementById('dropdownMenu').classList.add('hidden');
}

function markAsRead(notificationId) {
    fetch(`/admin/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationButton = event.target.closest('button[onclick="toggleNotificationDropdown()"]');
    const profileDropdown = document.getElementById('dropdownMenu');
    const profileButton = event.target.closest('button[onclick="toggleDropdown()"]');
    
    if (!notificationButton && !notificationDropdown.contains(event.target)) {
        notificationDropdown.classList.add('hidden');
    }
    
    if (!profileButton && !profileDropdown.contains(event.target)) {
        profileDropdown.classList.add('hidden');
    }
});
</script>

<!-- Include admin.js for admin-specific functionality -->
<script src="{{ asset('js/shared/notifications.js') }}"></script>
<script src="{{ asset('js/admin.js') }}"></script>

</body>
</html>