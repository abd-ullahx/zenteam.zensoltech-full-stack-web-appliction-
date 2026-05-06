# Project Live Chat System Setup Guide

This guide will help you set up and configure the live chat system for project updates between managers and team members using Laravel Reverb.

## 🚀 Features Implemented

- **Real-time messaging** between managers and team members on specific projects
- **File attachment support** with upload and download functionality
- **Typing indicators** to show when someone is typing
- **Beautiful responsive UI** with Bootstrap 5
- **WebSocket connections** using Laravel Reverb
- **Access control** - only project members can participate in chat
- **Cross-platform** - works on both manager and employee panels

## 📋 Prerequisites

1. **Laravel 10+** with existing project structure
2. **Node.js and npm** installed
3. **Database** (SQLite/MySQL/PostgreSQL) configured
4. **Existing user authentication** system with roles (manager, employee)

## 🛠️ Setup Instructions

### 1. Install Laravel Reverb

```bash
composer require laravel/reverb
php artisan reverb:install
php artisan migrate
```

### 2. Configure Environment Variables

Add these to your `.env` file:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=your-app-id
REVERB_APP_KEY=your-app-key
REVERB_APP_SECRET=your-app-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http
```

### 3. Run Database Migrations

```bash
php artisan migrate
```

This will create/update the following tables:
- `project_updates` (for chat messages)
- `project_attachments` (for file attachments)
- `project_team_members` (for project access control)

### 4. Install Frontend Dependencies

```bash
npm install
```

### 5. Start Reverb Server

```bash
php artisan reverb:start
```

### 6. Start Laravel Development Server

```bash
php artisan serve
```

## 📁 File Structure

### New Files Created:

```
app/
├── Events/
│   ├── ProjectMessageSent.php      # Real-time message broadcasting
│   └── ProjectTyping.php         # Typing indicator broadcasting
├── Http/Controllers/
│   └── ProjectChatController.php  # Chat API endpoints
└── Models/
    └── ProjectAttachment.php       # File attachment model (updated)

resources/views/
└── partials/
    └── project-chat-modal.blade.php # Chat UI modal

public/js/
└── shared/
    └── chat.js                   # Shared chat functionality

database/migrations/
└── 2026_05_05_160000_add_message_id_to_project_attachments_table.php
```

### Updated Files:

```
routes/web.php                    # Chat API routes
routes/channels.php               # Channel authorization
config/broadcasting.php           # Broadcasting configuration
.env.example                     # Environment variables
package.json                     # Laravel Echo dependency
resources/views/Project_Manager/project.blade.php
resources/views/employee/projects.blade.php
public/js/manager.js
public/js/employee.js
app/Models/ProjectUpdate.php
app/Models/ProjectAttachment.php
```

## 🔧 Configuration Details

### Broadcasting Configuration

The system uses Laravel Reverb for WebSocket connections. The configuration is set in:
- `config/broadcasting.php` - Reverb connection settings
- `routes/channels.php` - Channel authorization logic

### Channel Authorization

Only users who are:
1. **Project managers** (who created the project)
2. **Team members** (assigned to the project)

Can access the project chat channel.

### File Upload Settings

- **Max file size**: 10MB
- **Allowed types**: Images, PDFs, Word documents, Excel files, text files
- **Storage**: `storage/app/public/project-attachments/{project_id}/`

## 🧪 Testing the Chat System

### 1. Create Test Data

1. **Create a project** as a manager
2. **Add team members** to the project
3. **Log in** as both manager and employee (in different browsers)

### 2. Test Chat Features

1. **Open project chat** - Click the "Chat" button on any project card
2. **Send messages** - Type and send text messages
3. **Test real-time** - Messages should appear instantly in both browsers
4. **Upload files** - Click the paperclip icon to upload files
5. **Download attachments** - Click on attached files to download
6. **Typing indicators** - See when someone is typing

### 3. Test Access Control

1. **Unauthorized access** - Try to access chat of projects you're not a member of
2. **Role-based access** - Verify only managers and team members can chat

## 🔍 Troubleshooting

### Common Issues:

1. **WebSocket connection fails**
   - Check Reverb server is running: `php artisan reverb:start`
   - Verify environment variables are correct
   - Check browser console for connection errors

2. **Messages not appearing in real-time**
   - Verify channel authorization in `routes/channels.php`
   - Check if user is actually a project member
   - Ensure Echo is properly initialized

3. **File upload not working**
   - Check `storage/app/public` directory permissions
   - Verify file size limits in PHP configuration
   - Ensure `php artisan storage:link` has been run

4. **Access denied errors**
   - Verify user roles and project membership
   - Check authentication middleware on routes
   - Review channel authorization logic

### Debug Commands:

```bash
# Check Reverb status
php artisan reverb:status

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Check routes
php artisan route:list --name=chat
```

## 🎨 UI Features

### Chat Modal Features:
- **Responsive design** - Works on mobile and desktop
- **Message history** - Loads previous messages
- **Date separators** - Groups messages by date
- **User avatars** - Shows initials with online status
- **Character counter** - Shows message length (max 1000 chars)
- **File preview** - Shows uploaded file information
- **Typing indicators** - Shows who is currently typing

### Message Styling:
- **Sent messages** - Blue background on the right
- **Received messages** - White background on the left
- **Attachments** - File icons with download links
- **Timestamps** - Shows formatted time for each message

## 🔒 Security Considerations

1. **Channel Authorization** - Only project members can listen to chat
2. **File Upload Validation** - File type and size restrictions
3. **CSRF Protection** - All forms protected with CSRF tokens
4. **Authentication Required** - All chat routes require login
5. **Role-based Access** - Different access levels for managers/employees

## 🚀 Performance Optimizations

1. **Lazy Loading** - Messages loaded on-demand when chat opens
2. **Efficient Broadcasting** - Only sends to relevant users
3. **File Storage** - Organized by project ID for easy management
4. **Connection Management** - Proper cleanup when modal closes

## 📱 Mobile Support

The chat system is fully responsive and works on:
- **iOS Safari** and **Chrome** on mobile
- **Android Chrome** and other browsers
- **Tablets** and **small screens**

## 🔮 Future Enhancements

Potential improvements to consider:
1. **Message reactions** (emoji responses)
2. **Message editing** and **deletion**
3. **Read receipts** for messages
4. **Push notifications** for new messages
5. **Message search** functionality
6. **Voice messages** support
7. **Video calling** integration
8. **Message threading** for organized discussions

## 📞 Support

If you encounter issues:
1. Check browser console for JavaScript errors
2. Verify Laravel logs (`storage/logs/laravel.log`)
3. Ensure all migrations have run
4. Test with different user roles
5. Check network requests in browser dev tools

---

**🎉 Your live chat system is now ready!** 

Managers and team members can now communicate in real-time on specific projects with file sharing capabilities.
