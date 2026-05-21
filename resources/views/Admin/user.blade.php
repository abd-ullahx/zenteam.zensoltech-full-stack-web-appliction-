<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>ZenTeams | User Management</title>

</head>
<body class="bg-dashboard-premium">
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchUsers');
            const roleFilter = document.getElementById('filterRole');
            const statusFilter = document.getElementById('filterStatus');
            const rows = document.querySelectorAll('#usersTable tbody tr');

            function filterTable() {
                const searchVal = searchInput.value.toLowerCase();
                const roleVal = roleFilter.value;
                const statusVal = statusFilter.value;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const rowRole = row.dataset.role;
                    const rowStatus = row.dataset.status;
                    const matchesSearch = text.includes(searchVal);
                    const matchesRole = !roleVal || rowRole === roleVal;
                    const matchesStatus = !statusVal || rowStatus === statusVal;
                    row.style.display = (matchesSearch && matchesRole && matchesStatus) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);
            roleFilter.addEventListener('change', filterTable);
            statusFilter.addEventListener('change', filterTable);
        });
    </script>

    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="page-header-premium animate__animated animate__fadeInDown">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="h3 fw-bold text-dark mb-1">User Directory</h1>
                        <p class="text-secondary mb-0">Total of {{ $users->count() }} registered system users</p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <button onclick="openAddModal()" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-plus-circle me-2"></i> Register New User
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="row g-3 mb-4 animate__animated animate__fadeIn">
                <div class="col-lg-4">
                    <div class="input-group-premium d-flex align-items-center shadow-sm bg-white">
                        <i class="fas fa-search text-muted me-2"></i>
                        <input type="text" id="searchUsers" class="form-control" placeholder="Search by name, email or role...">
                    </div>
                </div>
                <div class="col-lg-3">
                    <select id="filterRole" class="form-select form-control-premium shadow-sm bg-white border-0">
                        <option value="">All Roles</option>
                        <option value="admin">Administrator</option>
                        <option value="hr">Human Resources</option>
                        <option value="manager">Project Manager</option>
                        <option value="employee">Staff Employee</option>
                        <option value="candidate">Candidate</option>
                    </select>
                </div>
                <div class="col-lg-3">
                    <select id="filterStatus" class="form-select form-control-premium shadow-sm bg-white border-0">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <!-- Main Table -->
            <div class="table-premium animate__animated animate__fadeInUp">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="usersTable">
                        <thead>
                            <tr>
                                <th>Identity</th>
                                <th>Contact Information</th>
                                <th>Access Role</th>
                                <th>System Status</th>
                                <th>Profile Completion</th>
                                <th>Join Date</th>
                                <th class="text-center">Gender</th>
                                <th class="text-center">Operations</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                            <tr data-role="{{ $user->role }}" data-status="{{ $user->status }}">
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="user-avatar {{ 'role-'.$user->role }}">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $user->name }}</div>
                                            <div class="small text-muted">ID: {{ $user->employeeProfile->employee_id ?? '#' . str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="small fw-medium"><i class="far fa-envelope me-2 text-muted"></i>{{ $user->email }}</span>
                                        <span class="small text-muted mt-1"><i class="fas fa-phone-alt me-2"></i>{{ $user->phone ?? 'Not provided' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-premium {{ 'role-'.$user->role }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                    @if($user->status === 'active')
                                        <div class="d-flex align-items-center gap-2 text-success fw-semibold small">
                                            <span class="rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                                            Active
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center gap-2 text-warning fw-semibold small">
                                            <span class="rounded-circle bg-warning" style="width: 8px; height: 8px;"></span>
                                            {{ ucfirst(str_replace('_', ' ', $user->status)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    @if($user->isProfileComplete())
                                        <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> Complete</span>
                                    @else
                                        <span class="text-danger small fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> Incomplete</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="small text-secondary">{{ $user->created_at->format('M d, Y') }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill bg-light text-dark small border">{{ $user->employeeProfile->gender ?? ($user->candidateProfile->gender ?? 'N/A') }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button onclick='openEditModal(@json($user), "{{ $user->employeeProfile->gender ?? ($user->candidateProfile->gender ?? '') }}", "{{ $user->employeeProfile->department ?? 'General' }}")' class="btn-action-premium btn-edit" title="Modify Access">
                                            <i class="fas fa-user-edit"></i>
                                        </button>
                                        @if($user->role !== 'admin')
                                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Archive this user record?')" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action-premium btn-delete" title="Remove User">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Redesigned Modal -->
    <div id="userModal" class="modal fade modal-premium" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h4 id="modalTitle" class="fw-bold mb-1">User Registration</h4>
                        <p class="text-muted small mb-0">Configure system access and credentials</p>
                    </div>
                    <button type="button" class="btn-close" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm" method="POST">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod">

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark small">Full Identity Name</label>
                            <input id="name" name="name" type="text" class="form-control form-control-premium" placeholder="e.g. Alexander Pierce" required minlength="3" maxlength="255" pattern="^[a-zA-Z\s\.\-]+$" title="Only letters, spaces, dots, and hyphens are allowed">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Email Address</label>
                                <input id="email" name="email" type="email" class="form-control form-control-premium" placeholder="name@zenteams.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Phone Number</label>
                                <input id="phone" name="phone" type="tel" class="form-control form-control-premium" placeholder="+92 300 0000000" required minlength="10" maxlength="20" pattern="^([0-9\s\-\+\(\)]*)$" title="Please enter a valid phone number format (e.g. +92 300 0000000)">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small" id="passwordLabel">System Password</label>
                                <input id="password" name="password" type="password" class="form-control form-control-premium" placeholder="Min 6 chars">
                                <small class="text-muted mt-1 d-block" id="passwordHint">Required for new users</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Gender Identity</label>
                                <select id="gender" name="gender" class="form-select form-control-premium" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male (TSM)</option>
                                    <option value="Female">Female (TSF)</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-3 mb-5">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark small">System Role</label>
                                <select id="role" name="role" class="form-select form-control-premium">
                                    <option value="candidate">Candidate</option>
                                    <option value="employee">Employee</option>
                                    <option value="manager">Manager</option>
                                    <option value="hr">HR Specialist</option>
                                    <option value="admin">System Admin</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark small">Department</label>
                                <select id="department" name="department" class="form-select form-control-premium">
                                    <option value="General">General</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->department_name }}">{{ $dept->department_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-dark small">Account Status</label>
                                <select id="status" name="status" class="form-select form-control-premium">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="button" onclick="closeModal()" class="btn btn-light rounded-pill flex-grow-1 py-2 fw-bold">Cancel</button>
                            <button type="submit" class="btn btn-primary rounded-pill flex-grow-1 py-2 fw-bold">Confirm & Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerText = "Register New User";
            document.getElementById('passwordHint').innerText = "Password will be auto-generated securely";
            document.getElementById('passwordLabel').innerHTML = "System Password <span class='text-primary small ms-1'>(Auto Generate)</span>";
            let form = document.getElementById('userForm');
            form.action = "{{ route('admin.users.store') }}";
            document.getElementById('formMethod').value = "";
            form.reset();
            document.getElementById('status').value = 'active';
            
            // Clear any self-protection locks from edit mode
            document.getElementById('email').readOnly = false;
            document.getElementById('role').removeAttribute('style');
            document.getElementById('status').removeAttribute('style');
            
            let pwdField = document.getElementById('password');
            pwdField.placeholder = "Auto Generated";
            pwdField.readOnly = true;
            pwdField.value = "";

            new bootstrap.Modal(document.getElementById('userModal')).show();
        }

        function openEditModal(user, gender, department) {
            document.getElementById('modalTitle').innerText = "Modify Access: " + user.name;
            document.getElementById('passwordHint').innerText = "Leave blank to keep existing password";
            document.getElementById('passwordLabel').innerHTML = "System Password";
            let form = document.getElementById('userForm');
            form.action = "/admin/users/" + user.id;
            document.getElementById('formMethod').value = "PUT";
            document.getElementById('name').value = user.name;
            
            let emailField = document.getElementById('email');
            let roleField = document.getElementById('role');
            let statusField = document.getElementById('status');
            
            emailField.value = user.email;
            document.getElementById('phone').value = user.phone;
            roleField.value = user.role;
            statusField.value = user.status;
            
            // Self-protection: Prevent admin from changing their own email, role, or status
            let isSelf = (user.id == {{ auth()->id() ?? 'null' }});
            emailField.readOnly = isSelf;
            if (isSelf) {
                // If readonly via disabled, the value won't submit. Better to add pointer-events-none and readonly style
                roleField.setAttribute('style', 'pointer-events: none; background-color: #e9ecef;');
                statusField.setAttribute('style', 'pointer-events: none; background-color: #e9ecef;');
            } else {
                roleField.removeAttribute('style');
                statusField.removeAttribute('style');
            }
            
            // Normalize gender case (e.g. 'female' -> 'Female') so it matches dropdown options
            if (gender) {
                gender = gender.charAt(0).toUpperCase() + gender.slice(1).toLowerCase();
            }
            document.getElementById('gender').value = gender || "";
            document.getElementById('department').value = department || "General";
            
            let pwdField = document.getElementById('password');
            pwdField.placeholder = "Min 6 chars";
            pwdField.readOnly = false;
            pwdField.value = "";

            new bootstrap.Modal(document.getElementById('userModal')).show();
        }

        function closeModal() {
            bootstrap.Modal.getInstance(document.getElementById('userModal')).hide();
        }

        // Live Search & Filtering
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchUsers');
            const roleFilter = document.getElementById('filterRole');
            const statusFilter = document.getElementById('filterStatus');
            const rows = document.querySelectorAll('#usersTable tbody tr');

            function filterTable() {
                const searchVal = searchInput.value.toLowerCase();
                const roleVal = roleFilter.value;
                const statusVal = statusFilter.value;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const rowRole = row.dataset.role;
                    const rowStatus = row.dataset.status;

                    const matchesSearch = text.includes(searchVal);
                    const matchesRole = !roleVal || rowRole === roleVal;
                    const matchesStatus = !statusVal || rowStatus === statusVal;

                    row.style.display = (matchesSearch && matchesRole && matchesStatus) ? '' : 'none';
                });
            }

            searchInput.addEventListener('input', filterTable);
            roleFilter.addEventListener('change', filterTable);
            statusFilter.addEventListener('change', filterTable);
        });
    </script>
</body>
</html>