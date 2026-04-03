<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Attendance & Project Management System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-card">
                <div class="login-header">
                    <h1>Attendance & Project Management System</h1>
                    <h2>Login</h2>
                </div>
                
                <form class="login-form">
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="user_type">Login As:</label>
                        <select id="user_type" name="user_type">
                            <option value="admin">Administrator</option>
                            <option value="hr">HR Manager</option>
                            <option value="manager">Manager</option>
                            <option value="employee">Employee</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">Login</button>
                </form>
                
                <div class="login-footer">
                    <p>Default Credentials:</p>
                    <p>Admin: admin / admin123</p>
                    <p>HR Manager: hr / hr123</p>
                    <p>Manager: manager / manager123</p>
                    <p>Employee: employee / emp123</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
