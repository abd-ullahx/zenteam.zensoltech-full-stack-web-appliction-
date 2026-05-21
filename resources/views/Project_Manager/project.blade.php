<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ Auth::id() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | Project Portfolio</title>
    <style>
        .project-glass-card {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .project-glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .table-premium-container {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.05);
        }

        .table-premium thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.1em;
            padding: 1.25rem 1.5rem;
        }

        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid #f8fafc;
        }

        .status-badge-premium {
            padding: 0.4rem 0.75rem;
            border-radius: 10px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-active { background: #dcfce7; color: #166534; }
        .badge-planning { background: #eff6ff; color: #1e40af; }
        .badge-on-hold { background: #fef3c7; color: #92400e; }
        .badge-completed { background: #f1f5f9; color: #475569; }

        @media (max-width: 992px) {
            .table-premium thead { display: none; }
            .table-premium tbody tr { display: block; border-bottom: 8px solid #f8fafc; padding: 1rem; }
            .table-premium tbody td { display: flex; justify-content: space-between; padding: 0.5rem 0; border: none; text-align: right; }
            .table-premium tbody td::before { content: attr(data-label); font-weight: 700; color: #64748b; text-align: left; }
        }
    </style>
</head>

<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeIn">
                <div class="text-center text-md-start">
                    <h1 class="h2 fw-bold text-dark mb-1">Total Projects</h1>
                    <p class="text-secondary mb-0">Strategic overview and lifecycle management of all active initiatives</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                        <i class="fas fa-plus-circle me-2"></i>New Initiative
                    </button>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-5 animate__animated animate__fadeInUp">
                <div class="col-6 col-lg-4">
                    <div class="project-glass-card d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-primary bg-opacity-10 p-3 text-primary">
                            <i class="fas fa-briefcase fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold">Total Portfolio</div>
                            <div class="h4 fw-bold mb-0">{{ $projects->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="project-glass-card d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-warning bg-opacity-10 p-3 text-warning">
                            <i class="fas fa-spinner fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold">In Production</div>
                            <div class="h4 fw-bold mb-0">{{ $projects->where('status', 'active')->count() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="project-glass-card d-flex align-items-center gap-3">
                        <div class="rounded-4 bg-success bg-opacity-10 p-3 text-success">
                            <i class="fas fa-check-circle fa-lg"></i>
                        </div>
                        <div>
                            <div class="small text-muted fw-bold">Successfully Finalized</div>
                            <div class="h4 fw-bold mb-0">{{ $projects->where('status', 'completed')->count() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-premium-container animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <div class="input-group input-group-sm w-auto">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="projectSearch" class="form-control border-start-0" placeholder="Search...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-premium mb-0" id="projectsTable" aria-label="Project Initiatives">
                        <thead>
                            <tr>
                                <th scope="col">Initiative</th>
                                <th scope="col">Status</th>
                                <th scope="col">Resource Count</th>
                                <th scope="col">Timeline</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="projectsContainer">
                            @forelse($projects as $project)
                            <tr class="project-container" data-name="{{ strtolower($project->name) }}" data-status="{{ $project->status }}">
                                <td data-label="Initiative">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                            <i class="fas fa-project-diagram"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $project->name }}</div>
                                            <div class="small text-muted">ID: PROJ-{{ str_pad($project->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge-premium badge-{{ str_replace('_', '-', $project->status) }}">
                                        <i class="fas fa-circle small"></i>
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </td>
                                <td data-label="Resource Count">
                                    <span class="badge bg-light text-dark border px-3 rounded-pill fw-bold">
                                        {{ count($project->team_members ?? []) }} Members
                                    </span>
                                </td>
                                <td data-label="Timeline">
                                    <div class="small fw-bold text-dark">{{ $project->start_date ? date('M d, Y', strtotime($project->start_date)) : 'N/A' }}</div>
                                    <div class="smaller text-muted">Est. {{ $project->end_date ? date('M d, Y', strtotime($project->end_date)) : 'Ongoing' }}</div>
                                </td>
                                <td data-label="Actions" class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button class="btn btn-light btn-sm rounded-circle" onclick="openProjectChat({{ $project->id }}, '{{ $project->name }}')" title="Communication Hub">
                                            <i class="fas fa-comments"></i>
                                        </button>
                                        <button class="btn btn-light btn-sm rounded-circle" onclick="openEditModal({{ json_encode($project) }})" title="Refine Parameters">
                                            <i class="fas fa-sliders"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="60" class="opacity-25 mb-3" alt="No data">
                                    <h6 class="text-muted">No active initiatives found in the portfolio</h6>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($projects->hasPages())
                <div class="p-4 border-top d-flex justify-content-center">
                    {{ $projects->links() }}
                </div>
                @endif
            </div>
        </div>
    </main>

    <!-- Create Modal -->
    <div class="modal fade" id="createProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-light border-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">Initiate New Resource Allocation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('manager.project.store') }}" id="createProjectForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Initiative Designation</label>
                            <input name="name" type="text" class="form-control rounded-3 border-light bg-light" placeholder="e.g. Q3 Strategic Expansion" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Technical Objectives</label>
                            <textarea name="description" class="form-control rounded-3 border-light bg-light" rows="3" placeholder="Outline specific deliverables and goals..." required></textarea>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Commencement Date</label>
                                <input name="start_date" type="date" class="form-control rounded-3 border-light bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Estimated Completion</label>
                                <input name="end_date" type="date" class="form-control rounded-3 border-light bg-light">
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Operational Status</label>
                                <select name="status" class="form-select rounded-3 border-light bg-light">
                                    <option value="planning">Planning Phase</option>
                                    <option value="active" selected>Active Development</option>
                                    <option value="on_hold">On Hold / Deferred</option>
                                    <option value="completed">Production Complete</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Talent Allocation</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light"><i class="fas fa-search small text-muted"></i></span>
                                    <input type="text" id="employeeSearch" class="form-control border-light bg-light" placeholder="Search talent pool...">
                                </div>
                            </div>
                        </div>
                        <div class="pro-table-container p-2 mb-3" id="employeeList" style="display: none; max-height: 200px; overflow-y: auto;">
                            @foreach($employees as $employee)
                                <div class="employee-item p-2 rounded-3 hover-bg-light cursor-pointer" data-id="{{ $employee->id }}" data-name="{{ strtolower($employee->name) }}">
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" type="checkbox" name="team_members[]" value="{{ $employee->id }}">
                                        <label class="form-check-label fw-bold small">{{ $employee->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div id="selectedEmployeesList" class="d-flex flex-wrap gap-2"></div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Initialize Project</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-light border-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">Refine Initiative Parameters</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="editProjectForm" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body p-4">
                        <input type="hidden" name="project_id" id="editProjectId">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Initiative Designation</label>
                            <input name="name" type="text" id="editProjectName" class="form-control rounded-3 border-light bg-light" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Lifecycle Description</label>
                            <textarea name="description" id="editProjectDescription" class="form-control rounded-3 border-light bg-light" rows="3" required></textarea>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Commencement</label>
                                <input name="start_date" type="date" id="editStartDate" class="form-control rounded-3 border-light bg-light" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Estimated Delivery</label>
                                <input name="end_date" type="date" id="editEndDate" class="form-control rounded-3 border-light bg-light">
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Current Status</label>
                            <select name="status" id="editStatus" class="form-select rounded-3 border-light bg-light">
                                <option value="planning">Planning Phase</option>
                                <option value="active">Active Development</option>
                                <option value="on_hold">Deferred</option>
                                <option value="completed">Finalized</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Modify Talent Allocation</label>
                            <div class="input-group mb-2">
                                <span class="input-group-text bg-light border-light"><i class="fas fa-search small text-muted"></i></span>
                                <input type="text" id="editEmployeeSearch" class="form-control border-light bg-light" placeholder="Search pool to add...">
                            </div>
                            <div class="pro-table-container p-2" id="editEmployeeList" style="display: none; max-height: 200px; overflow-y: auto;">
                                @foreach($employees as $employee)
                                    <div class="edit-employee-item p-2 rounded-3 hover-bg-light cursor-pointer" data-id="{{ $employee->id }}" data-name="{{ strtolower($employee->name) }}" data-emp-name="{{ $employee->name }}">
                                        <div class="form-check d-flex align-items-center gap-2">
                                            <input class="form-check-input edit-member-checkbox" type="checkbox" name="team_members[]" value="{{ $employee->id }}" id="edit_member_{{ $employee->id }}">
                                            <label class="form-check-label fw-bold small" for="edit_member_{{ $employee->id }}">{{ $employee->name }}</label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div id="editSelectedEmployeesList" class="d-flex flex-wrap gap-2 mt-3"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Commit Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.11.0/dist/axios.min.js"></script>
    <script src="{{ asset('js/manager.js') }}"></script>
    <script src="{{ asset('js/shared/chat.js') }}"></script>
    
    <script>
        function openEditModal(project) {
            const modal = new bootstrap.Modal(document.getElementById('editProjectModal'));
            document.getElementById('editProjectId').value = project.id;
            document.getElementById('editProjectName').value = project.name;
            document.getElementById('editProjectDescription').value = project.description;
            document.getElementById('editStartDate').value = project.start_date;
            document.getElementById('editEndDate').value = project.end_date;
            document.getElementById('editStatus').value = project.status;
            
            const selectedList = document.getElementById('editSelectedEmployeesList');
            selectedList.innerHTML = '';
            document.querySelectorAll('.edit-member-checkbox').forEach(cb => cb.checked = false);
            
            if (project.team_members && Array.isArray(project.team_members)) {
                project.team_members.forEach(member => {
                    const checkbox = document.getElementById(`edit_member_${member.id}`);
                    if (checkbox) {
                        checkbox.checked = true;
                        const badge = document.createElement('div');
                        badge.className = 'badge bg-light text-primary border p-2 d-flex align-items-center gap-2 rounded-3';
                        badge.id = `edit-selected-emp-${member.id}`;
                        badge.innerHTML = `<span>${member.name}</span><i class="fas fa-times cursor-pointer" onclick="removeEditMember(${member.id})"></i>`;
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

        // Project Search Filter
        document.getElementById('projectSearch').addEventListener('input', function() {
            let filter = this.value.toUpperCase();
            let rows = document.querySelectorAll('#projectsTable tbody tr');
            rows.forEach(row => {
                let name = row.getAttribute('data-name');
                if (name && name.toUpperCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else if (row.classList.contains('project-container')) {
                    row.style.display = "none";
                }
            });
        });
    </script>
    @include('partials.project-chat-modal')
</body>
</html>