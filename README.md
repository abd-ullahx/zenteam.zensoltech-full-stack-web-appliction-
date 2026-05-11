# 🚀 ZenTeams - Advanced Team & Attendance Ecosystem

ZenTeams is a high-performance, real-time enterprise management system designed by **Zensol Tech**. It streamlines HR operations, automates attendance with geofencing, and fosters team collaboration through integrated project management and real-time communication tools.

---

## 🌟 Key Features

### 🏢 HR & Policy Management
- **Automated Policy Sync**: System-wide policy updates with automated email broadcasts to all staff levels.
- **Role-Based Access Control (RBAC)**: Distinct panels for Admin, HR, Project Managers, and Employees.
- **Document Management**: Centralized storage for company policies, contracts, and attachments.

### 🕒 Smart Attendance & Leave
- **Geofencing Validation**: Secure attendance marking restricted to defined geographic perimeters.
- **Mobile-Ready APIs**: Dedicated endpoints for cross-platform mobile attendance and leave tracking.
- **Dynamic Leave Management**: Real-time balance tracking, application workflow, and history logs.

### 📊 Project & Team Collaboration
- **Real-time Project Chat**: Built-in team messaging with file sharing, typing indicators, and instant notifications (powered by Reverb/Pusher).
- **Project Analytics**: Visual tracking of project deadlines, team performance, and progress indicators.
- **Candidate Pipeline**: HR module for tracking candidate profiles, interview status, and recruitment history.

---

## 🛠 Technology Stack

- **Backend**: Laravel 12.x (PHP 8.2+)
- **Frontend**: Blade, Tailwind CSS 4.x, Vite
- **Real-time**: Laravel Reverb / Pusher
- **Database**: MySQL / MariaDB
- **Documentation**: [Attendance API Guide](Attendance_API_DOCUMENTATION.md) | [Zensol API Guide](ZENSOL_API_DOCUMENTATION.md)

---

## 🚀 Installation & Local Setup

### Prerequisites
- PHP ^8.2
- Composer
- Node.js & NPM
- MySQL

### Setup Steps
1. **Clone & Install**
   ```bash
   git clone <repository-url>
   cd zenteams
   composer install
   npm install
   ```

2. **Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Database & Assets**
   ```bash
   php artisan migrate --seed
   npm run build
   ```

4. **Serve**
   ```bash
   php artisan serve
   ```

---

## 🌐 Deployment Guide (cPanel)

For deploying as a subdomain (e.g., `zenteams.zensoltech.com`):

1. **Build Locally**: Run `npm run build` locally to generate the `public/build` directory.
2. **Environment**: Update `.env` with production keys (`APP_ENV=production`, `APP_DEBUG=false`).
3. **Storage Link**: Run `php artisan storage:link` on the server or via a web route.
4. **Real-time Config**: If Reverb is restricted, switch `BROADCAST_CONNECTION` to `pusher` in your production `.env`.
5. **Cron Job**: Add the following cron via cPanel GUI to handle queues and scheduled emails:
   ```bash
   * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
   ```

---

## 📄 License

Developed by **Zensol Tech**. All rights reserved.
