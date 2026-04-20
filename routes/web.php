<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;

// Authentication Routes
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/login/complete', [App\Http\Controllers\Auth\LoginController::class, 'completeLogin'])->name('login.complete');
});

<<<<<<< HEAD
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout', function() {
    return redirect()->route('login');
=======
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');





//admin routes
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function(){
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    //user route
  
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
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
>>>>>>> 97d144961253cd9eb65d0868cd14afa7f98fe441
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

<<<<<<< HEAD
Route::get('/verify/{token}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/verify/resend', [VerificationController::class, 'resend'])->name('verification.resend');
=======
    // project routes
    Route::get('/project', function () {
        return view('project_manager.project');
    })->name('project_manager.project');
    Route::get('/project', [ProjectController::class, 'index'])
    ->name('project_manager.project');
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
>>>>>>> 97d144961253cd9eb65d0868cd14afa7f98fe441

// OTP Routes
Route::post('/otp/send', [App\Http\Controllers\Auth\OtpController::class, 'send'])->name('otp.send');
Route::post('/otp/verify', [App\Http\Controllers\Auth\OtpController::class, 'verify'])->name('otp.verify');
Route::get('/otp/verify', function () {
    return view('auth.otp-verify');
})->name('otp.verify.page');
Route::post('/login/complete', [App\Http\Controllers\Auth\LoginController::class, 'completeLogin'])->name('login.complete');

// Clear Cache Route (temporary fix)
Route::get('/clear-cache', function () {
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    \Illuminate\Support\Facades\Artisan::call('route:clear');
    return redirect('/register')->with('message', 'Cache cleared successfully!');
});

// Employee Routes
Route::middleware(['auth', \App\Http\Middleware\EmployeeMiddleware::class])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Employee\DashboardController::class, 'index'])->name('dashboard');
    
    // Job Application Routes with profile completion check
    Route::get('/available-jobs', [App\Http\Controllers\Employee\JobApplicationController::class, 'availableJobs'])->name('available-jobs');
    Route::get('/apply-jobs/{job}', [App\Http\Controllers\Employee\JobApplicationController::class, 'showApplyForm'])->name('apply-jobs');
    Route::post('/apply-jobs/{job}', [App\Http\Controllers\Employee\JobApplicationController::class, 'submitApplication'])->name('apply-jobs.submit');
    Route::get('/view-tracking', [App\Http\Controllers\Employee\JobApplicationController::class, 'viewTracking'])->name('view-tracking');
    Route::post('/accept-offer/{application}', [App\Http\Controllers\Employee\JobApplicationController::class, 'acceptOffer'])->name('accept-offer');
    Route::post('/reject-offer/{application}', [App\Http\Controllers\Employee\JobApplicationController::class, 'rejectOffer'])->name('reject-offer');
    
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
        Route::put('/{ta sk}/status', [App\Http\Controllers\Employee\TaskController::class, 'updateStatus'])->name('status.update');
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
Route::middleware(['auth', \App\Http\Middleware\HRMiddleware::class])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HR\DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\HR\DashboardController::class, 'viewDetails'])->name('profile');
    Route::get('/view-details', [App\Http\Controllers\HR\DashboardController::class, 'viewDetails'])->name('view-details');
    Route::put('/profile/update', [App\Http\Controllers\HR\DashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Applications Routes (Candidate Management)
    Route::get('/applications', [App\Http\Controllers\HR\ApplicationsController::class, 'index'])->name('applications');
    Route::get('/applications/{id}/show', [App\Http\Controllers\HR\ApplicationsController::class, 'show'])->name('applications.show');
    Route::post('/applications/{id}/shortlist', [App\Http\Controllers\HR\ApplicationsController::class, 'shortlist'])->name('applications.shortlist');
    Route::post('/applications/{id}/reject', [App\Http\Controllers\HR\ApplicationsController::class, 'reject'])->name('applications.reject');
    Route::post('/applications/{id}/schedule-interview', [App\Http\Controllers\HR\ApplicationsController::class, 'scheduleInterview'])->name('applications.schedule-interview');
    Route::post('/applications/{id}/update-status', [App\Http\Controllers\HR\ApplicationsController::class, 'updateStatus'])->name('applications.update-status');
    Route::get('/applications/{id}/view-resume', [App\Http\Controllers\HR\ApplicationsController::class, 'viewResume'])->name('applications.view-resume');
    Route::get('/applications/{id}/download-resume', [App\Http\Controllers\HR\ApplicationsController::class, 'downloadResume'])->name('applications.download-resume');
    Route::get('/applications/{id}/view-documents', [App\Http\Controllers\HR\ApplicationsController::class, 'viewDocuments'])->name('applications.view-documents');
    Route::get('/applications/{id}/download-documents', [App\Http\Controllers\HR\ApplicationsController::class, 'downloadDocuments'])->name('applications.download-documents');

    // Job Postings Routes
    Route::get('/job-postings', [App\Http\Controllers\HR\JobPostingController::class, 'index'])->name('job-postings');
    Route::post('/job-postings', [App\Http\Controllers\HR\JobPostingController::class, 'store'])->name('job-postings.store');
    Route::get('/job-postings/{id}/edit', [App\Http\Controllers\HR\JobPostingController::class, 'edit'])->name('job-postings.edit');
    Route::put('/job-postings/{id}', [App\Http\Controllers\HR\JobPostingController::class, 'update'])->name('job-postings.update');
    Route::delete('/job-postings/{id}', [App\Http\Controllers\HR\JobPostingController::class, 'destroy'])->name('job-postings.destroy');
    Route::post('/job-postings/{id}/toggle-status', [App\Http\Controllers\HR\JobPostingController::class, 'toggleStatus'])->name('job-postings.toggle-status');
    Route::post('/job-postings/{id}/duplicate', [App\Http\Controllers\HR\JobPostingController::class, 'duplicate'])->name('job-postings.duplicate');
    Route::get('/job-postings/{id}/applications', [App\Http\Controllers\HR\JobPostingController::class, 'getApplications'])->name('job-postings.applications');

    // Interviews Routes
    Route::get('/interviews', [App\Http\Controllers\HR\InterviewController::class, 'index'])->name('interviews');
    Route::post('/interviews/schedule', [App\Http\Controllers\HR\InterviewController::class, 'schedule'])->name('interviews.schedule');
    Route::post('/interviews/{id}/complete', [App\Http\Controllers\HR\InterviewController::class, 'complete'])->name('interviews.complete');
    Route::post('/interviews/{id}/reschedule', [App\Http\Controllers\HR\InterviewController::class, 'reschedule'])->name('interviews.reschedule');
    Route::post('/interviews/{id}/cancel', [App\Http\Controllers\HR\InterviewController::class, 'cancel'])->name('interviews.cancel');
    
    // Offers Routes
    Route::get('/offers', [App\Http\Controllers\HR\OfferController::class, 'index'])->name('offers');
    Route::post('/offers', [App\Http\Controllers\HR\OfferController::class, 'store'])->name('offers.store');
    Route::post('/offers/{id}/send', [App\Http\Controllers\HR\OfferController::class, 'send'])->name('offers.send');
    Route::get('/offers/{id}', [App\Http\Controllers\HR\OfferController::class, 'show'])->name('offers.show');
    Route::get('/offers/{id}/download', [App\Http\Controllers\HR\OfferController::class, 'download'])->name('offers.download');
    Route::delete('/offers/{id}', [App\Http\Controllers\HR\OfferController::class, 'destroy'])->name('offers.destroy');
    Route::get('/offers/filter/{status}', [App\Http\Controllers\HR\OfferController::class, 'filter'])->name('offers.filter');
    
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
    
    // Attendance Correction Routes for HR
    Route::post('/attendance-corrections/{attendanceCorrection}/approve', [App\Http\Controllers\HR\DashboardController::class, 'approveAttendanceCorrection'])->name('attendance-corrections.approve');
    Route::post('/attendance-corrections/{attendanceCorrection}/reject', [App\Http\Controllers\HR\DashboardController::class, 'rejectAttendanceCorrection'])->name('attendance-corrections.reject');
    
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

// Default route
Route::get('/', function () {
    return redirect()->route('login');
});
