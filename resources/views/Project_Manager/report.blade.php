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
    <title>Zen Teams | Reports</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div>
                    <h1 class="fs-2 fw-bold text-dark mb-1">Reports</h1>
                    <p class="text-muted mb-0">Analyze project and team performance</p>
                </div>
                <button class="btn btn-primary">
                    <i class="fas fa-download me-2"></i>Export Report
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <!-- Total Projects -->
                <div class="col-md-4">
                    <div class="stat-card-modern h-100">
                        <div class="stat-label">Total Projects</div>
                        <div class="stat-value">24</div>
                        <small class="text-success fw-semibold">+12% from last month</small>
                    </div>
                </div>

                <!-- Completion Rate -->
                <div class="col-md-4">
                    <div class="stat-card-modern h-100">
                        <div class="stat-label">Completion Rate</div>
                        <div class="stat-value">87%</div>
                        <small class="text-success fw-semibold">+5% from last month</small>
                    </div>
                </div>

                <!-- Team Productivity -->
                <div class="col-md-4">
                    <div class="stat-card-modern h-100">
                        <div class="stat-label">Team Productivity</div>
                        <div class="stat-value">92%</div>
                        <small class="text-success fw-semibold">+3% from last month</small>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-4 mb-4">
                <!-- Project Performance Chart -->
                <div class="col-lg-6">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Project Performance</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-end justify-content-between" style="height: 200px;">
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 50%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 17%;"></div>
                                    </div>
                                    <small class="text-muted">Jan</small>
                                </div>
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 75%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 10%;"></div>
                                    </div>
                                    <small class="text-muted">Feb</small>
                                </div>
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 60%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 25%;"></div>
                                    </div>
                                    <small class="text-muted">Mar</small>
                                </div>
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 90%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 10%;"></div>
                                    </div>
                                    <small class="text-muted">Apr</small>
                                </div>
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 80%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 15%;"></div>
                                    </div>
                                    <small class="text-muted">May</small>
                                </div>
                                <div class="text-center flex-fill">
                                    <div class="d-flex justify-content-center gap-1" style="height: 150px;">
                                        <div class="bg-success rounded-top" style="width: 20px; height: 100%;"></div>
                                        <div class="bg-danger rounded-top" style="width: 20px; height: 10%;"></div>
                                    </div>
                                    <small class="text-muted">Jun</small>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center gap-4 mt-3 small">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-success rounded" style="width: 12px; height: 12px;"></div>
                                    <span>Completed</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-danger rounded" style="width: 12px; height: 12px;"></div>
                                    <span>Delayed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Team Productivity Trend -->
                <div class="col-lg-6">
                    <div class="chart-card h-100">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Team Productivity Trend</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center py-4">
                                <i class="fas fa-chart-line fa-4x text-primary mb-3"></i>
                                <p class="text-muted">Chart visualization placeholder</p>
                            </div>
                            <div class="d-flex justify-content-center mt-3">
                                <div class="d-flex align-items-center gap-2 text-primary">
                                    <i class="fas fa-arrow-right"></i>
                                    <span class="fw-medium">Tasks Completed</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Row -->
            <div class="row g-4">
                <!-- Top Performers -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold text-dark mb-4">Top Performers</h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small">1.</span>
                                        <span class="fw-medium">Mike Chen</span>
                                    </div>
                                    <span class="text-muted small">58 tasks</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small">2.</span>
                                        <span class="fw-medium">Jessica Martinez</span>
                                    </div>
                                    <span class="text-muted small">63 tasks</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small">3.</span>
                                        <span class="fw-medium">David Lee</span>
                                    </div>
                                    <span class="text-muted small">47 tasks</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="text-muted small">4.</span>
                                        <span class="fw-medium">Sarah Johnson</span>
                                    </div>
                                    <span class="text-muted small">42 tasks</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Status Summary -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="fw-bold text-dark mb-4">Project Status Summary</h5>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-medium small">On Track</span>
                                    <span class="text-muted small">18 projects</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 75%"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-medium small">At Risk</span>
                                    <span class="text-muted small">4 projects</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: 17%"></div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="fw-medium small">Delayed</span>
                                    <span class="text-muted small">2 projects</span>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-danger" style="width: 8%"></div>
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