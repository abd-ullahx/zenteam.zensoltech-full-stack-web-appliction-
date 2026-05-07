<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Project Portfolio</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    <div class="flash-messages-container">
        @include('Project_Manager.partials.flash-messages')
    </div>

    <main class="main-content">
        <div class="container-fluid py-4 animate-pro">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="pro-heading fs-3 mb-1">Project Portfolio</h1>
                    <p class="pro-text-muted mb-0">Strategic overview and lifecycle management of all active initiatives</p>
                </div>
                <button class="btn btn-primary d-flex align-items-center gap-2 pro-radius" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                    <i class="fas fa-plus"></i>
                    <span>New Project</span>
                </button>
            </div>

            <!-- Global Statistics -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <div class="stat-mini-card">
                        <i class="fas fa-briefcase text-primary"></i>
                        <div>
                            <div class="pro-text-muted">Total Projects</div>
                            <div class="pro-heading fs-5">{{ $projects->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-mini-card">
                        <i class="fas fa-spinner text-warning"></i>
                        <div>
                            <div class="pro-text-muted">In Progress</div>
                            <div class="pro-heading fs-5">{{ $projects->where('status', 'active')->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="stat-mini-card">
                        <i class="fas fa-check-circle text-success"></i>
                        <div>
                            <div class="pro-text-muted">Completed</div>
                            <div class="pro-heading fs-5">{{ $projects->where('status', 'completed')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Control Bar -->
            <div class="filter-pro mb-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <div class="input-group input-group-pro p-1">
                            <span class="input-group-text border-0 bg-transparent"><i class="fas fa-search pro-text-muted"></i></span>
                            <input type="text" id="projectSearch" class="form-control" placeholder="Search projects by name... (Press Enter)">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-select pro-input">
                            <option value="">All Statuses</option>
                            <option value="planning">Planning</option>
                            <option value="active">Active</option>
                            <option value="on_hold">On Hold</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select id="sortOrder" class="form-select pro-input">
                            <option value="asc">Name (A-Z)</option>
                            <option value="desc">Name (Z-A)</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button id="refreshBtn" class="btn btn-outline-secondary w-100 pro-input">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Projects Table -->
            <div class="pro-table-container">
                <table class="pro-table" id="projectsTable">
                    <thead>
                        <tr>
                            <th>Project Initiative</th>
                            <th>Status</th>
                            <th>Resources</th>
                            <th>Timeline</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="projectsContainer">
                        @forelse($projects as $project)
                        <tr class="project-container" data-name="{{ strtolower($project->name) }}" data-status="{{ $project->status }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <i class="fas fa-project-diagram text-primary small"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $project->name }}</div>
                                        <div class="pro-text-muted smaller">ID: PROJ-{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="status-chip {{ 'chip-' . str_replace('_', '-', $project->status) }}">
                                    <span class="status-dot {{ $project->status === 'active' ? 'dot-active' : ($project->status === 'completed' ? 'dot-active' : 'dot-inactive') }}"></span>
                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark smaller">{{ count($project->team_members ?? []) }} Members</div>
                            </td>
                            <td>
                                <div class="smaller">
                                    <div class="text-dark fw-semibold">{{ $project->start_date ? date('M d, Y', strtotime($project->start_date)) : 'N/A' }}</div>
                                    <div class="pro-text-muted">Target: {{ $project->end_date ? date('M d, Y', strtotime($project->end_date)) : 'Ongoing' }}</div>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <button class="btn btn-sm btn-outline-secondary pro-radius" onclick="openProjectChat({{ $project->id }}, '{{ $project->name }}')" title="Chat">
                                        <i class="fas fa-comments"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary pro-radius" onclick="openEditModal({{ json_encode($project) }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="fas fa-folder-open fa-2x text-muted mb-3 d-block"></i>
                                <h6 class="text-muted">No active projects found</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Create Project Modal -->
        <div class="modal fade" id="createProjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content pro-modal-content">
                    <div class="modal-header pro-modal-header">
                        <h5 class="modal-title fw-bold">Create New Initiative</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form method="POST" action="{{ route('manager.project.store') }}" id="createProjectForm">
                            @csrf
                            <div class="mb-4">
                                <label class="pro-form-label">Initiative Name</label>
                                <input name="name" type="text" placeholder="e.g. Q3 Strategic Expansion" required class="form-control pro-input">
                            </div>
                            <div class="mb-4">
                                <label class="pro-form-label">Technical Objectives</label>
                                <textarea name="description" placeholder="Outline goals..." rows="3" required class="form-control pro-input"></textarea>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="pro-form-label">Commencement Date</label>
                                    <input name="start_date" type="date" required class="form-control pro-input">
                                </div>
                                <div class="col-md-6">
                                    <label class="pro-form-label">Estimated Completion</label>
                                    <input name="end_date" type="date" class="form-control pro-input">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="pro-form-label">Operational Status</label>
                                    <select name="status" class="form-select pro-input">
                                        <option value="planning">Planning Phase</option>
                                        <option value="active" selected>Active Development</option>
                                        <option value="on_hold">Deferred</option>
                                        <option value="completed">Finalized</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="pro-form-label">Initial Team Size</label>
                                    <input name="team_size" type="number" value="1" min="1" readonly class="form-control pro-input bg-light" id="teamSizeInput">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="pro-form-label">Talent Allocation</label>
                                <div class="input-group input-group-pro p-1 mb-2">
                                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-search pro-text-muted"></i></span>
                                    <input type="text" id="employeeSearch" placeholder="Search talent..." class="form-control border-0" autocomplete="off">
                                </div>
                                <div class="pro-table-container p-2" id="employeeList" style="display: none; max-height: 200px; overflow-y: auto;">
                                    @foreach($employees as $employee)
                                        <div class="employee-item p-2 pro-radius hover-bg-light cursor-pointer" data-id="{{ $employee->id }}" data-name="{{ strtolower($employee->name) }}" data-emp-name="{{ $employee->name }}">
                                            <div class="form-check d-flex align-items-center gap-2">
                                                <input class="form-check-input" type="checkbox" name="team_members[]" value="{{ $employee->id }}">
                                                <label class="form-check-label smaller fw-semibold">{{ $employee->name }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="selectedEmployeesList" class="d-flex flex-wrap gap-2 mt-3"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-light pro-radius px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary pro-radius px-4">Initialize Project</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Project Modal -->
        <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content pro-modal-content">
                    <div class="modal-header pro-modal-header">
                        <h5 class="modal-title fw-bold">Modify Initiative Parameters</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form method="POST" id="editProjectForm" action="">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="project_id" id="editProjectId">
                            <div class="mb-4">
                                <label class="pro-form-label">Project Name</label>
                                <input name="name" type="text" id="editProjectName" required class="form-control pro-input">
                            </div>
                            <div class="mb-4">
                                <label class="pro-form-label">Lifecycle Description</label>
                                <textarea name="description" id="editProjectDescription" rows="3" required class="form-control pro-input"></textarea>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="pro-form-label">Commencement</label>
                                    <input name="start_date" type="date" id="editStartDate" required class="form-control pro-input">
                                </div>
                                <div class="col-md-6">
                                    <label class="pro-form-label">Estimated Delivery</label>
                                    <input name="end_date" type="date" id="editEndDate" class="form-control pro-input">
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="pro-form-label">Current Status</label>
                                    <select name="status" id="editStatus" class="form-select pro-input">
                                        <option value="planning">Planning Phase</option>
                                        <option value="active">Active Development</option>
                                        <option value="on_hold">Deferred</option>
                                        <option value="completed">Finalized</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Talent Management Section -->
                            <div class="mb-4">
                                <label class="pro-form-label">Talent Allocation</label>
                                <div class="input-group input-group-pro p-1 mb-2">
                                    <span class="input-group-text border-0 bg-transparent"><i class="fas fa-search pro-text-muted"></i></span>
                                    <input type="text" id="editEmployeeSearch" placeholder="Search talent to add..." class="form-control border-0" autocomplete="off">
                                </div>
                                <div class="pro-table-container p-2" id="editEmployeeList" style="display: none; max-height: 200px; overflow-y: auto;">
                                    @foreach($employees as $employee)
                                        <div class="edit-employee-item p-2 pro-radius hover-bg-light cursor-pointer" data-id="{{ $employee->id }}" data-name="{{ strtolower($employee->name) }}" data-emp-name="{{ $employee->name }}">
                                            <div class="form-check d-flex align-items-center gap-2">
                                                <input class="form-check-input edit-member-checkbox" type="checkbox" name="team_members[]" value="{{ $employee->id }}" id="edit_member_{{ $employee->id }}">
                                                <label class="form-check-label smaller fw-semibold" for="edit_member_{{ $employee->id }}">{{ $employee->name }}</label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div id="editSelectedEmployeesList" class="d-flex flex-wrap gap-2 mt-3"></div>
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-light pro-radius px-4" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary pro-radius px-4">Commit Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/manager.js') }}"></script>
    <script src="{{ asset('js/shared/chat.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.11.0/dist/axios.min.js"></script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function openEditModal(project) {
            const modal = new bootstrap.Modal(document.getElementById('editProjectModal'));
            document.getElementById('editProjectId').value = project.id;
            document.getElementById('editProjectName').value = project.name;
            document.getElementById('editProjectDescription').value = project.description;
            document.getElementById('editStartDate').value = project.start_date;
            document.getElementById('editEndDate').value = project.end_date;
            document.getElementById('editStatus').value = project.status;
            
            // Handle Team Members
            const selectedList = document.getElementById('editSelectedEmployeesList');
            selectedList.innerHTML = '';
            
            // Uncheck all first
            document.querySelectorAll('.edit-member-checkbox').forEach(cb => cb.checked = false);
            
            // If project has members, check them and add to list
            if (project.team_members && Array.isArray(project.team_members)) {
                project.team_members.forEach(member => {
                    const checkbox = document.getElementById(`edit_member_${member.id}`);
                    if (checkbox) {
                        checkbox.checked = true;
                        
                        // Add to selected list UI
                        const badge = document.createElement('div');
                        badge.className = 'badge bg-light text-primary border p-2 d-flex align-items-center gap-2 pro-radius';
                        badge.id = `edit-selected-emp-${member.id}`;
                        badge.innerHTML = `
                            <span>${member.name}</span>
                            <i class="fas fa-times cursor-pointer" onclick="removeEditMember(${member.id})"></i>
                        `;
                        selectedList.appendChild(badge);
                    }
                });
            }
            
            document.getElementById('editProjectForm').action = `/project_manager/project/${project.id}`;
            modal.show();
        }

        function removeEditMember(id) {
            const checkbox = document.getElementById(`edit_member_${id}`);
            if (checkbox) checkbox.checked = false;
            const badge = document.getElementById(`edit-selected-emp-${id}`);
            if (badge) badge.remove();
        }

        // Initialize Edit Search
        document.getElementById('editEmployeeSearch').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const list = document.getElementById('editEmployeeList');
            const items = document.querySelectorAll('.edit-employee-item');
            
            if (searchTerm === '') {
                list.style.display = 'none';
            } else {
                list.style.display = 'block';
                let hasResults = false;
                items.forEach(item => {
                    const name = item.dataset.name;
                    const isChecked = item.querySelector('input').checked;
                    
                    if (isChecked) {
                        item.style.display = 'none'; // Hide if already checked
                    } else if (name.includes(searchTerm)) {
                        item.style.display = 'block';
                        hasResults = true;
                    } else {
                        item.style.display = 'none';
                    }
                });
                if (!hasResults) list.style.display = 'none';
            }
        });

        // Handle checkbox changes in edit modal
        document.querySelectorAll('.edit-member-checkbox').forEach(cb => {
            cb.addEventListener('change', function() {
                const id = this.value;
                const name = this.closest('.edit-employee-item').dataset.empName;
                const selectedList = document.getElementById('editSelectedEmployeesList');
                
                if (this.checked) {
                    const badge = document.createElement('div');
                    badge.className = 'badge bg-light text-primary border p-2 d-flex align-items-center gap-2 pro-radius';
                    badge.id = `edit-selected-emp-${id}`;
                    badge.innerHTML = `
                        <span>${name}</span>
                        <i class="fas fa-times cursor-pointer" onclick="removeEditMember(${id})"></i>
                    `;
                    selectedList.appendChild(badge);
                    document.getElementById('editEmployeeList').style.display = 'none';
                    document.getElementById('editEmployeeSearch').value = '';
                } else {
                    removeEditMember(id);
                }
            });
        });
    </script>

    @include('partials.project-chat-modal')
</body>
</html>