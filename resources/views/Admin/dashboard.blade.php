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
    <title>Zen Teams | Admin Dashboard</title>
</head>
<body class="bg-dashboard">
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('Admin.partials.flash-messages')

            <!-- Welcome Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="h4 fw-semibold mb-1">Welcome Back, {{ Auth::user()->name }}!</h2>
                        <p class="text-secondary mb-0">Here's what's happening with your admin dashboard today.</p>
                    </div>
                    <div class="badge bg-light text-dark rounded-pill px-3 py-2 mt-2 mt-sm-0" style="font-size: 0.9rem;">
                        <i class="far fa-calendar-alt me-2"></i> {{ now()->format('F d, Y') }}
                    </div>
                </div>
            </div>

            <!-- Modern Stats Grid -->
            <div class="row g-3 mb-4">
                <!-- Total Users -->
                <div class="col-6 col-lg-3">
                    <div class="stat-card-modern">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="stat-icon-modern bg-gradient-blue">
                                <i class="fas fa-users"></i>
                            </div>
                            <span class="badge badge-soft-success">+12%</span>
                        </div>
                        <div class="stat-label">Total Users</div>
                        <div class="stat-value">1,248</div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-primary" style="width: 75%"></div>
                        </div>
                    </div>
                </div>

                <!-- Active Employees -->
                <div class="col-6 col-lg-3">
                    <div class="stat-card-modern">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="stat-icon-modern bg-gradient-green">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill">-4%</span>
                        </div>
                        <div class="stat-label">Active Employees</div>
                        <div class="stat-value">856</div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>
                    </div>
                </div>

                <!-- Pending Approvals -->
                <div class="col-6 col-lg-3">
                    <div class="stat-card-modern">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="stat-icon-modern bg-gradient-warning">
                                <i class="fas fa-clipboard-check"></i>
                            </div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">Action</span>
                        </div>
                        <div class="stat-label">Pending Approvals</div>
                        <div class="stat-value">24</div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-warning" style="width: 30%"></div>
                        </div>
                    </div>
                </div>

                <!-- Leave Requests -->
                <div class="col-6 col-lg-3">
                    <div class="stat-card-modern">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="stat-icon-modern bg-gradient-orange">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <span class="badge badge-soft-success">+6%</span>
                        </div>
                        <div class="stat-label">Leave Requests</div>
                        <div class="stat-value">18</div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-info" style="width: 45%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Row -->
            <div class="row g-4">
                <!-- Left Column (Charts) -->
                <div class="col-lg-8">
                    <!-- User Growth Chart -->
                    <div class="chart-card mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">User Growth</h5>
                        </div>
                        <div class="card-body p-4 text-center">
                            <div class="py-4">
                                <i class="fas fa-chart-line fa-4x text-primary mb-3"></i>
                                <p class="text-muted">User growth chart visualization</p>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Trends -->
                    <div class="chart-card">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-semibold mb-0">Attendance Trends</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="chart-bar-container">
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 85%;"></div>
                                        <div class="chart-bar bar-gradient-red" style="height: 10%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Mon</span>
                                </div>
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 82%;"></div>
                                        <div class="chart-bar bar-gradient-red" style="height: 12%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Tue</span>
                                </div>
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 88%;"></div>
                                        <div class="chart-bar bar-gradient-red" style="height: 8%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Wed</span>
                                </div>
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 84%;"></div>
                                        <div class="chart-bar bar-gradient-red" style="height: 10%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Thu</span>
                                </div>
                                <div class="chart-bar-item">
                                    <div class="d-flex gap-1 align-items-end" style="height: 160px;">
                                        <div class="chart-bar bar-gradient-green" style="height: 80%;"></div>
                                        <div class="chart-bar bar-gradient-red" style="height: 15%;"></div>
                                    </div>
                                    <span class="chart-bar-label">Fri</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center gap-4 mt-3 small">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 12px; height: 12px; background: linear-gradient(180deg, #10b981 0%, #059669 100%);"></div>
                                    <span class="text-muted">Present</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded" style="width: 12px; height: 12px; background: linear-gradient(180deg, #ef4444 0%, #dc2626 100%);"></div>
                                    <span class="text-muted">Absent</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column (Alerts, Activity, Quick Actions) -->
                <div class="col-lg-4">
                    <!-- System Alerts -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0">System Alerts</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning d-flex align-items-start gap-3 mb-3">
                                <i class="fas fa-exclamation-triangle mt-1 text-warning"></i>
                                <div>
                                    <h6 class="fw-bold small mb-1">Pending Approvals</h6>
                                    <p class="text-muted small mb-0">24 candidate applications awaiting review</p>
                                </div>
                            </div>
                            <div class="alert alert-info d-flex align-items-start gap-3 mb-0">
                                <i class="fas fa-info-circle mt-1 text-info"></i>
                                <div>
                                    <h6 class="fw-bold small mb-1">System Update</h6>
                                    <p class="text-muted small mb-0">New features available in v2.1</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0">Recent Activity</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex align-items-start gap-3 px-0 py-3">
                                    <div class="bg-primary rounded-circle flex-shrink-0" style="width: 8px; height: 8px; margin-top: 6px;"></div>
                                    <div class="flex-grow-1 border-bottom pb-3">
                                        <p class="fw-semibold small mb-1">New user registered</p>
                                        <p class="text-muted small mb-0">John Doe • 5 min ago</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-start gap-3 px-0 py-3">
                                    <div class="bg-success rounded-circle flex-shrink-0" style="width: 8px; height: 8px; margin-top: 6px;"></div>
                                    <div class="flex-grow-1 border-bottom pb-3">
                                        <p class="fw-semibold small mb-1">Leave request approved</p>
                                        <p class="text-muted small mb-0">Jane Smith • 12 min ago</p>
                                    </div>
                                </div>
                                <div class="list-group-item d-flex align-items-start gap-3 px-0 py-3">
                                    <div class="bg-warning rounded-circle flex-shrink-0" style="width: 8px; height: 8px; margin-top: 6px;"></div>
                                    <div>
                                        <p class="fw-semibold small mb-1">Failed login attempt</p>
                                        <p class="text-muted small mb-0">Unknown • 1 hour ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-6">
                                    <button class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center gap-2">
                                        <i class="fas fa-user-plus text-primary fa-lg"></i>
                                        <span class="small fw-medium">Add User</span>
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-outline-secondary w-100 py-3 d-flex flex-column align-items-center gap-2">
                                        <i class="fas fa-clock text-info fa-lg"></i>
                                        <span class="small fw-medium">Attendance</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

<!-- Prevent back button after logout -->
<script>
(function() {
    if (window.history && window.history.pushState) {
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, null, window.location.href);
        };
    }
})();
</script>

<!-- Initialize Bootstrap Dropdowns -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all dropdowns
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function(dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });
    console.log('Bootstrap dropdowns initialized:', dropdownList.length);
    
    // Manual toggle function for profile dropdown
    window.toggleProfileDropdown = function() {
        var dropdownEl = document.querySelector('.dropdown .dropdown-toggle');
        if (dropdownEl) {
            var dropdown = bootstrap.Dropdown.getInstance(dropdownEl);
            if (!dropdown) {
                dropdown = new bootstrap.Dropdown(dropdownEl);
            }
            dropdown.toggle();
            console.log('Dropdown toggled manually');
        }
    };
});
</script>

<!-- Admin Notification System -->
<script>
// Disable notifications for admin panel to prevent 500 errors
window.NotificationManager = class {
    constructor() {
        console.log('Admin panel - Notifications disabled');
    }
    init() { return; }
    fetchNotifications() { return; }
    markAsRead() { return; }
    markAllAsRead() { return; }
};
</script>

</body>
</html>