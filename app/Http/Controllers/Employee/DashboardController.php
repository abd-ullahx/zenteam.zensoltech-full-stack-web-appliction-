<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CandidateProfile;
use App\Models\EmployeeProfile;
use App\Models\JobApplication;
use App\Models\Task;
use App\Models\LeaveRequest;
use App\Services\LeaveBalanceService;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected $leaveBalanceService;

    public function __construct(LeaveBalanceService $leaveBalanceService)
    {
        $this->leaveBalanceService = $leaveBalanceService;
    }

    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;
        
        // Get today's attendance - single query with index
        $todayAttendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        // Get assigned tasks with eager loaded relationships
        $assignedTasks = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with(['project', 'assignments'])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        // Calculate task stats in single query
        $taskStats = $this->getTaskStatsOptimized($userId);

        // Get leave balance with caching
        $leaveBalances = Cache::remember('leave_balances_' . $userId, 600, function() use ($userId) {
            return $this->leaveBalanceService->getAllLeaveBalances($userId);
        });

        // Get recent leave requests
        $recentLeaveRequests = LeaveRequest::where('user_id', $userId)
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Get recent attendance (last 7 days)
        $recentAttendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get();

        // Get upcoming deadlines
        $upcomingDeadlines = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->where('status', '!=', 'completed')
            ->whereBetween('deadline', [today(), now()->addDays(7)])
            ->orderBy('deadline', 'asc')
            ->take(5)
            ->get();

        return view('employee.dashboard', compact(
            'todayAttendance',
            'assignedTasks',
            'taskStats',
            'leaveBalances',
            'recentLeaveRequests',
            'recentAttendance',
            'upcomingDeadlines'
        ));
    }

    /**
     * Optimized task stats calculation
     */
    private function getTaskStatsOptimized($userId)
    {
        return Cache::remember('task_stats_' . $userId, 300, function() use ($userId) {
            $baseQuery = Task::whereHas('assignments', function($query) use ($userId) {
                $query->where('user_id', $userId);
            });

            return [
                'total_assigned' => (clone $baseQuery)->count(),
                'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
                'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
                'overdue' => (clone $baseQuery)
                    ->where('deadline', '<', today())
                    ->where('status', '!=', 'completed')
                    ->count(),
            ];
        });
    }

    public function availableJobs()
    {
        return view('employee.available-jobs');
    }

    public function applyJobs()
    {
        return view('employee.apply-jobs');
    }

    public function viewDetails()
    {
        $user = Auth::user();
        $profile = CandidateProfile::firstOrCreate(
            ['user_id' => $user->id],
            ['application_status' => 'pending']
        );
        
        return view('employee.view-details', compact('user', 'profile'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $profile = CandidateProfile::where('user_id', $user->id)->first();

        // Validate input
        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'cnic' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'nationality' => 'required|string|max:50',
            'current_address' => 'nullable|string',
            'permanent_address' => 'required|string',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        // Update user phone (editable from registration)
        $user->update([
            'phone' => $validated['phone'],
        ]);

        // Update candidate profile
        $profile->update([
            'cnic' => $validated['cnic'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'nationality' => $validated['nationality'],
            'current_address' => $validated['current_address'] ?? null,
            'permanent_address' => $validated['permanent_address'],
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
        ]);

        return redirect()->route('employee.view-details')
            ->with('success', 'Profile updated successfully!');
    }

    public function viewTracking()
    {
        return view('employee.view-tracking');
    }

    public function offerLetter()
    {
        $user = Auth::user();
        
        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition'])
            ->orderBy('applied_at', 'desc')
            ->first();
        
        if (!$application) {
            return redirect()->route('employee.view-tracking')
                ->with('info', 'No offer letter available at the moment. Please wait for HR to send an offer.');
        }
        
        return view('employee.offer-letter', compact('application'));
    }

    /**
     * Download offer letter as PDF
     */
    public function downloadOfferLetter()
    {
        $user = Auth::user();
        
        // Check if user has an offer sent by HR
        $application = JobApplication::where('candidate_id', $user->id)
            ->whereIn('status', ['offer_sent', 'offer_accepted', 'hired'])
            ->with(['jobPosition'])
            ->orderBy('applied_at', 'desc')
            ->first();
        
        if (!$application) {
            return response()->json(['error' => 'No offer letter available'], 404);
        }
        
        // Configure dompdf
        $options = new Options();
        $options->set('defaultFont', 'Helvetica');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $dompdf = new Dompdf($options);
        
        // Generate HTML content
        $html = view('employee.offer-letter-pdf', compact('application', 'user'))->render();
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        // Get PDF content
        $pdfContent = $dompdf->output();
        
        // Generate filename
        $filename = 'Offer_Letter_' . str_replace(' ', '_', $user->name) . '_' . date('Y-m-d') . '.pdf';
        
        return response($pdfContent)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Length', strlen($pdfContent));
    }

    public function attendanceSummary(Request $request)
    {
        $user = Auth::user();
        
        // Get month filter (default to current month)
        $month = $request->input('month', now()->format('Y-m'));
        $monthDate = \Carbon\Carbon::parse($month);
        
        // Fetch attendance records for the selected month
        $attendances = Attendance::where('user_id', $user->id)
            ->whereMonth('created_at', $monthDate->month)
            ->whereYear('created_at', $monthDate->year)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate summary statistics
        $totalWorkedHours = 0;
        $totalPayrollHours = 0;
        $presentDays = 0;
        $absentDays = 0;
        
        foreach ($attendances as $attendance) {
            if ($attendance->check_in_time && $attendance->check_out_time) {
                $hours = $attendance->check_in_time->diffInHours($attendance->check_out_time);
                $totalWorkedHours += $hours;
                $totalPayrollHours += min($hours, 8); // Cap at 8 hours for payroll
                $presentDays++;
            } else {
                $absentDays++;
            }
        }
        
        // Get last 7 days of attendance for display
        $recentAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->get()
            ->keyBy(function($item) {
                return $item->created_at->format('Y-m-d');
            });
        
        return view('employee.attendance-summary', compact(
            'attendances',
            'recentAttendances',
            'totalWorkedHours',
            'totalPayrollHours',
            'presentDays',
            'absentDays',
            'month'
        ));
    }

    public function myLeaves()
    {
        return view('employee.my-leaves');
    }

    public function applyLeave()
    {
        return view('employee.apply-leave');
    }

    public function projects()
    {
        return view('employee.projects');
    }

    public function myTasks()
    {
        return view('employee.my-tasks');
    }

    public function dailyUpdates()
    {
        return view('employee.daily-updates');
    }

    public function manualAttendance()
    {
        return view('employee.manual-attendance');
    }

    public function applyManualAttendance()
    {
        return view('employee.apply-manual-attendance');
    }

    public function progressReport()
    {
        return view('employee.progress-report');
    }
}
