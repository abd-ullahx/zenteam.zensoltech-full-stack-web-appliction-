<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Projects</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content" x-data="{ createModal: false, detailModal: false, selectedProject: null, activeTab: 'details' }">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <div>
                <h1 class="fs-2 fw-bold text-dark mb-1">Projects</h1>
                <p class="text-muted mb-0">Manage and track all your active initiatives</p>
            </div>

            <button @click="createModal = true" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Project
            </button>
        </div>

        <!-- Projects Grid -->
        <div class="row g-4">
            @foreach($projects as $project)
            @if($project)
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div @click="selectedProject = {{ json_encode($project) }}; detailModal = true; activeTab = 'details'" 
                     class="card h-100 border-0 shadow-sm cursor-pointer hover-shadow transition-all">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title fw-bold text-dark mb-0">{{ $project->name }}</h5>
                            <span class="badge 
                                @if($project->status == 'active') bg-success-subtle text-success
                                @elseif($project->status == 'on_hold') bg-warning-subtle text-warning
                                @elseif($project->status == 'completed') bg-primary-subtle text-primary
                                @else bg-secondary-subtle text-secondary
                                @endif">
                                {{ strtoupper($project->status) }}
                            </span>
                        </div>

                        <p class="card-text text-muted mb-4">
                            {{ Str::limit($project->description, 100) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center text-muted small">
                            <span>
                                <i class="far fa-calendar-alt me-1"></i>
                                {{ $project->start_date }}
                            </span>
                            <span>{{ $project->team_size }} members</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            @endforeach
        </div>

        <div x-show="detailModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
            
            <div @click.away="detailModal = false" 
                 class="bg-white rounded-3xl w-full max-w-xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="p-6 flex justify-between items-start border-b border-slate-100 bg-white z-10">
                    <div>
                        <h2 class="text-xl font-bold text-slate-800" x-text="selectedProject?.name">Design System</h2>
                        <p class="text-sm text-slate-400" x-text="(selectedProject?.team_size || 0) + ' total team members'"></p>
                    </div>
                    <button @click="detailModal = false" class="text-slate-400 hover:text-slate-600 p-1 hover:bg-slate-50 rounded-lg transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="flex border-b border-slate-100 bg-white shrink-0">
                    <button @click="activeTab = 'details'" 
                            :class="activeTab === 'details' ? 'border-blue-600 text-blue-600 bg-blue-50/30' : 'border-transparent text-slate-400 hover:text-slate-600'"
                            class="flex-1 py-4 text-sm font-bold border-b-2 transition-all">
                        Project Details
                    </button>
                    <button @click="activeTab = 'updates'" 
                            :class="activeTab === 'updates' ? 'border-blue-600 text-blue-600 bg-blue-50/30' : 'border-transparent text-slate-400 hover:text-slate-600'"
                            class="flex-1 py-4 text-sm font-bold border-b-2 transition-all flex items-center justify-center gap-2">
                        Project Updates
                        <span class="bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full">6</span>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto">
                    
                    <div x-show="activeTab === 'details'" class="p-8 space-y-8">
                        <div>
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-3">Project Status</label>
                            <span class="bg-emerald-50 text-emerald-600 text-xs font-bold px-4 py-2 rounded-xl border border-emerald-100 inline-flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                On Track
                            </span>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-2">About Project</label>
                            <p class="text-slate-600 leading-relaxed" x-text="selectedProject?.description"></p>
                        </div>

                        <div>
                            <div class="flex justify-between items-end mb-3">
                                <label class="text-xs font-bold text-slate-400 uppercase tracking-widest">Execution Progress</label>
                                <span class="text-sm font-black text-slate-800">85%</span>
                            </div>
                            <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden p-0.5 border border-slate-50">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 h-full rounded-full" style="width: 85%"></div>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-4">Assigned Team</label>
                            <div class="flex items-center gap-3">
                                <div class="flex -space-x-3">
                                    <template x-for="(init, index) in ['SJ', 'MC', 'ER', 'DL', 'JM']">
                                        <div :class="`w-10 h-10 rounded-full border-2 border-white flex items-center justify-center text-[11px] font-bold text-white uppercase shadow-sm
                                            ${index % 3 == 0 ? 'bg-blue-500' : (index % 3 == 1 ? 'bg-indigo-500' : 'bg-purple-500')}`" 
                                            x-text="init"></div>
                                    </template>
                                </div>
                                <button class="w-10 h-10 rounded-full border-2 border-dashed border-slate-200 flex items-center justify-center text-slate-400 hover:border-blue-400 hover:text-blue-500 hover:bg-blue-50 transition-all active:scale-90">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-8 pt-4 border-t border-slate-50">
                            <div class="space-y-1">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Timeline End</span>
                                <p class="font-bold text-slate-700" x-text="selectedProject?.end_date || 'Apr 15, 2026'"></p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Total Resource</span>
                                <p class="font-bold text-blue-600" x-text="(selectedProject?.team_size || 0) + ' Developers'"></p>
                            </div>
                        </div>
                    </div>

                    <div x-show="activeTab === 'updates'" class="bg-white min-h-full">
                        <div class="p-6 space-y-8">
                            <div class="flex gap-4 group/msg">
                                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shrink-0 border border-blue-200">SJ</div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm text-slate-800">Sarah Johnson</span>
                                        <span class="text-[10px] text-slate-400">10:30 AM</span>
                                        <span class="bg-emerald-100 text-emerald-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-tighter">Update</span>
                                    </div>
                                    <p class="text-sm text-slate-600 leading-relaxed">Just completed the authentication module. Working on the payment integration next. Should be done by end of week.</p>
                                </div>
                            </div>

                            <div class="flex gap-4 group/msg">
                                <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0 border border-indigo-200">MC</div>
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm text-slate-800">Michael Chen</span>
                                        <span class="text-[10px] text-slate-400">9:15 AM</span>
                                        <span class="bg-emerald-100 text-emerald-700 text-[9px] font-black px-1.5 py-0.5 rounded uppercase tracking-tighter">Update</span>
                                    </div>
                                    <p class="text-sm text-slate-600 leading-relaxed">API endpoints for user management are ready. Documentation is updated in Swagger. Frontend team can start integration.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100 shrink-0">
                    <div x-show="activeTab === 'updates'" class="p-4 bg-slate-50/50">
                        <div class="relative flex items-center">
                            <input type="text" placeholder="Share your progress update..." 
                                   class="w-full py-3.5 pl-5 pr-28 bg-white border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none shadow-sm transition-all">
                            <button class="absolute right-2 bg-blue-600 text-white px-5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 hover:bg-blue-700 transition-all active:scale-95 shadow-lg shadow-blue-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                Send
                            </button>
                        </div>
                    </div>

                    <div x-show="activeTab === 'details'" class="p-6 bg-slate-50/50 flex gap-3">
                        <button class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-xl hover:bg-blue-700 transition-all shadow-lg shadow-blue-100 active:scale-[0.98]">Edit Project</button>
                        <button @click="detailModal = false" class="flex-1 bg-white text-slate-600 border border-slate-200 font-bold py-3 rounded-xl hover:bg-slate-50 transition-colors">Close Details</button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="createModal" 
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="scale-95 opacity-0"
     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-sm p-4">

    <div @click.away="createModal = false"
         class="bg-white rounded-3xl w-full max-w-md p-8 shadow-2xl"
         x-data="{ showMembers: false }">

        <h3 class="text-2xl font-black text-slate-800 mb-6 tracking-tight">
            New Project
        </h3>

        <form method="POST" action="{{ route('manager.project.store') }}" class="space-y-4">
            @csrf

            <!-- Project Title -->
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">
                    Project Title
                </label>
                <input name="name" type="text" placeholder="e.g. Mobile App Redesign" required
                    class="w-full p-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all">
            </div>

            <!-- Description -->
            <div>
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">
                    Brief Description
                </label>
                <textarea name="description" placeholder="Project goals and scope..." rows="3"
                    class="w-full p-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"></textarea>
            </div>

            <!-- Dates -->
            <div class="grid grid-cols-2 gap-4">
                <input name="start_date" type="date" required
                    class="p-3.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">

                <input name="end_date" type="date"
                    class="p-3.5 border border-slate-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <!-- ADD TEAM MEMBER BUTTON -->
            <div>
                <button type="button"
                    @click="showMembers = !showMembers"
                    class="w-full border border-slate-200 px-4 py-3.5 rounded-xl font-bold text-slate-700 hover:bg-slate-50 transition-all">
                    + Add Team Member
                </button>

                <!-- Dropdown -->
                <div x-show="showMembers" class="mt-3">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">
                        Select Employees
                    </label>

                    <select name="team_members[]" multiple
                        class="w-full p-3.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">

                  @foreach($employees as $employee)
    <option value="{{ $employee->id }}">
        {{ $employee->name }}
    </option>
@endforeach

                    </select>

                    <p class="text-xs text-slate-400 mt-1">
                        Hold CTRL (Windows) / CMD (Mac) for multiple selection
                    </p>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex gap-3 pt-4">
                <button class="flex-1 bg-blue-600 text-white px-4 py-3.5 rounded-xl font-bold hover:bg-blue-700 shadow-lg shadow-blue-100 transition-all">
                    Create Project
                </button>

                <button type="button"
                    @click="createModal=false"
                    class="flex-1 border border-slate-200 px-4 py-3.5 rounded-xl font-bold text-slate-600 hover:bg-slate-50 transition-all">
                    Cancel
                </button>
            </div>

        </form>
    </div>
</div>
    </div>
</main>
    </main>
</body>
</html>