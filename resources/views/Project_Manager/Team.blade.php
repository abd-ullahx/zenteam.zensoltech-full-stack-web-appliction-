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
    <title>Zen Teams | Team</title>
</head>

<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="fs-2 fw-bold text-dark mb-1">Team</h1>
                <p class="text-muted mb-0">Manage your team members and workload</p>
            </div>

            <!-- Team Grid -->
            <div class="row g-4 mb-4">
                <!-- Team Member 1 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width: 48px; height: 48px;">SJ</div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0">Sarah Johnson</h5>
                                    <p class="text-muted small mb-0">Senior Designer</p>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                    <i class="far fa-envelope"></i> sarah.j@company.com
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                    <i class="far fa-folder"></i> 2 active projects
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fas fa-check-circle"></i> 42 tasks completed
                                </div>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-muted">Workload</span>
                                    <span class="text-warning">85%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Member 2 -->
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white fw-bold" style="width: 48px; height: 48px;">MC</div>
                                <div>
                                    <h5 class="fw-bold text-dark mb-0">Mike Chen</h5>
                                    <p class="text-muted small mb-0">Full Stack Developer</p>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                    <i class="far fa-envelope"></i> mike.c@company.com
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small mb-2">
                                    <i class="far fa-folder"></i> 4 active projects
                                </div>
                                <div class="d-flex align-items-center gap-2 text-muted small">
                                    <i class="fas fa-check-circle"></i> 58 tasks completed
                                </div>
                            </div>

                            <div>
                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                    <span class="text-muted">Workload</span>
                                    <span class="text-danger">90%</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Attendance Overview -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-4">Team Attendance Overview</h5>
                    <div class="row g-4">
                        <div class="col-6 col-lg-3">
                            <p class="text-muted small text-uppercase mb-1">Present Today</p>
                            <p class="fs-5 fw-bold text-dark mb-0">15 / 15</p>
                        </div>
                        <div class="col-6 col-lg-3">
                            <p class="text-muted small text-uppercase mb-1">Average Hours</p>
                            <p class="fs-5 fw-bold text-dark mb-0">8.2 hrs</p>
                        </div>
                        <div class="col-6 col-lg-3">
                            <p class="text-muted small text-uppercase mb-1">On Leave</p>
                            <p class="fs-5 fw-bold text-dark mb-0">0</p>
                        </div>
                        <div class="col-6 col-lg-3">
                            <p class="text-muted small text-uppercase mb-1">Late Arrivals</p>
                            <p class="fs-5 fw-bold text-dark mb-0">2</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
