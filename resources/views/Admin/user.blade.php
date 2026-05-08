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
    <style>
        :root {
            --admin-primary: #317764;
            --admin-secondary: #23428E;
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        .bg-dashboard {
            background: #f8fafc;
            background-image: radial-gradient(at 0% 0%, rgba(49, 119, 100, 0.03) 0, transparent 50%),
                              radial-gradient(at 100% 100%, rgba(35, 66, 142, 0.03) 0, transparent 50%);
        }

        .page-header-premium {
            background: white;
            padding: 2rem;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .table-premium {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .table-premium thead th {
            background: #f8fafc;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-premium tbody td {
            padding: 1.25rem 1.5rem;
            vertical-align: middle;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .badge-premium {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .role-admin { background: #fee2e2; color: #991b1b; }
        .role-manager { background: #fef3c7; color: #92400e; }
        .role-hr { background: #e0e7ff; color: #3730a3; }
        .role-employee { background: #dcfce7; color: #166534; }
        .role-candidate { background: #f1f5f9; color: #475569; }

        .btn-action-premium {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            border: none;
            background: #f1f5f9;
            color: #475569;
        }

        .btn-action-premium:hover {
            background: #e2e8f0;
            transform: scale(1.1);
        }

        .btn-edit:hover { background: #dcfce7; color: #166534; }
        .btn-delete:hover { background: #fee2e2; color: #991b1b; }

        .modal-premium .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-premium .modal-header {
            padding: 2rem 2rem 1rem;
            border: none;
        }

        .modal-premium .modal-body {
            padding: 1rem 2rem 2.5rem;
        }

        .form-control-premium {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            transition: all 0.2s;
        }

        .form-control-premium:focus {
            background: white;
            border-color: var(--admin-primary);
            box-shadow: 0 0 0 4px rgba(49, 119, 100, 0.1);
        }

        .input-group-premium {
            background: #f8fafc;
            border-radius: 12px;
            padding: 0.5rem 1rem;
            border: 1px solid #e2e8f0;
        }

        .input-group-premium input {
            background: transparent;
            border: none;
            box-shadow: none;
        }
    </style>
</head>
<body class="bg-dashboard">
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
                        <option value="pending">Pending Verification</option>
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
                                <th>Join Date</th>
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
                                            <div class="small text-muted">ID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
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
                                    <span class="small text-secondary">{{ $user->created_at->format('M d, Y') }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button onclick='openEditModal(@json($user))' class="btn-action-premium btn-edit" title="Modify Access">
                                            <i class="fas fa-user-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Archive this user record?')" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-premium btn-delete" title="Remove User">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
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
                            <input id="name" name="name" type="text" class="form-control form-control-premium" placeholder="e.g. Alexander Pierce" required>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Email Address</label>
                                <input id="email" name="email" type="email" class="form-control form-control-premium" placeholder="name@zenteams.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Phone Number</label>
                                <input id="phone" name="phone" type="tel" class="form-control form-control-premium" placeholder="+92 300 0000000" required>
                            </div>
                        </div>

                        <div class="mb-4" id="passwordWrapper">
                            <label class="form-label fw-semibold text-dark small">System Password</label>
                            <input id="password" name="password" type="password" class="form-control form-control-premium" placeholder="Minimum 6 characters">
                            <small class="text-muted mt-1 d-block" id="passwordHint">Required for new registrations</small>
                        </div>

                        <div class="row g-3 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">System Role</label>
                                <select id="role" name="role" class="form-select form-control-premium">
                                    <option value="candidate">Candidate</option>
                                    <option value="employee">Employee</option>
                                    <option value="manager">Manager</option>
                                    <option value="hr">HR Specialist</option>
                                    <option value="admin">System Admin</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-dark small">Account Status</label>
                                <select id="status" name="status" class="form-select form-control-premium">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending_verification">Pending</option>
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
            document.getElementById('passwordHint').innerText = "Required for new registrations";
            let form = document.getElementById('userForm');
            form.action = "{{ route('admin.users.store') }}";
            document.getElementById('formMethod').value = "";
            form.reset();
            document.getElementById('status').value = 'active';
            new bootstrap.Modal(document.getElementById('userModal')).show();
        }

        function openEditModal(user) {
            document.getElementById('modalTitle').innerText = "Modify Access: " + user.name;
            document.getElementById('passwordHint').innerText = "Leave blank to keep existing password";
            let form = document.getElementById('userForm');
            form.action = "/admin/users/" + user.id;
            document.getElementById('formMethod').value = "PUT";
            document.getElementById('name').value = user.name;
            document.getElementById('email').value = user.email;
            document.getElementById('phone').value = user.phone;
            document.getElementById('role').value = user.role;
            document.getElementById('status').value = user.status;
            document.getElementById('password').value = "";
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