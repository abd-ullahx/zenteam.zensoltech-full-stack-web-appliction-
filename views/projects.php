<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Management - Attendance & Project Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Attendance & Project Management System</h1>
            <nav>
                <ul>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/">Dashboard</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/attendance">Attendance</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/projects" class="active">Projects</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/login">Login</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="projects-section">
                <h2>Project Management</h2>
                
                <div class="project-form">
                    <h3>Create New Project</h3>
                    <form>
                        <div class="form-group">
                            <label for="project_name">Project Name:</label>
                            <input type="text" id="project_name" name="project_name" required>
                        </div>
                        <div class="form-group">
                            <label for="project_description">Description:</label>
                            <textarea id="project_description" name="project_description" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="start_date">Start Date:</label>
                            <input type="date" id="start_date" name="start_date" required>
                        </div>
                        <div class="form-group">
                            <label for="end_date">End Date:</label>
                            <input type="date" id="end_date" name="end_date" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status">
                                <option value="planning">Planning</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="on_hold">On Hold</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="team_members">Team Members:</label>
                            <input type="text" id="team_members" name="team_members" placeholder="Enter comma-separated names">
                        </div>
                        <button type="submit" class="btn btn-primary">Create Project</button>
                    </form>
                </div>

                <div class="project-list">
                    <h3>Active Projects</h3>
                    <div class="project-cards">
                        <div class="project-card">
                            <div class="project-header">
                                <h4>Website Redesign</h4>
                                <span class="status in-progress">In Progress</span>
                            </div>
                            <div class="project-body">
                                <p>Complete redesign of company website with modern UI/UX.</p>
                                <div class="project-meta">
                                    <span><strong>Start:</strong> Jan 15, 2024</span>
                                    <span><strong>End:</strong> Mar 30, 2024</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress" style="width: 75%"></div>
                                    <span class="progress-text">75%</span>
                                </div>
                                <div class="team-members">
                                    <strong>Team:</strong> John, Sarah, Mike
                                </div>
                            </div>
                            <div class="project-actions">
                                <button class="btn btn-sm btn-info">View Details</button>
                                <button class="btn btn-sm btn-warning">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </div>
                        </div>

                        <div class="project-card">
                            <div class="project-header">
                                <h4>Mobile App Development</h4>
                                <span class="status in-progress">In Progress</span>
                            </div>
                            <div class="project-body">
                                <p>Native mobile app for iOS and Android platforms.</p>
                                <div class="project-meta">
                                    <span><strong>Start:</strong> Feb 1, 2024</span>
                                    <span><strong>End:</strong> May 15, 2024</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress" style="width: 45%"></div>
                                    <span class="progress-text">45%</span>
                                </div>
                                <div class="team-members">
                                    <strong>Team:</strong> Jane, David, Lisa, Tom
                                </div>
                            </div>
                            <div class="project-actions">
                                <button class="btn btn-sm btn-info">View Details</button>
                                <button class="btn btn-sm btn-warning">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </div>
                        </div>

                        <div class="project-card">
                            <div class="project-header">
                                <h4>Database Migration</h4>
                                <span class="status in-progress">In Progress</span>
                            </div>
                            <div class="project-body">
                                <p>Migrate legacy database to new cloud infrastructure.</p>
                                <div class="project-meta">
                                    <span><strong>Start:</strong> Jan 1, 2024</span>
                                    <span><strong>End:</strong> Mar 15, 2024</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress" style="width: 90%"></div>
                                    <span class="progress-text">90%</span>
                                </div>
                                <div class="team-members">
                                    <strong>Team:</strong> Robert, Amanda
                                </div>
                            </div>
                            <div class="project-actions">
                                <button class="btn btn-sm btn-info">View Details</button>
                                <button class="btn btn-sm btn-warning">Edit</button>
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
