<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\VerificationController;
use App\Http\Controllers\Employee\JobApplicationController;

// Authentication Routes
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/admin/login', function() {
    return view('Admin.login');
})->name('admin.login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/logout', function() {
    return redirect()->route('login');
});

// API route to check authentication status (for back button prevention)
Route::get('/api/check-auth', function() {
    if (Auth::check()) {
        return response()->json(['authenticated' => true], 200);
    }
    return response()->json(['authenticated' => false], 401);
})->middleware('web');

// Public Job Application Routes (for Zensol integration)
Route::get('/jobs/{id}/apply', [JobApplicationController::class, 'showForm'])->name('jobs.apply');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

Route::get('/verify/{token}', [VerificationController::class, 'verify'])->name('verification.verify');
Route::post('/verify/resend', [VerificationController::class, 'resend'])->name('verification.resend');

// OTP Routes
Route::post('/otp/send', [App\Http\Controllers\Auth\OtpController::class, 'send'])->name('otp.send');
Route::post('/otp/resend', [App\Http\Controllers\Auth\OtpController::class, 'resend'])->name('otp.resend');
Route::post('/otp/verify', [App\Http\Controllers\Auth\OtpController::class, 'verify'])->name('otp.verify');
Route::get('/otp/verify', function () {
    return view('auth.otp-verify');
})->name('otp.verify.page');

// Employee Routes
Route::middleware(['auth', 'role:employee,candidate', 'profile.complete'])->prefix('employee')->name('employee.')->group(function () {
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
    Route::post('/apply-leave', [App\Http\Controllers\Employee\LeaveController::class, 'store'])->name('apply-leave.store');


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
    
    // Notifications Routes
    Route::get('/notifications', [App\Http\Controllers\Employee\NotificationController::class, 'show'])->name('notifications');
    Route::get('/notifications/all', [App\Http\Controllers\Employee\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/list', [App\Http\Controllers\Employee\NotificationController::class, 'getNotifications'])->name('notifications.list');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\Employee\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\Employee\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    Route::get('/notifications/unread-count', [App\Http\Controllers\Employee\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/unread', [App\Http\Controllers\Employee\NotificationController::class, 'unreadCount'])->name('notifications.unread');
    
    // Chat Routes
    Route::get('/chat/{projectId}/messages', [App\Http\Controllers\ProjectChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/{projectId}/send', [App\Http\Controllers\ProjectChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/{projectId}/upload', [App\Http\Controllers\ProjectChatController::class, 'uploadAttachment'])->name('chat.upload');
    Route::post('/chat/{projectId}/typing', [App\Http\Controllers\ProjectChatController::class, 'sendTyping'])->name('chat.typing');
    // UI Routes for Tasks and Reports
    // UI Routes for Tasks and Reports
    Route::get('/tasks/create', [App\Http\Controllers\Employee\DailyTaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks/store', [App\Http\Controllers\Employee\DailyTaskController::class, 'store'])->name('tasks.store');
    
    Route::get('/reports/monthly', [App\Http\Controllers\Employee\MonthlyProgressReportController::class, 'index'])->name('reports.monthly.index');
    Route::get('/reports/monthly/{id}', [App\Http\Controllers\Employee\MonthlyProgressReportController::class, 'show'])->name('reports.monthly.show');
    Route::post('/reports/monthly/submit', [App\Http\Controllers\Employee\MonthlyProgressReportController::class, 'submit'])->name('reports.monthly.submit');
    Route::post('/reports/monthly/{id}/complain', [App\Http\Controllers\Employee\MonthlyProgressReportController::class, 'complain'])->name('reports.monthly.complain');
    
    // Complaints Routes - Employee
    Route::get('/complaints', [App\Http\Controllers\Employee\ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [App\Http\Controllers\Employee\ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [App\Http\Controllers\Employee\ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{id}', [App\Http\Controllers\Employee\ComplaintController::class, 'show'])->name('complaints.show');
});

// Manager Routes
Route::middleware(['auth', 'role:manager', 'profile.complete'])->prefix('project_manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\ProjectManager\DashboardController::class, 'index'])->name('dashboard');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\ProjectManager\DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [App\Http\Controllers\ProjectManager\DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/upload-photo', [App\Http\Controllers\ProjectManager\DashboardController::class, 'uploadPhoto'])->name('profile.upload-photo');
    
    // Attendance Routes
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/history', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'index'])->name('history');
        Route::get('/data', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'data'])->name('data');
        Route::get('/calendar', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'calendar'])->name('calendar');
        Route::post('/mark', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'markAttendance'])->name('mark');
        Route::post('/check-out', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'checkOut'])->name('check-out');
    });
    
    // Projects Routes
    Route::get('/projects', [App\Http\Controllers\Employee\ProjectController::class, 'index'])->name('projects');
    
    // Leave Routes
    Route::prefix('leave')->name('leave.')->group(function () {
        Route::get('/', [App\Http\Controllers\ProjectManager\LeaveController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\ProjectManager\LeaveController::class, 'store'])->name('store');
    });

    // Holidays Route
    Route::get('/holidays', [App\Http\Controllers\ProjectManager\HolidayController::class, 'index'])->name('holidays');
    
    // Notifications Routes
    Route::get('/notifications', [App\Http\Controllers\ProjectManager\NotificationController::class, 'show'])->name('notifications');
    Route::get('/notifications/all', [App\Http\Controllers\ProjectManager\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/list', [App\Http\Controllers\ProjectManager\NotificationController::class, 'index'])->name('notifications.list');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\ProjectManager\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\ProjectManager\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

    // Daily Tasks Routes
    Route::get('/tasks', [App\Http\Controllers\ProjectManager\DailyTaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks/{id}/approve', [App\Http\Controllers\ProjectManager\DailyTaskController::class, 'approve'])->name('tasks.approve');
    Route::post('/tasks/{id}/like', [App\Http\Controllers\ProjectManager\DailyTaskController::class, 'like'])->name('tasks.like');
    Route::post('/tasks/{id}/comment', [App\Http\Controllers\ProjectManager\DailyTaskController::class, 'comment'])->name('tasks.comment');

    // Monthly Progress Report Routes
    Route::get('/reports/progress', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'index'])->name('reports.progress');
    Route::get('/reports/progress/create', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'create'])->name('reports.progress.create');
    Route::get('/reports/progress/search', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'search'])->name('reports.progress.search');
    Route::post('/reports/progress', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'store'])->name('reports.progress.store');
    Route::get('/reports/progress/{id}', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'show'])->name('reports.progress.show');
    Route::get('/reports/progress/{id}/evaluate', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'evaluateForm'])->name('reports.progress.evaluate');
    Route::post('/reports/progress/{id}/evaluate', [App\Http\Controllers\ProjectManager\MonthlyProgressReportController::class, 'evaluateStore'])->name('reports.progress.evaluate.store');
    
    // Complaints Routes - Manager
    Route::get('/complaints', [App\Http\Controllers\ProjectManager\ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/create', [App\Http\Controllers\ProjectManager\ComplaintController::class, 'create'])->name('complaints.create');
    Route::post('/complaints', [App\Http\Controllers\ProjectManager\ComplaintController::class, 'store'])->name('complaints.store');
    Route::get('/complaints/{id}', [App\Http\Controllers\ProjectManager\ComplaintController::class, 'show'])->name('complaints.show');
});

// HR Routes
Route::middleware(['auth', 'role:hr', 'profile.complete'])->prefix('hr')->name('hr.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\HR\DashboardController::class, 'index'])->name('dashboard');

    // Employee Management Routes
    Route::get('/employees', [App\Http\Controllers\HR\EmployeeController::class, 'index'])->name('employees');
    Route::get('/employees/data', [App\Http\Controllers\HR\EmployeeController::class, 'getEmployeeData'])->name('employees.data');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\HR\DashboardController::class, 'viewDetails'])->name('profile');
    Route::get('/view-details', [App\Http\Controllers\HR\DashboardController::class, 'viewDetails'])->name('view-details');
    Route::put('/profile/update', [App\Http\Controllers\HR\DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/upload-photo', [App\Http\Controllers\HR\DashboardController::class, 'uploadPhoto'])->name('profile.upload-photo');
    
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
    
    // Attendance Summary Routes
    Route::get('/attendance-summary', [App\Http\Controllers\HR\DashboardController::class, 'attendanceSummary'])->name('attendance.summary');
    // Reports Routes
    Route::get('/reports', [App\Http\Controllers\HR\DashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/monthly', [App\Http\Controllers\HR\MonthlyProgressReportController::class, 'index'])->name('reports.monthly.index');
    Route::get('/reports/monthly/{id}', [App\Http\Controllers\HR\MonthlyProgressReportController::class, 'show'])->name('reports.monthly.show');
    Route::post('/reports/monthly/{id}/respond', [App\Http\Controllers\HR\MonthlyProgressReportController::class, 'respondToComplaint'])->name('reports.monthly.respond');
    
    // Notifications Routes
    Route::get('/notifications', [App\Http\Controllers\HR\NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/all', [App\Http\Controllers\HR\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/list', [App\Http\Controllers\HR\NotificationController::class, 'getNotifications'])->name('notifications.list');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\HR\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\HR\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    Route::get('/notifications/unread-count', [App\Http\Controllers\HR\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    
    // Audit Logs Routes
    Route::get('/audit-logs', [App\Http\Controllers\HR\DashboardController::class, 'auditLogs'])->name('audit-logs');
    
    // Utility Routes
    Route::get('/utility/storage-link', function() {
        try {
            \Illuminate\Support\Facades\Artisan::call('storage:link');
            return "Storage link created successfully!";
        } catch (\Exception $e) {
            return "Failed to create storage link: " . $e->getMessage();
        }
    })->name('utility.storage-link');

    // Profile & Settings Routes
    Route::get('/profile', [App\Http\Controllers\HR\DashboardController::class, 'profile'])->name('profile');
    Route::get('/settings', [App\Http\Controllers\HR\DashboardController::class, 'settings'])->name('settings');

    // Holiday Management Routes
    Route::get('/schedule-holidays', [App\Http\Controllers\HR\HolidayController::class, 'index'])->name('holidays');
    Route::post('/holidays', [App\Http\Controllers\HR\HolidayController::class, 'store'])->name('holidays.store');
    Route::delete('/holidays/{id}', [App\Http\Controllers\HR\HolidayController::class, 'destroy'])->name('holidays.destroy');
    
    // Complaints Routes - HR
    Route::get('/complaints', [App\Http\Controllers\HR\ComplaintController::class, 'index'])->name('complaints.index');
    Route::get('/complaints/{id}', [App\Http\Controllers\HR\ComplaintController::class, 'show'])->name('complaints.show');
    Route::get('/complaints/{id}/download', [App\Http\Controllers\HR\ComplaintController::class, 'downloadEvidence'])->name('complaints.download');
    Route::post('/complaints/{id}/assign', [App\Http\Controllers\HR\ComplaintController::class, 'assign'])->name('complaints.assign');
    Route::post('/complaints/{id}/respond', [App\Http\Controllers\HR\ComplaintController::class, 'respond'])->name('complaints.respond');

    // Salary Management Routes
    Route::prefix('salaries')->name('salaries.')->group(function () {
        Route::get('/', [App\Http\Controllers\HR\SalaryController::class, 'index'])->name('index');
        Route::get('/data', [App\Http\Controllers\HR\SalaryController::class, 'getSalaryData'])->name('data');
        Route::post('/generate', [App\Http\Controllers\HR\SalaryController::class, 'generate'])->name('generate');
        Route::post('/update-base', [App\Http\Controllers\HR\SalaryController::class, 'updateBaseSalary'])->name('update-base');
        Route::get('/{id}/details', [App\Http\Controllers\HR\SalaryController::class, 'showDetails'])->name('details');
        Route::put('/{id}', [App\Http\Controllers\HR\SalaryController::class, 'update'])->name('update');
        Route::post('/bulk-status', [App\Http\Controllers\HR\SalaryController::class, 'bulkUpdateStatus'])->name('bulk-status');
        Route::get('/reports', [App\Http\Controllers\HR\SalaryController::class, 'reports'])->name('reports');
    });
});

// Admin Routes
Route::middleware(['auth', \App\Http\Middleware\RoleMiddleware::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users');
    Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/settings', [App\Http\Controllers\Admin\AdminController::class, 'settings'])->name('settings');
    
    // Additional admin routes based on sidebar
    Route::get('/user', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('user');
    Route::get('/condidates', [App\Http\Controllers\Admin\AdminController::class, 'candidates'])->name('condidates');
    Route::get('/candidates/{id}/profile', [App\Http\Controllers\Admin\AdminController::class, 'showCandidateProfile'])->name('candidates.show');
    Route::get('/candidates/{id}/resume', [App\Http\Controllers\Admin\AdminController::class, 'viewResume'])->name('candidates.resume');
    Route::get('/candidates/{id}/document', [App\Http\Controllers\Admin\AdminController::class, 'viewDocument'])->name('candidates.document');
    Route::post('/candidates/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveCandidate'])->name('candidates.approve');
    Route::post('/candidates/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectCandidate'])->name('candidates.reject');
    Route::get('/approval', [App\Http\Controllers\Admin\AdminController::class, 'approval'])->name('approval');
    Route::post('/approval/leave/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveLeave'])->name('approval.leave.approve');
    Route::post('/approval/leave/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectLeave'])->name('approval.leave.reject');
    Route::post('/approval/attendance/{id}/approve', [App\Http\Controllers\Admin\AdminController::class, 'approveAttendance'])->name('approval.attendance.approve');
    Route::post('/approval/attendance/{id}/reject', [App\Http\Controllers\Admin\AdminController::class, 'rejectAttendance'])->name('approval.attendance.reject');

    Route::get('/attendance', [App\Http\Controllers\Admin\AdminController::class, 'attendance'])->name('attendance');

    Route::get('/reports', [App\Http\Controllers\Admin\AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [App\Http\Controllers\Admin\AdminController::class, 'exportReport'])->name('reports.export');

    Route::get('/setting', [App\Http\Controllers\Admin\AdminController::class, 'setting'])->name('setting');
    Route::post('/setting', [App\Http\Controllers\Admin\AdminController::class, 'updateSettings'])->name('setting.update');

    // Notifications Routes
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/all', [App\Http\Controllers\Admin\NotificationController::class, 'getAll'])->name('notifications.all');
    Route::get('/notifications/list', [App\Http\Controllers\Admin\NotificationController::class, 'getNotifications'])->name('notifications.list');
    Route::post('/notifications/{notification}/mark-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('notifications.mark-as-read');
    Route::post('/notifications/mark-all-as-read', [App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-as-read')->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
    Route::get('/notifications/unread-count', [App\Http\Controllers\Admin\NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
});


// Test notification endpoint for debugging
Route::middleware(['auth'])->post('/test-notification', function () {
    $user = Auth::user();
    
    // Create a test notification
    $notification = \App\Models\Notification::create([
        'user_id' => $user->id,
        'title' => 'Test Notification',
        'message' => 'This is a test notification at ' . now()->format('H:i:s'),
        'type' => 'info',
        'data' => ['test' => true]
    ]);
    
    // Broadcast it
    broadcast(new \App\Events\NotificationSent($user->id, $notification));
    
    return response()->json([
        'success' => true,
        'notification_id' => $notification->id,
        'message' => 'Test notification created and broadcast'
    ]);
})->name('test.notification');

// Debug endpoint to check project team members
Route::middleware(['auth'])->get('/debug-project/{projectId}', function ($projectId) {
    $project = \App\Models\Project::find($projectId);
    $teamMembers = \App\Models\ProjectTeamMember::where('project_id', $projectId)->get();
    $currentUser = Auth::user();
    
    return response()->json([
        'project_id' => $projectId,
        'project_name' => $project ? $project->name : null,
        'current_user_id' => $currentUser->id,
        'current_user_name' => $currentUser->name,
        'team_members_count' => $teamMembers->count(),
        'team_members' => $teamMembers->map(function($tm) {
            return [
                'id' => $tm->id,
                'user_id' => $tm->user_id,
                'role' => $tm->role,
                'user_name' => $tm->user ? $tm->user->name : null
            ];
        }),
        'is_current_user_in_team' => $teamMembers->contains('user_id', $currentUser->id)
    ]);
})->name('debug.project');

// Additional Project Manager Routes
Route::middleware(['auth', 'role:manager'])->prefix('project_manager')->name('manager.')->group(function () {
    Route::get('/project', [App\Http\Controllers\ProjectManager\ProjectController::class, 'index'])->name('project');
    Route::post('/project', [App\Http\Controllers\ProjectManager\ProjectController::class, 'store'])->name('project.store');
    Route::get('/project/{id}', [App\Http\Controllers\ProjectManager\ProjectController::class, 'show'])->name('project.show');
    Route::get('/project/{id}/edit', [App\Http\Controllers\ProjectManager\ProjectController::class, 'edit'])->name('project.edit');
    Route::put('/project/{id}', [App\Http\Controllers\ProjectManager\ProjectController::class, 'update'])->name('project.update');
    Route::delete('/project/{id}', [App\Http\Controllers\ProjectManager\ProjectController::class, 'destroy'])->name('project.destroy');
    
    
    Route::get('/team', [App\Http\Controllers\ProjectManager\TeamController::class, 'index'])->name('team');
    Route::get('/team/members', [App\Http\Controllers\ProjectManager\TeamController::class, 'getTeamMembersData'])->name('team.members.data');
    Route::get('/team/statistics', [App\Http\Controllers\ProjectManager\TeamController::class, 'getTeamStatisticsData'])->name('team.statistics');
    Route::get('/team/{id}', [App\Http\Controllers\ProjectManager\TeamController::class, 'show'])->name('team.show');
    Route::get('/team/{id}/details', [App\Http\Controllers\ProjectManager\TeamController::class, 'getMemberDetails'])->name('team.member.details');
    Route::put('/team/{id}', [App\Http\Controllers\ProjectManager\TeamController::class, 'update'])->name('team.update');
    
    // Project Team Member Routes
    Route::get('/project-team-members/{projectId}', [App\Http\Controllers\ProjectManager\ProjectTeamMemberController::class, 'index'])->name('project.team_members.index');
    Route::post('/project-team-members', [App\Http\Controllers\ProjectManager\ProjectTeamMemberController::class, 'store'])->name('project.team_members.store');
    Route::put('/project-team-members/{id}', [App\Http\Controllers\ProjectManager\ProjectTeamMemberController::class, 'update'])->name('project.team_members.update');
    Route::delete('/project-team-members/{id}', [App\Http\Controllers\ProjectManager\ProjectTeamMemberController::class, 'destroy'])->name('project.team_members.destroy');
    Route::get('/project-team-members/employees', [App\Http\Controllers\ProjectManager\ProjectTeamMemberController::class, 'getEmployees'])->name('project.team_members.employees');
    
    // Chat Routes
    Route::get('/chat/{projectId}/messages', [App\Http\Controllers\ProjectChatController::class, 'getMessages'])->name('chat.messages');
    Route::post('/chat/{projectId}/send', [App\Http\Controllers\ProjectChatController::class, 'sendMessage'])->name('chat.send');
    Route::post('/chat/{projectId}/upload', [App\Http\Controllers\ProjectChatController::class, 'uploadAttachment'])->name('chat.upload');
    Route::post('/chat/{projectId}/typing', [App\Http\Controllers\ProjectChatController::class, 'sendTyping'])->name('chat.typing');
    
    Route::get('/manual-attendance', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'manualAttendance'])->name('manual-attendance');
    Route::post('/manual-attendance', [App\Http\Controllers\ProjectManager\AttendanceController::class, 'storeCorrection'])->name('manual-attendance.store');
    
    Route::get('/report', [App\Http\Controllers\ProjectManager\ReportController::class, 'index'])->name('report');
    Route::get('/report/export', [App\Http\Controllers\ProjectManager\ReportController::class, 'export'])->name('report.export');


});

// Broadcast authentication route
Route::middleware(['auth'])->post('/broadcasting/auth', [App\Http\Controllers\BroadcastAuthController::class, 'authenticate'])->name('broadcasting.auth');

// Attachment download route (accessible by both managers and employees)
Route::middleware(['auth'])->get('/project/attachment/{attachmentId}/download', [App\Http\Controllers\ProjectChatController::class, 'downloadAttachment'])->name('project.attachment.download');

// Default route
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'hr':
                return redirect()->route('hr.dashboard');
            case 'manager':
                return redirect()->route('manager.dashboard');
            case 'employee':
            case 'candidate':
            default:
                return redirect()->route('employee.dashboard');
        }
    }
    return redirect()->route('login');
});
