<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProjectManager\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');





//admin routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    //user route
    Route::get('/user',function(){
        return view('admin.user');
    })->name('admin.user');
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');




    
      //role route
    Route::get('/role',function(){
        return view('admin.role');
    })->name('admin.role');


    //condidates
        Route::get('/condidates',function(){
        return view('admin.condidates');
    })->name('admin.condidates');

    //approval
        Route::get('/approval',function(){
        return view('admin.approval');
    })->name('admin.approval');

       //workflow
        Route::get('/workflow',function(){
        return view('admin.workflow');
    })->name('admin.workflow');

    
       //attendance
        Route::get('/attendance',function(){
        return view('admin.attendance');
    })->name('admin.attendance');

           //leavea
        Route::get('/leavea',function(){
        return view('admin.leavea');
    })->name('admin.leavea');


    
           //reports
        Route::get('/reports',function(){
        return view('admin.reports');
    })->name('admin.reports');

      //auditlog
        Route::get('/auditlog',function(){
        return view('admin.auditlog');
    })->name('admin.auditlog');


     //setting
        Route::get('/setting',function(){
        return view('admin.setting');
    })->name('admin.setting');
});

// Project Manager Routes
Route::prefix('project_manager')->middleware(['auth', 'role:project_manager'])->group(function () {
    Route::get('/dashboard', function () {
        return view('project_manager.dashboard');
    })->name('project_manager.dashboard');

    // project routes
    Route::get('/project', function () {
        return view('project_manager.project');
    })->name('project_manager.project');
    Route::get('/project/create', [ProjectController::class, 'create'])
    ->name('project_manager.project.create');
    Route::post('/project/store', [ProjectController::class, 'store'])
        ->name('project_manager.project.store');
    Route::get('/project/show/{id}', [ProjectController::class, 'show'])
        ->name('project_manager.project.show');
    Route::get('/project/edit/{id}', [ProjectController::class, 'edit'])
        ->name('project_manager.project.edit');
    Route::put('/project/update/{id}', [ProjectController::class, 'update'])
        ->name('project_manager.project.update');
    Route::delete('/project/delete/{id}', [ProjectController::class, 'destroy'])
        ->name('project_manager.project.delete');



    Route::get('/task', function () {
        return view('project_manager.task');
    })->name('project_manager.task');

     Route::get('/team', function () {
        return view('project_manager.team');
    })->name('project_manager.team');

      Route::get('/Dailytask', function () {
        return view('project_manager.Dailytask');
    })->name('project_manager.Dailytask');


     Route::get('/attendance', function () {
        return view('project_manager.attendance');
    })->name('project_manager.attendance');


     Route::get('/leave', function () {
        return view('project_manager.leave');
    })->name('project_manager.leave');


         Route::get('/markattendance', function () {
        return view('project_manager.markattendance');
    })->name('project_manager.markattendance');


        Route::get('/report', function () {
        return view('project_manager.report');
    })->name('project_manager.report');
});



// Employee Routes
Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Employee\DashboardController::class, 'index'])->name('dashboard');
    
    // Job Application Routes with profile completion check
    Route::get('/available-jobs', [App\Http\Controllers\Employee\JobApplicationController::class, 'availableJobs'])->name('available-jobs');
    Route::get('/apply-jobs/{job}', [App\Http\Controllers\Employee\JobApplicationController::class, 'showApplyForm'])->name('apply-jobs');
    Route::post('/apply-jobs/{job}', [App\Http\Controllers\Employee\JobApplicationController::class, 'submitApplication'])->name('apply-jobs.submit');
    Route::get('/view-tracking', [App\Http\Controllers\Employee\JobApplicationController::class, 'viewTracking'])->name('view-tracking');
    Route::post('/accept-offer/{application}', [App\Http\Controllers\Employee\JobApplicationController::class, 'acceptOffer'])->name('accept-offer');
    
    // Profile Routes
    Route::get('/view-details', [App\Http\Controllers\Employee\ProfileController::class, 'viewDetails'])->name('view-details');
    Route::put('/profile/update-candidate', [App\Http\Controllers\Employee\ProfileController::class, 'updateCandidateProfile'])->name('profile.update-candidate');
    Route::get('/offer-letter', [App\Http\Controllers\Employee\JobApplicationController::class, 'offerLetter'])->name('offer-letter');
    Route::get('/offer-letter/download', [App\Http\Controllers\Employee\JobApplicationController::class, 'downloadOfferLetter'])->name('offer-letter.download');
    Route::get('/attendance-summary', [App\Http\Controllers\Employee\AttendanceController::class, 'attendanceSummary'])->name('attendance-summary');
    Route::get('/my-leaves', [App\Http\Controllers\Employee\LeaveController::class, 'index'])->name('my-leaves');
    Route::get('/apply-leave', [App\Http\Controllers\Employee\LeaveController::class, 'create'])->name('apply-leave');
    Route::get('/projects', [App\Http\Controllers\Employee\ProjectController::class, 'index'])->name('projects');
    Route::get('/projects/{project}/updates', [App\Http\Controllers\Employee\ProjectController::class, 'getUpdates'])->name('projects.updates');
    Route::post('/projects/{project}/updates', [App\Http\Controllers\Employee\ProjectController::class, 'storeUpdate'])->name('projects.updates.store');
    Route::get('/my-tasks', [App\Http\Controllers\Employee\TaskController::class, 'myTasks'])->name('my-tasks');
    Route::post('/apply-leave', [App\Http\Controllers\Employee\LeaveController::class, 'store'])->name('apply-leave.store');
    Route::get('/daily-updates', [App\Http\Controllers\Employee\DailyUpdateController::class, 'index'])->name('daily-updates');
    Route::post('/daily-updates', [App\Http\Controllers\Employee\DailyUpdateController::class, 'store'])->name('daily-updates.store');
    Route::put('/daily-updates/{dailyUpdate}', [App\Http\Controllers\Employee\DailyUpdateController::class, 'update'])->name('daily-updates.update');
    Route::delete('/daily-updates/{dailyUpdate}', [App\Http\Controllers\Employee\DailyUpdateController::class, 'destroy'])->name('daily-updates.destroy');
    Route::get('/manual-attendance', [App\Http\Controllers\Employee\AttendanceController::class, 'manualAttendance'])->name('manual-attendance');
    Route::get('/progress-report', [App\Http\Controllers\Employee\DashboardController::class, 'progressReport'])->name('progress-report');
    Route::get('/recent-activities', [App\Http\Controllers\Employee\DashboardController::class, 'recentActivities'])->name('recent-activities');
    
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/history', [App\Http\Controllers\Employee\AttendanceController::class, 'history'])->name('history');
        Route::get('/calendar', [App\Http\Controllers\Employee\AttendanceController::class, 'calendar'])->name('calendar');
        Route::get('/{date}', [App\Http\Controllers\Employee\AttendanceController::class, 'show'])->name('show');
        Route::get('/correction', [App\Http\Controllers\Employee\AttendanceController::class, 'correctionRequest'])->name('correction');
        Route::post('/correction', [App\Http\Controllers\Employee\AttendanceController::class, 'submitCorrection'])->name('correction.submit');
        Route::get('/correction-history', [App\Http\Controllers\Employee\AttendanceController::class, 'correctionHistory'])->name('correction-history');
        Route::get('/monthly-summary', [App\Http\Controllers\Employee\AttendanceController::class, 'monthlySummary'])->name('monthly-summary');
        Route::post('/mark', [App\Http\Controllers\Employee\AttendanceController::class, 'markAttendance'])->name('mark');
        Route::post('/check-out', [App\Http\Controllers\Employee\AttendanceController::class, 'checkOut'])->name('check-out');
    });
    
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [App\Http\Controllers\Employee\TaskController::class, 'index'])->name('index');
        Route::get('/{task}', [App\Http\Controllers\Employee\TaskController::class, 'show'])->name('show');
        Route::put('/{task}/status', [App\Http\Controllers\Employee\TaskController::class, 'updateStatus'])->name('status.update');
        Route::post('/{task}/comment', [App\Http\Controllers\Employee\TaskController::class, 'addComment'])->name('comment');
        Route::get('/performance', [App\Http\Controllers\Employee\TaskController::class, 'performance'])->name('performance');
        Route::get('/export', [App\Http\Controllers\Employee\TaskController::class, 'exportTasks'])->name('export');
        Route::post('/{task}/update-progress', [App\Http\Controllers\Employee\TaskController::class, 'updateProgress'])->name('update-progress');
    });
    
    Route::prefix('leave')->name('leave.')->group(function () {
        Route::get('/', [App\Http\Controllers\Employee\LeaveController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Employee\LeaveController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Employee\LeaveController::class, 'store'])->name('store');
        Route::get('/{leaveRequest}', [App\Http\Controllers\Employee\LeaveController::class, 'show'])->name('show');
        Route::get('/balance', [App\Http\Controllers\Employee\LeaveController::class, 'balance'])->name('balance');
        Route::get('/calendar', [App\Http\Controllers\Employee\LeaveController::class, 'calendar'])->name('calendar');
        Route::post('/{leaveRequest}/cancel', [App\Http\Controllers\Employee\LeaveController::class, 'cancel'])->name('cancel');
        Route::get('/{leaveRequest}/edit', [App\Http\Controllers\Employee\LeaveController::class, 'edit'])->name('edit');
        Route::put('/{leaveRequest}', [App\Http\Controllers\Employee\LeaveController::class, 'update'])->name('update');
        Route::get('/history', [App\Http\Controllers\Employee\LeaveController::class, 'history'])->name('history');
        Route::get('/statistics', [App\Http\Controllers\Employee\LeaveController::class, 'statistics'])->name('statistics');
    });
    
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [App\Http\Controllers\Employee\ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [App\Http\Controllers\Employee\ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [App\Http\Controllers\Employee\ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [App\Http\Controllers\Employee\ProfileController::class, 'changePassword'])->name('change-password');
        Route::put('/password', [App\Http\Controllers\Employee\ProfileController::class, 'updatePassword'])->name('password.update');
        Route::post('/upload-photo', [App\Http\Controllers\Employee\ProfileController::class, 'uploadPhoto'])->name('upload-photo');
        Route::get('/preferences', [App\Http\Controllers\Employee\ProfileController::class, 'preferences'])->name('preferences');
        Route::put('/preferences', [App\Http\Controllers\Employee\ProfileController::class, 'updatePreferences'])->name('preferences.update');
        Route::get('/documents', [App\Http\Controllers\Employee\ProfileController::class, 'documents'])->name('documents');
        Route::post('/upload-document', [App\Http\Controllers\Employee\ProfileController::class, 'uploadDocument'])->name('upload-document');
        Route::delete('/document/{document}', [App\Http\Controllers\Employee\ProfileController::class, 'deleteDocument'])->name('delete-document');
        Route::get('/document/{document}/download', [App\Http\Controllers\Employee\ProfileController::class, 'downloadDocument'])->name('document.download');
        Route::get('/activity-log', [App\Http\Controllers\Employee\ProfileController::class, 'activityLog'])->name('activity-log');
    });
    
    Route::get('/apply-manual-attendance', [App\Http\Controllers\Employee\AttendanceController::class, 'applyManualAttendance'])->name('apply-manual-attendance');
    Route::post('/apply-manual-attendance', [App\Http\Controllers\Employee\AttendanceController::class, 'storeApplyManualAttendance'])->name('apply-manual-attendance.store');
    Route::delete('/manual-attendance/{attendanceCorrection}', [App\Http\Controllers\Employee\AttendanceController::class, 'destroyManualAttendance'])->name('manual-attendance.destroy');
    
    // Notification routes
    Route::get('/notifications', [App\Http\Controllers\Employee\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/all', [App\Http\Controllers\Employee\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/view', [App\Http\Controllers\Employee\NotificationController::class, 'show'])->name('notifications.view');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\Employee\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\Employee\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::get('/notifications/unread-count', [App\Http\Controllers\Employee\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
});

// HR Routes
Route::middleware(['auth', 'role:hr'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HR\DashboardController::class, 'index'])->name('dashboard');
    
    // Candidates Routes
    Route::get('/candidates', [App\Http\Controllers\HR\DashboardController::class, 'candidates'])->name('candidates');
    
    // Applications Routes
    Route::get('/applications', [App\Http\Controllers\HR\DashboardController::class, 'applications'])->name('applications');

    // Job Postings Routes
    Route::get('/job-postings', [App\Http\Controllers\HR\DashboardController::class, 'jobPostings'])->name('job-postings');

    // Interviews Routes
    Route::get('/interviews', [App\Http\Controllers\HR\DashboardController::class, 'interviews'])->name('interviews');
    
    // Offers Routes
    Route::get('/offers', [App\Http\Controllers\HR\DashboardController::class, 'offers'])->name('offers');
    
    // Verification Routes
    Route::get('/verification', [App\Http\Controllers\HR\DashboardController::class, 'verification'])->name('verification');
    
    // Employee Management Routes
    Route::get('/employees', [App\Http\Controllers\HR\DashboardController::class, 'employees'])->name('employees');
    Route::get('/employees/create', [App\Http\Controllers\HR\DashboardController::class, 'createEmployee'])->name('employees.create');
    Route::get('/employees/{employee}/edit', [App\Http\Controllers\HR\DashboardController::class, 'editEmployee'])->name('employees.edit');
    
    // Attendance Routes
    Route::get('/attendance', [App\Http\Controllers\HR\DashboardController::class, 'attendance'])->name('attendance');
    Route::get('/attendance/report', [App\Http\Controllers\HR\DashboardController::class, 'attendanceReport'])->name('attendance.report');
    
    // Leave Management Routes
    Route::get('/leaves', [App\Http\Controllers\HR\DashboardController::class, 'leaves'])->name('leaves');
    Route::get('/leaves/requests', [App\Http\Controllers\HR\DashboardController::class, 'leaveRequests'])->name('leaves.requests');
    Route::post('/leaves/{leaveRequest}/approve', [App\Http\Controllers\HR\DashboardController::class, 'approveLeave'])->name('leaves.approve');
    Route::post('/leaves/{leaveRequest}/reject', [App\Http\Controllers\HR\DashboardController::class, 'rejectLeave'])->name('leaves.reject');
    
    // Manual Requests Routes
    Route::get('/manual-requests', [App\Http\Controllers\HR\DashboardController::class, 'manualRequests'])->name('manual-requests');
    
    // Reports Routes
    Route::get('/reports', [App\Http\Controllers\HR\DashboardController::class, 'reports'])->name('reports');
    
    // Notifications Routes
    Route::get('/notifications', [App\Http\Controllers\HR\NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/all', [App\Http\Controllers\HR\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/list', [App\Http\Controllers\HR\NotificationController::class, 'getNotifications'])->name('notifications.list');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\HR\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\HR\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read');
    Route::get('/notifications/unread-count', [App\Http\Controllers\HR\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    
    // Audit Logs Routes
    Route::get('/audit-logs', [App\Http\Controllers\HR\DashboardController::class, 'auditLogs'])->name('audit-logs');
    
    // Profile & Settings Routes
    Route::get('/profile', [App\Http\Controllers\HR\DashboardController::class, 'profile'])->name('profile');
    Route::get('/settings', [App\Http\Controllers\HR\DashboardController::class, 'settings'])->name('settings');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
