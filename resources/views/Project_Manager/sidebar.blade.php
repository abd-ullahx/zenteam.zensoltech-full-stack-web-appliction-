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
                <a href="/project_manager/dashboard"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/dashboard') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <li>
                <a href="/project_manager/project"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/project*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-briefcase"></i> Projects
                </a>
            </li>

            <!-- <li>
                <a href="/project_manager/task"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/task*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-tasks"></i> Tasks
                </a>
            </li> -->

            <li>
                <a href="/project_manager/team"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/team*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-users"></i> Team
                </a>
            </li>

            <li>
                <a href="/project_manager/Dailytask"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/Dailytask*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-file-alt"></i> Daily Task Updates
                </a>
            </li>

            <li>
                <a href="/project_manager/attendance"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/attendance*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-user-check"></i> My Attendance
                </a>
            </li>

            <li>
                <a href="/project_manager/leave"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/leave*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-calendar-day"></i> Leave Management
                </a>
            </li>

            <li>
                <a href="/project_manager/markattendance"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/markattendance*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-clipboard-check"></i> Mark Attendance
                </a>
            </li>

            <li>
                <a href="/project_manager/report"
                   class="flex items-center gap-3 px-5 py-3 
                   {{ request()->is('project_manager/report*') ? 'bg-white/10 border-l-4 border-white' : 'hover:bg-white/10 transition' }}">
                    <i class="fas fa-chart-line"></i> Reports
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
</script>