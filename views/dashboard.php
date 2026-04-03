<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Attendance & Project Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Attendance & Project Management System</h1>
            <nav>
                <ul>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/" class="active">Dashboard</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/attendance">Attendance</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/projects">Projects</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/login">Login</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="dashboard-grid">
                <div class="card">
                    <h3>Today's Attendance</h3>
                    <div class="stats">
                        <div class="stat">
                            <span class="number">12</span>
                            <span class="label">Present</span>
                        </div>
                        <div class="stat">
                            <span class="number">3</span>
                            <span class="label">Absent</span>
                        </div>
                        <div class="stat">
                            <span class="number">2</span>
                            <span class="label">Late</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Active Projects</h3>
                    <div class="project-list">
                        <div class="project-item">
                            <span class="project-name">Website Redesign</span>
                            <span class="progress">75%</span>
                        </div>
                        <div class="project-item">
                            <span class="project-name">Mobile App Development</span>
                            <span class="progress">45%</span>
                        </div>
                        <div class="project-item">
                            <span class="project-name">Database Migration</span>
                            <span class="progress">90%</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3>Quick Actions</h3>
                    <div class="actions">
                        <button class="btn btn-primary">Mark Attendance</button>
                        <button class="btn btn-secondary">New Project</button>
                        <button class="btn btn-info">Generate Report</button>
                    </div>
                </div>

                <div class="card">
                    <h3>Recent Activity</h3>
                    <div class="activity-list">
                        <div class="activity-item">
                            <span class="time">2 hours ago</span>
                            <span class="description">John Doe marked attendance</span>
                        </div>
                        <div class="activity-item">
                            <span class="time">3 hours ago</span>
                            <span class="description">Project "Website Redesign" updated</span>
                        </div>
                        <div class="activity-item">
                            <span class="time">5 hours ago</span>
                            <span class="description">New team member added</span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
