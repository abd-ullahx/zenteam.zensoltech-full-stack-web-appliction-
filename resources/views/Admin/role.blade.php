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
    <title>Zen Teams | Roles & Permissions</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Roles & Permissions</h1>
                    <p class="text-secondary small mb-0">Manage user roles and access control</p>
                </div>
                <button class="btn btn-primary mt-2 mt-md-0">
                    <i class="fas fa-plus me-2"></i>Add Role
                </button>
            </div>

            <!-- Roles Grid -->
            <div class="row g-4">
                <!-- Super Admin -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex gap-3">
                                    <div class="p-2 bg-primary bg-opacity-10 rounded-3 text-primary">
                                        <i class="fas fa-shield-alt fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Super Admin</h5>
                                        <p class="text-muted small mb-0">2 users</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <p class="text-secondary small mb-3">Full system access and control</p>
                            <p class="fw-semibold small text-uppercase mb-2" style="font-size: 0.7rem;">Permissions:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary">All</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- HR Manager -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex gap-3">
                                    <div class="p-2 bg-info bg-opacity-10 rounded-3 text-info">
                                        <i class="fas fa-user-tie fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">HR Manager</h5>
                                        <p class="text-muted small mb-0">5 users</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <p class="text-secondary small mb-3">Manage employees and candidates</p>
                            <p class="fw-semibold small text-uppercase mb-2" style="font-size: 0.7rem;">Permissions:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-info bg-opacity-10 text-info">User Management</span>
                                <span class="badge bg-info bg-opacity-10 text-info">Candidate Approval</span>
                                <span class="badge bg-info bg-opacity-10 text-info">Leave Management</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Manager -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex gap-3">
                                    <div class="p-2 bg-success bg-opacity-10 rounded-3 text-success">
                                        <i class="fas fa-users fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Manager</h5>
                                        <p class="text-muted small mb-0">12 users</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <p class="text-secondary small mb-3">Manage team and projects</p>
                            <p class="fw-semibold small text-uppercase mb-2" style="font-size: 0.7rem;">Permissions:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-success bg-opacity-10 text-success">Team Management</span>
                                <span class="badge bg-success bg-opacity-10 text-success">Project View</span>
                                <span class="badge bg-success bg-opacity-10 text-success">Attendance</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Employee -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="d-flex gap-3">
                                    <div class="p-2 bg-secondary bg-opacity-10 rounded-3 text-secondary">
                                        <i class="fas fa-user fa-lg"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-1">Employee</h5>
                                        <p class="text-muted small mb-0">248 users</p>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-link text-primary p-0"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-link text-danger p-0"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <p class="text-secondary small mb-3">Basic employee access</p>
                            <p class="fw-semibold small text-uppercase mb-2" style="font-size: 0.7rem;">Permissions:</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Self Profile</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Apply Leave</span>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary">Mark Attendance</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
