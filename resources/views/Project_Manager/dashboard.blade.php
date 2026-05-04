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
    <title>Zen Teams | Dashboard</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Dashboard</h1>
                    <p class="text-muted mb-0">Real-time performance and task analytics</p>
                </div>
            </div>

            <!-- Stats Cards Row -->
            <div class="row g-4 mb-4">
                <!-- Active Projects -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100 position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-blue">
                                <i class="fas fa-folder-open"></i>
                            </div>
                            <span class="badge badge-soft-success">+16%</span>
                        </div>
                        <div class="stat-label">Active Projects</div>
                        <div class="stat-value">12</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tasks Pending -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-orange">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">Pending</span>
                        </div>
                        <div class="stat-label">Tasks Pending</div>
                        <div class="stat-value">28</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Completed -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-green">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <span class="badge badge-soft-success">+11</span>
                        </div>
                        <div class="stat-label">Completed</div>
                        <div class="stat-value">45</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-success" style="width: 90%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overdue -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="stat-card-modern h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="stat-icon-modern bg-gradient-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill">Action</span>
                        </div>
                        <div class="stat-label text-danger">Overdue</div>
                        <div class="stat-value text-danger">07</div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar bg-danger" style="width: 15%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Completion Rate Chart -->
                <div class="col-lg-8">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-semibold mb-0">Completion Rate</h5>
                                <select class="form-select form-select-sm" style="width: auto;">
                                    <option>Last 7 Days</option>
                                    <option>Last 30 Days</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <!-- Chart bars container -->
                            <div class="chart-bar-container">
                                <!-- Mon -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 65%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 80%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Mon</span>
                                </div>
                                <!-- Tue -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 80%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 95%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Tue</span>
                                </div>
                                <!-- Wed -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 45%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 60%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Wed</span>
                                </div>
                                <!-- Thu -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 90%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 100%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Thu</span>
                                </div>
                                <!-- Fri -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 70%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 85%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Fri</span>
                                </div>
                                <!-- Sat -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 50%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 55%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Sat</span>
                                </div>
                                <!-- Sun -->
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 30%;"></div>
                                        <div class="chart-bar bar-gradient-blue" style="height: 35%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Sun</span>
                                </div>
                            </div>
                            <!-- Legend -->
                            <div class="d-flex justify-content-center gap-4 mt-3 small">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 12px; height: 12px; background: linear-gradient(180deg, #10b981 0%, #059669 100%);"></div>
                                    <span class="text-muted">Completed</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 12px; height: 12px; background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);"></div>
                                    <span class="text-muted">Target</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Task Status Pie Chart -->
                <div class="col-lg-4">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Task Status</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <div class="position-relative d-inline-block mb-3" style="width: 150px; height: 150px;">
                                <div class="rounded-circle w-100 h-100 d-flex align-items-center justify-content-center" style="background: conic-gradient(#10b981 0% 56%, #3b82f6 56% 91%, #ef4444 91% 100%);">
                                    <div class="bg-white rounded-circle d-flex flex-column align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                        <span class="fs-3 fw-bold text-dark">80</span>
                                        <small class="text-muted text-uppercase" style="font-size: 10px;">Total</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-start mt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-success" style="width: 8px; height: 8px;"></div>
                                        <small class="text-muted">Completed</small>
                                    </div>
                                    <small class="fw-bold">56%</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-primary" style="width: 8px; height: 8px;"></div>
                                        <small class="text-muted">Active</small>
                                    </div>
                                    <small class="fw-bold">35%</small>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-danger" style="width: 8px; height: 8px;"></div>
                                        <small class="text-muted">Overdue</small>
                                    </div>
                                    <small class="fw-bold">9%</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Project Progress Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="chart-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Project Progress</h5>
                        </div>
                        <div class="card-body p-4">
                            <!-- Design System -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium">Design System</span>
                                    <span class="fw-bold text-muted">85%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: 85%"></div>
                                </div>
                            </div>

                            <!-- Mobile App -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium">Mobile App</span>
                                    <span class="fw-bold text-muted">60%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: 60%"></div>
                                </div>
                            </div>

                            <!-- Website Redesign -->
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium">Website Redesign</span>
                                    <span class="fw-bold text-muted">40%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: 40%"></div>
                                </div>
                            </div>

                            <!-- API Integration -->
                            <div class="mb-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-medium">API Integration</span>
                                    <span class="fw-bold text-muted">95%</span>
                                </div>
                                <div class="progress" style="height: 10px;">
                                    <div class="progress-bar bg-primary" style="width: 95%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Performance Summary -->
            <div class="row">
                <div class="col-12">
                    <div class="chart-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Team Performance Summary</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">Average Completion Rate</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">87%</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">On-Time Delivery</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">92%</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="text-muted small mb-1">Active Team Members</p>
                                    <p class="fs-3 fw-bold text-dark mb-0">15</p>
                                </div>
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