<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - Attendance & Project Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Attendance & Project Management System</h1>
            <nav>
                <ul>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/">Dashboard</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/attendance" class="active">Attendance</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/projects">Projects</a></li>
                    <li><a href="/Attendance%20and%20Project%20Management%20System/login">Login</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="attendance-section">
                <h2>Attendance Management</h2>
                
                <div class="attendance-form">
                    <h3>Mark Attendance</h3>
                    <form>
                        <div class="form-group">
                            <label for="employee_id">Employee ID:</label>
                            <input type="text" id="employee_id" name="employee_id" required>
                        </div>
                        <div class="form-group">
                            <label for="employee_name">Employee Name:</label>
                            <input type="text" id="employee_name" name="employee_name" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status">
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="late">Late</option>
                                <option value="half_day">Half Day</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Mark Attendance</button>
                    </form>
                </div>

                <div class="attendance-records">
                    <h3>Today's Attendance Records</h3>
                    <table class="attendance-table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>EMP001</td>
                                <td>John Doe</td>
                                <td><span class="status present">Present</span></td>
                                <td>9:00 AM</td>
                                <td>6:00 PM</td>
                                <td>
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP002</td>
                                <td>Jane Smith</td>
                                <td><span class="status late">Late</span></td>
                                <td>9:30 AM</td>
                                <td>-</td>
                                <td>
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>EMP003</td>
                                <td>Mike Johnson</td>
                                <td><span class="status absent">Absent</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td>
                                    <button class="btn btn-sm btn-info">Edit</button>
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
