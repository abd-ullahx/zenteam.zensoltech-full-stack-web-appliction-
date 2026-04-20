<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZenTeams | HR Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="css/employee-dashboard.css">
    <link rel="stylesheet" href="css/hr-dashboard.css">
    <link rel="stylesheet" href="css/hr-charts.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-dashboard">

<!-- HEADER (STATIC) -->
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">ZenTeams HR</span>
</nav>

<main class="main-content p-3 p-lg-4">
    <div class="container-fluid">

        <!-- Welcome -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">HR Dashboard</h2>
                <p class="text-secondary mb-0">Welcome back, Admin! Here's what's happening today.</p>
            </div>
            <small class="text-muted">Wednesday, 15 April 2026</small>
        </div>

        <!-- STATS -->
        <div class="row g-3 mb-4">

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-users stat-icon-hr stat-icon-blue"></i>
                    <div class="stat-value-hr">120</div>
                    <div class="stat-label-hr">Total Applicants</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-clock stat-icon-hr stat-icon-orange"></i>
                    <div class="stat-value-hr">35</div>
                    <div class="stat-label-hr">Pending Applications</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-calendar-check stat-icon-hr stat-icon-teal"></i>
                    <div class="stat-value-hr">5</div>
                    <div class="stat-label-hr">Interviews Today</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-user-check stat-icon-hr stat-icon-green"></i>
                    <div class="stat-value-hr">80</div>
                    <div class="stat-label-hr">Active Employees</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-users-cog stat-icon-hr stat-icon-purple"></i>
                    <div class="stat-value-hr">95</div>
                    <div class="stat-label-hr">Total Employees</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-clipboard-list stat-icon-hr stat-icon-pink"></i>
                    <div class="stat-value-hr">12</div>
                    <div class="stat-label-hr">HR Requests</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-calendar-day stat-icon-hr stat-icon-cyan"></i>
                    <div class="stat-value-hr">60</div>
                    <div class="stat-label-hr">Attendance Today</div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="stat-card-hr">
                    <i class="fas fa-bell stat-icon-hr stat-icon-red"></i>
                    <div class="stat-value-hr">3</div>
                    <div class="stat-label-hr">Actions Needed</div>
                </div>
            </div>

        </div>

        <!-- CHARTS -->
        <div class="row g-4 mb-4">

            <div class="col-lg-8">
                <div class="chart-card">
                    <h5>Recruitment Pipeline</h5>
                    <canvas id="recruitmentChart"></canvas>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="chart-card">
                    <h5>Attendance Trend</h5>
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>

        </div>

        <div class="row g-4">

            <div class="col-lg-4">
                <div class="chart-card">
                    <h5>Leave Distribution</h5>
                    <canvas id="leaveChart"></canvas>
                </div>
            </div>

            <!-- RECENT ACTIVITY -->
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5>Recent Activities</h5>

                    <div class="mt-3">

                        <div class="d-flex gap-2 mb-3">
                            <i class="fas fa-user text-primary"></i>
                            <div>
                                <b>New Employee Added</b>
                                <p class="mb-0 small text-muted">Ali joined the company</p>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <i class="fas fa-calendar text-success"></i>
                            <div>
                                <b>Leave Approved</b>
                                <p class="mb-0 small text-muted">Sara leave approved</p>
                            </div>
                        </div>

                        <div class="text-muted small text-center mt-3">
                            No more activities
                        </div>

                    </div>
                </div>
            </div>

            <!-- APPROVALS -->
            <div class="col-lg-4">
                <div class="chart-card">
                    <h5>Pending Approvals</h5>

                    <div class="mt-3">

                        <div class="border p-2 mb-2 rounded">
                            <b>Ahmed Khan</b>
                            <p class="mb-1 small">Leave Request</p>
                            <button class="btn btn-success btn-sm">Approve</button>
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </div>

                        <div class="border p-2 mb-2 rounded">
                            <b>Fatima Ali</b>
                            <p class="mb-1 small">Attendance Correction</p>
                            <button class="btn btn-success btn-sm">Approve</button>
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
</main>

<script>
    // Recruitment Chart
    new Chart(document.getElementById('recruitmentChart'), {
        type: 'bar',
        data: {
            labels: ['Applied', 'Screened', 'Interview', 'Offer', 'Hired'],
            datasets: [{
                label: 'Candidates',
                data: [120, 80, 50, 30, 20],
                backgroundColor: ['#6366f1', '#8b5cf6', '#14b8a6', '#f97316', '#22c55e']
            }]
        }
    });

    // Attendance Chart
    new Chart(document.getElementById('attendanceChart'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri'],
            datasets: [
                {
                    label: 'Present',
                    data: [80, 85, 90, 88, 92],
                    borderColor: 'green',
                    fill: true
                },
                {
                    label: 'Absent',
                    data: [5, 3, 2, 4, 1],
                    borderColor: 'red',
                    fill: true
                }
            ]
        }
    });

    // Leave Chart
    new Chart(document.getElementById('leaveChart'), {
        type: 'doughnut',
        data: {
            labels: ['Sick', 'Casual', 'Annual'],
            datasets: [{
                data: [10, 15, 5],
                backgroundColor: ['#f43f5e', '#3b82f6', '#f59e0b']
            }]
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>