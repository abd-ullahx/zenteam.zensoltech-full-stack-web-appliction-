# Attendance and Project Management System

A web-based system for managing employee attendance and project tracking. This project provides a simple interface for tracking daily attendance, managing projects, and monitoring team progress.

## Features

- **Attendance Management**
  - Mark daily attendance (Present, Absent, Late, Half Day)
  - View attendance records and statistics
  - Employee attendance tracking

- **Project Management**
  - Create and manage projects
  - Track project progress with visual indicators
  - Assign team members to projects
  - Project status monitoring

- **Dashboard**
  - Overview of today's attendance
  - Active projects and their progress
  - Recent activity feed
  - Quick action buttons

- **User Management**
  - Role-based login system (Admin, Manager, Employee)
  - Secure authentication

## Installation

### Prerequisites
- PHP 8.2 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- Modern web browser

### Quick Start

1. **Using PHP Built-in Server**
   ```bash
   cd "Attendance and Project Management System"
   php -S localhost:8000
   ```

2. **Access the Application**
   Open your browser and navigate to: `http://localhost:8000`

### Default Login Credentials
- **Admin**: username: `admin`, password: `admin123`
- **HR Manager**: username: `hr`, password: `hr123`
- **Manager**: username: `manager`, password: `manager123`  
- **Employee**: username: `employee`, password: `emp123`

## Project Structure

```
Attendance and Project Management System/
├── index.php              # Main entry point and router
├── views/                 # PHP view files
│   ├── dashboard.php      # Main dashboard
│   ├── attendance.php     # Attendance management
│   ├── projects.php       # Project management
│   └── login.php          # Login page
├── css/
│   └── style.css          # Stylesheets
├── js/                    # JavaScript files (empty for now)
├── composer.json          # Dependencies (for future Laravel integration)
└── README.md              # This file
```

## Usage

### Dashboard
- View attendance statistics for today
- See active projects and their completion status
- Access quick actions for common tasks
- Monitor recent system activity

### Attendance Management
- Mark employee attendance with various status options
- View and edit attendance records
- Filter and search attendance data
- Generate attendance reports

### Project Management
- Create new projects with details and team assignments
- Track project progress with visual progress bars
- Update project status and milestones
- Manage team member assignments

## Future Enhancements

This is currently a basic PHP implementation. Planned enhancements include:

- Full Laravel framework integration
- Database integration (MySQL/PostgreSQL)
- REST API endpoints
- Advanced reporting and analytics
- Email notifications
- File upload capabilities
- Mobile-responsive design improvements
- User role permissions system
- Time tracking functionality
- Calendar integration

## Technical Notes

This project was created as a starting point for an attendance and project management system. It currently uses:
- Pure PHP for backend logic
- HTML5, CSS3 for frontend
- Responsive design with CSS Grid and Flexbox
- No external dependencies (runs on basic PHP setup)

## Contributing

Feel free to modify and enhance this project according to your specific requirements.

## License

This project is open-source and available under the MIT License.
