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
    <title>Zen Teams | Audit Logs</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Audit Logs</h1>
                    <p class="text-secondary small mb-0">Track all system activities and changes</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0 ps-0" placeholder="Search...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option>All Actions</option>
                                <option>User Created</option>
                                <option>Login Failed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control">
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3">Action</th>
                                    <th class="py-3">User</th>
                                    <th class="py-3">Target</th>
                                    <th class="py-3 text-end">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-block rounded-circle bg-primary" style="width: 8px; height: 8px;"></span>
                                            <span class="fw-bold">User Created</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-secondary small">Admin User</td>
                                    <td class="py-3">John Doe</td>
                                    <td class="py-3 text-end text-secondary small">2024-06-20 10:10:45</td>
                                </tr>
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                                            <span class="fw-bold">Leave Approved</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-secondary small">HR Manager</td>
                                    <td class="py-3">Jane Smith - Vacation Leave</td>
                                    <td class="py-3 text-end text-secondary small">2024-06-20 11:15:22</td>
                                </tr>
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-block rounded-circle bg-info" style="width: 8px; height: 8px;"></span>
                                            <span class="fw-bold">Role Changed</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-secondary small">Admin User</td>
                                    <td class="py-3">Mike Johnson - Employee to PM</td>
                                    <td class="py-3 text-end text-secondary small">2024-06-20 14:20:10</td>
                                </tr>
                                <tr>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="d-inline-block rounded-circle bg-danger" style="width: 8px; height: 8px;"></span>
                                            <span class="fw-bold">Login Failed</span>
                                        </div>
                                    </td>
                                    <td class="py-3 text-secondary small">Unknown</td>
                                    <td class="py-3"><em>admin@example.com</em></td>
                                    <td class="py-3 text-end text-secondary small">2024-06-20 15:45:30</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Progress Bar -->
                    <div class="progress mt-4" style="height: 6px;">
                        <div class="progress-bar bg-secondary" style="width: 66%;"></div>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <p class="text-muted small mb-0">Showing 5 of 2,456 logs</p>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">Next</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h6 class="fw-bold mb-2">Total Actions Today</h6>
                        <p class="text-secondary small mb-0"><span class="fw-medium">2,456 actions</span> logged</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h6 class="fw-bold mb-2">Failed Actions</h6>
                        <p class="text-secondary small mb-0"><span class="fw-medium">12 failed</span> attempts</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4">
                        <h6 class="fw-bold mb-2">Active Users</h6>
                        <p class="text-secondary small mb-0"><span class="fw-medium">342 users</span> active</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
