<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <!-- Content Security Policy for scripts -->
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://js.pusher.com https://unpkg.com https://js.pusher.com https://unpkg.com; style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https: blob:; connect-src 'self' * ws://* wss://* http://* https://*; script-src-elem 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://js.pusher.com https://unpkg.com; worker-src 'self' blob:;">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Projects</title>
    
    <!-- Dynamic Modal Viewport Adjustment -->
    <script src="{{ asset('js/modal-viewport.js') }}"></script>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    <div class="flash-messages-container">
        @include('Project_Manager.partials.flash-messages')
    </div>
    <main class="main-content">

    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="bg-white text-dark p-4 rounded-3 mb-4" style="background-color: white !important; color: black !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fs-2 fw-bold mb-1 text-dark">Projects</h1>
                    <p class="mb-0 text-dark">Project Management Dashboard</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                    <i class="fas fa-plus me-2"></i>New Project
                </button>
            </div>
        </div>

        <!-- Summary Cards Section -->
        <div class="row g-3 mb-5">
            <!-- Total Projects -->
            <div class="col-6 col-lg-3">
                <div class="stat-card-modern text-center">
                    <div class="stat-icon-modern bg-gradient-purple mx-auto mb-3">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div class="stat-value text-purple">{{ $projects->count() ?? 0 }}</div>
                    <div class="stat-label text-muted">Total Projects</div>
                </div>
            </div>
            
            <!-- Active -->
            <div class="col-6 col-lg-3">
                <div class="stat-card-modern text-center">
                    <div class="stat-icon-modern bg-gradient-info mx-auto mb-3">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div class="stat-value text-info">{{ $projects->where('status', 'active')->count() ?? 0 }}</div>
                    <div class="stat-label text-muted">Active</div>
                </div>
            </div>
            
            <!-- Completed -->
            <div class="col-6 col-lg-3">
                <div class="stat-card-modern text-center">
                    <div class="stat-icon-modern bg-gradient-success mx-auto mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value text-success">{{ $projects->where('status', 'completed')->count() ?? 0 }}</div>
                    <div class="stat-label text-muted">Completed</div>
                </div>
            </div>
            
            <!-- Avg Progress -->
            <div class="col-6 col-lg-3">
                <div class="stat-card-modern text-center">
                    <div class="stat-icon-modern bg-gradient-warning mx-auto mb-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-value text-warning">0%</div>
                    <div class="stat-label text-muted">Avg Progress</div>
                </div>
            </div>
        </div>

        <!-- Projects List -->
        <div class="row">
            <div class="col-12">
                @foreach($projects as $project)
                @if($project)
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-2">
                                    <h5 class="fw-bold text-dark mb-0 me-3">{{ $project->name }}</h5>
                                    <span class="badge 
                                        @if($project->status == 'active') bg-primary
                                        @elseif($project->status == 'completed') bg-success
                                        @elseif($project->status == 'on_hold') bg-warning
                                        @else bg-secondary
                                        @endif">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </div>
                                <p class="text-muted mb-3">{{ $project->description ?? 'No description available' }}</p>
                                
                                <div class="row g-3">
                                    @if($project->manager_name)
                                    <div class="col-auto">
                                        <small class="text-muted d-block">Project Manager</small>
                                        <strong>{{ $project->manager_name }}</strong>
                                    </div>
                                    @endif
                                    
                                    @if($project->start_date)
                                    <div class="col-auto">
                                        <small class="text-muted d-block">Start Date</small>
                                        <strong>{{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}</strong>
                                    </div>
                                    @endif
                                    
                                    @if($project->end_date)
                                    <div class="col-auto">
                                        <small class="text-muted d-block">End Date</small>
                                        <strong>{{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}</strong>
                                    </div>
                                    @endif
                                    
                                    @if(isset($project->team_members) && count($project->team_members) > 0)
                                    <div class="col-12">
                                        <small class="text-muted d-block">Team Members</small>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($project->team_members as $member)
                                                <span class="badge bg-light text-dark me-1">{{ $member->name }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-auto">
                                        <small class="text-muted d-block">Team Members</small>
                                        <strong>{{ $project->team_size ?? 0 }} members</strong>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <div class="d-flex gap-2 justify-content-md-end">
                                    <button type="button" class="btn btn-success" onclick="openProjectChat({{ $project->id }}, '{{ $project->name }}')">
                                        <i class="fas fa-comments me-2"></i>Chat
                                    </button>
        
                                    <button type="button" class="btn btn-outline-secondary" onclick="openEditModal({{ json_encode($project) }})">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                @endforeach
            </div>
        </div>

        <!-- Create Project Modal -->
        <div class="modal fade" id="createProjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                    <!-- Modal Header -->
                    <div class="modal-header border-0 text-white p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                                <i class="fas fa-plus text-white"></i>
                            </div>
                            <div class="min-width-0">
                                <h5 class="modal-title fw-bold mb-0">Create New Project</h5>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        <form method="POST" action="{{ route('manager.project.store') }}" id="createProjectForm">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Project Name *</label>
                                <input name="name" type="text" placeholder="e.g. E-commerce Platform" required
                                    class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description *</label>
                                <textarea name="description" placeholder="Project description..." rows="3" required
                                    class="form-control"></textarea>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Start Date *</label>
                                    <input name="start_date" type="date" required
                                        class="form-control">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">End Date</label>
                                    <input name="end_date" type="date"
                                        class="form-control">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" class="form-select">
                                    <option value="planning">Planning</option>
                                    <option value="active">Active</option>
                                    <option value="on_hold">On Hold</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Team Size</label>
                                <input name="team_size" type="number" value="1" min="1" readonly
                                    class="form-control" id="teamSizeInput">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Select Team Members</label>
                                
                                <!-- Search Bar -->
                                <div class="mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" id="employeeSearch" placeholder="Search employees..." class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Employee Selection Cards -->
                                <div class="border rounded-lg p-3">
                                    <div class="row g-2" id="employeeList" style="display: none;">
                                        @if(isset($employees))
                                            @foreach($employees as $employee)
                                                <div class="col-12 employee-item" data-name="{{ strtolower($employee->name) }}" data-department="{{ strtolower($employee->department ?? '') }}" data-id="{{ $employee->id }}" data-emp-name="{{ $employee->name }}">
                                                    <div class="card border p-2">
                                                        <div class="d-flex align-items-center">
                                                            <input type="checkbox" name="team_members[]" value="{{ $employee->id }}" 
                                                                   class="form-check-input me-2" id="emp_{{ $employee->id }}">
                                                            <label class="form-check-label flex-grow-1 d-flex align-items-center" for="emp_{{ $employee->id }}">
                                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                                                     style="width: 32px; height: 32px; font-size: 12px;">
                                                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-bold small">{{ $employee->name }}</div>
                                                                    <div class="text-muted" style="font-size: 11px;">
                                                                        <i class="fas fa-building me-1"></i>{{ $employee->department ?? 'N/A' }}
                                                                        @if($employee->position)
                                                                            <span class="ms-2"><i class="fas fa-briefcase me-1"></i>{{ $employee->position }}</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Selected Employees Display -->
                                <div class="mt-3" id="selectedEmployeesContainer">
                                    <h6 class="text-muted">Selected Team Members:</h6>
                                    <div id="selectedEmployeesList" class="d-flex flex-wrap gap-2">
                                        <!-- Selected members will be displayed here -->
                                    </div>
                                </div>
                                
                                <!-- Selected Count -->
                                <div class="mt-2 d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <span id="selectedCount">0</span> members selected
                                    </small>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">
                                        Clear All
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer border-top p-3">
                        <button type="submit" form="createProjectForm" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Project
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Project Modal -->
        <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen-sm-down modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                    <!-- Modal Header -->
                    <div class="modal-header border-0 text-white p-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: rgba(255,255,255,0.2);">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                            <div class="min-width-0">
                                <h5 class="modal-title fw-bold mb-0">Edit Project</h5>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    
                    <!-- Modal Body -->
                    <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                        <form method="POST" id="editProjectForm" action="">
                            @csrf
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="project_id" id="editProjectId">

                            <div class="mb-3">
                                <label class="form-label fw-bold">Project Name *</label>
                                <input name="name" type="text" id="editProjectName" required
                                    class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <textarea name="description" id="editProjectDescription" rows="3"
                                    class="form-control"></textarea>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Start Date *</label>
                                    <input name="start_date" type="date" id="editStartDate" required
                                        class="form-control">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">End Date</label>
                                    <input name="end_date" type="date" id="editEndDate"
                                        class="form-control">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <select name="status" id="editStatus" class="form-select">
                                    <option value="planning">Planning</option>
                                    <option value="active">Active</option>
                                    <option value="on_hold">On Hold</option>
                                    <option value="completed">Completed</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Team Size</label>
                                <input name="team_size" type="number" value="1" min="1" readonly
                                    class="form-control" id="editTeamSizeInput">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Update Team Members</label>
                                <small class="text-muted d-block">Current team members will be replaced with new selection</small>
                                
                                <!-- Search Bar -->
                                <div class="mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" id="employeeSearchEdit" placeholder="Search employees..." class="form-control">
                                    </div>
                                </div>
                                
                                <!-- Employee Selection Cards -->
                                <div class="border rounded-lg p-3">
                                    <div class="row g-2" id="employeeListEdit" style="display: none;">
                                        @if(isset($employees))
                                            @foreach($employees as $employee)
                                                <div class="col-12 employee-item-edit" data-name="{{ strtolower($employee->name) }}" data-department="{{ strtolower($employee->department ?? '') }}" data-id="{{ $employee->id }}" data-emp-name="{{ $employee->name }}">
                                                    <div class="card border p-2">
                                                        <div class="d-flex align-items-center">
                                                            <input type="checkbox" name="team_members[]" value="{{ $employee->id }}" 
                                                                   class="form-check-input me-2" id="emp_edit_{{ $employee->id }}">
                                                            <label class="form-check-label flex-grow-1 d-flex align-items-center" for="emp_edit_{{ $employee->id }}">
                                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                                                     style="width: 32px; height: 32px; font-size: 12px;">
                                                                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <div class="fw-bold small">{{ $employee->name }}</div>
                                                                    <div class="text-muted" style="font-size: 11px;">
                                                                        <i class="fas fa-building me-1"></i>{{ $employee->department ?? 'N/A' }}
                                                                        @if($employee->position)
                                                                            <span class="ms-2"><i class="fas fa-briefcase me-1"></i>{{ $employee->position }}</span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- Selected Employees Display -->
                                <div class="mt-3" id="selectedEmployeesContainerEdit">
                                    <h6 class="text-muted">Selected Team Members:</h6>
                                    <div id="selectedEmployeesListEdit" class="d-flex flex-wrap gap-2">
                                        <!-- Selected members will be displayed here -->
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div class="modal-footer border-top p-3" style="background: #f8fafc;">
                        <button type="submit" form="editProjectForm" class="btn btn-primary" id="saveProjectBtn">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

    <script src="{{ asset('js/manager.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/axios@1.11.0/dist/axios.min.js"></script>
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
<script>
    // Reverb configuration
    window.reverbKey = '{{ env('REVERB_APP_KEY', 'reverb-key') }}';
    window.reverbHost = '{{ env('REVERB_HOST', 'localhost') }}';
    window.reverbPort = '{{ env('REVERB_PORT', 8080) }}';
    window.reverbScheme = '{{ env('REVERB_SCHEME', 'http') }}';
</script>
<script src="{{ asset('js/shared/chat.js') }}"></script>

<!-- Include Chat Modal -->
@include('partials.project-chat-modal')

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>