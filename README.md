# ZenTeams - Attendance and Project Management System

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

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd zenteams
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   Copy `.env.example` to `.env` and configure your database settings.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Start the application**
   ```bash
   php artisan serve
   ```

## Default Login Credentials
- **Admin**: username: `admin`, password: `admin123`
- **HR Manager**: username: `hr`, password: `hr123`
- **Manager**: username: `manager`, password: `manager123`  
- **Employee**: username: `employee`, password: `emp123`

## License

This project is open-source and available under the MIT License.
