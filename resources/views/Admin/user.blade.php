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
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <title>Zen Teams | Admin Dashboard</title>
</head>

<body>

@if ($errors->any())
    <div class="bg-red-100 text-red-600 p-2 mb-3">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@include('Admin.header')

<main class="main-content p-3 p-lg-4">
    <div class="container-fluid">

    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">User Management</h1>
            <p class="text-muted mb-0 small">Manage all users and their roles</p>
        </div>
        <button onclick="openAddModal()" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="fas fa-plus"></i> Add User
        </button>
    </div>

    <!-- Search & Filter Row -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0 bg-light" placeholder="Search users..." id="searchUsers">
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <select class="form-select" id="filterRole">
                        <option value="">All Roles</option>
                        <option value="admin">Admin</option>
                        <option value="hr">HR</option>
                        <option value="manager">Manager</option>
                        <option value="employee">Employee</option>
                        <option value="candidate">Candidate</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <select class="form-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Users Table Card -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 fw-semibold text-secondary small">Name</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small">Email</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small d-none d-lg-table-cell">Phone</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small">Role</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small">Status</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small d-none d-md-table-cell">Join Date</th>
                            <th class="px-4 py-3 fw-semibold text-secondary small text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px; font-size: 14px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-secondary small">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-secondary small d-none d-lg-table-cell">{{ $user->phone }}</td>
                            <td class="px-4 py-3">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @if($user->status == 'active')
                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                        <i class="fas fa-check-circle me-1"></i> Active
                                    </span>
                                @elseif($user->status == 'inactive')
                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-times-circle me-1"></i> Inactive
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">
                                        <i class="fas fa-clock me-1"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-secondary small d-none d-md-table-cell">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3 text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <button onclick='openEditModal(@json($user))' class="btn btn-light btn-sm text-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="d-inline" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm text-danger" title="Delete">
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
            
            <!-- Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center p-4 border-top gap-3">
                <p class="text-muted small mb-0">Showing {{ $users->count() }} of {{ $users->count() }} users</p>
                <nav aria-label="User pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
    </div>
</main>

<!-- ================= MODAL ================= -->
<div id="userModal" class="modal fade" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 id="modalTitle" class="modal-title fw-bold">Add User</h5>
                <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-4">
                <form id="userForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="formMethod">

                    <!-- NAME -->
                    <div class="mb-3">
                        <label for="name" class="form-label small text-secondary">Full Name</label>
                        <input id="name" name="name" type="text" placeholder="Enter full name" required class="form-control">
                    </div>

                    <!-- EMAIL -->
                    <div class="mb-3">
                        <label for="email" class="form-label small text-secondary">Email Address</label>
                        <input id="email" name="email" type="email" placeholder="Enter email address" required class="form-control">
                    </div>

                    <!-- PHONE -->
                    <div class="mb-3">
                        <label for="phone" class="form-label small text-secondary">Phone Number</label>
                        <input id="phone" name="phone" type="tel" placeholder="Enter phone number" required class="form-control">
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label for="password" class="form-label small text-secondary">Password</label>
                        <input id="password" name="password" type="password" placeholder="Enter password" class="form-control">
                    </div>

                    <!-- ROLE -->
                    <div class="mb-3">
                        <label for="role" class="form-label small text-secondary">Role</label>
                        <select id="role" name="role" class="form-select">
                            <option value="candidate">Candidate</option>
                            <option value="employee">Employee</option>
                            <option value="manager">Manager</option>
                            <option value="hr">HR</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- STATUS -->
                    <div class="mb-4">
                        <label for="status" class="form-label small text-secondary">Status</label>
                        <select id="status" name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="pending_verification">Pending</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" onclick="closeModal()" class="btn btn-light">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ================= JS ================= -->
<script>

function openAddModal() {
    document.getElementById('modalTitle').innerText = "Add User";

    let form = document.getElementById('userForm');
    form.action = "{{ route('admin.users.store') }}";

    document.getElementById('formMethod').value = "";

    form.reset();

    document.getElementById('status').value = 'active';
    const modal = new bootstrap.Modal(document.getElementById('userModal'));
    modal.show();
}

function openEditModal(user) {
    document.getElementById('modalTitle').innerText = "Edit User";

    let form = document.getElementById('userForm');
    form.action = "/admin/users/" + user.id;

    document.getElementById('formMethod').value = "PUT";

    document.getElementById('name').value = user.name;
    document.getElementById('email').value = user.email;
    document.getElementById('phone').value = user.phone;
    document.getElementById('role').value = user.role;
    document.getElementById('status').value = user.status;
    document.getElementById('password').value = "";

    const modal = new bootstrap.Modal(document.getElementById('userModal'));
    modal.show();
}

function closeModal() {
    const modalEl = document.getElementById('userModal');
    const modal = bootstrap.Modal.getInstance(modalEl);
    if (modal) {
        modal.hide();
    }
}

</script>

</body>
</html>