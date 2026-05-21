<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Services\LeaveBalanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LeaveController extends Controller
{
    protected $leaveBalanceService;

    public function __construct(LeaveBalanceService $leaveBalanceService)
    {
        $this->leaveBalanceService = $leaveBalanceService;
    }

    public function index()
    {
        $user = Auth::user();
        
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('employee.my-leaves', compact('leaveRequests'));
    }

    public function create()
    {
        $leaveTypes = LeaveType::where('is_active', true)->get();
        
        return view('employee.apply-leave', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
        ]);

        try {
            $user = Auth::user();
            
            // Check if user has already submitted a leave request today
            $alreadyAppliedToday = LeaveRequest::where('user_id', $user->id)
                ->whereDate('created_at', \Carbon\Carbon::today())
                ->exists();

            if ($alreadyAppliedToday) {
                return back()->with('error', 'You cannot apply for more than one leave request in a single day.');
            }
            
            // Check leave balance
            $leaveType = LeaveType::findOrFail($request->leave_type_id);
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            $requestedDays = $startDate->diffInDays($endDate) + 1;
            $availableBalance = $this->leaveBalanceService->getLeaveBalance($user->id, $leaveType->id);

            if ($availableBalance < $requestedDays) {
                return back()->with('error', "Insufficient leave balance. Available: {$availableBalance} days, Requested: {$requestedDays} days");
            }

            // Check for existing leave request with exact same dates (to prevent duplicates)
            $existingRequest = LeaveRequest::where('user_id', $user->id)
                ->where('start_date', $request->start_date)
                ->where('end_date', $request->end_date)
                ->where('leave_type_id', $request->leave_type_id)
                ->whereIn('status', ['pending', 'approved'])
                ->first();

            if ($existingRequest) {
                return back()->with('error', 'You already have a ' . $existingRequest->status . ' leave request for the same period.');
            }

            // Check for overlapping leave requests
            $overlappingLeave = LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->where(function($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                          ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
                })
                ->first();

            if ($overlappingLeave) {
                return back()->with('error', 'You already have approved leave during this period.');
            }

            // Check monthly leave limit (max 2 leaves per month)
            $currentMonthLeaves = LeaveRequest::where('user_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            if ($currentMonthLeaves >= 2) {
                return back()->with('error', 'You have reached the maximum limit of 2 leave requests for this month.');
            }

            $leaveRequest = LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'status' => 'pending',
                'days_requested' => $requestedDays,
            ]);

            // Note: User already sees flash message, no self-notification needed
            // Only notify HR/Admins about new leave request
            $admins = \App\Models\User::whereIn('role', ['admin', 'hr'])->get();
            foreach ($admins as $admin) {
                Notification::notifyNewLeaveRequest($admin->id, $leaveRequest, $user);
            }

            return redirect()->route('employee.leave.index')
                ->with('success', 'Leave request for ' . $requestedDays . ' day(s) submitted successfully. HR will review it shortly.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to submit leave request: ' . $e->getMessage());
        }
    }

    public function show(LeaveRequest $leaveRequest)
    {
        // Ensure user can only view their own leave requests
        if ($leaveRequest->user_id !== auth()->id()) {
            abort(403);
        }

        $leaveRequest->load('leaveType');

        return view('employee.leave.show', compact('leaveRequest'));
    }

    public function balance()
    {
        $user = Auth::user();
        
        $leaveBalances = $this->leaveBalanceService->getAllLeaveBalances($user->id);
        
        $leaveTypes = LeaveType::with(['leaveRequests' => function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->where('status', 'approved')
                      ->whereYear('start_date', now()->year);
            }])
            ->where('is_active', true)
            ->get();

        $balanceDetails = $leaveTypes->map(function($leaveType) use ($leaveBalances) {
            $usedDays = $leaveType->leaveRequests->sum('days_requested');
            $balance = $leaveBalances->where('leave_type_id', $leaveType->id)->first();
            
            return [
                'leave_type' => $leaveType,
                'total_days' => $balance ? $balance->total_days : 0,
                'used_days' => $usedDays,
                'remaining_days' => $balance ? ($balance->total_days - $usedDays) : 0,
            ];
        });

        return view('employee.leave.balance', compact('balanceDetails'));
    }

    public function calendar()
    {
        $user = Auth::user();
        
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->where('end_date', '>=', now()->startOfMonth())
            ->with('leaveType')
            ->get();

        return view('employee.leave.calendar', compact('leaveRequests'));
    }

    public function cancel(LeaveRequest $leaveRequest)
    {
        // Ensure user can only cancel their own pending requests
        if ($leaveRequest->user_id !== auth()->id() || $leaveRequest->status !== 'pending') {
            abort(403);
        }

        try {
            $startDate = $leaveRequest->start_date;
            $leaveRequest->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => request('cancellation_reason'),
            ]);

            return back()->with('success', 'Leave request for ' . $startDate->format('M d, Y') . ' has been cancelled successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to cancel leave request. Please try again.');
        }
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        // Ensure user can only edit their own pending requests
        if ($leaveRequest->user_id !== auth()->id() || $leaveRequest->status !== 'pending') {
            abort(403);
        }

        $leaveTypes = LeaveType::where('is_active', true)->get();
        
        return view('employee.leave.edit', compact('leaveRequest', 'leaveTypes'));
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        // Ensure user can only update their own pending requests
        if ($leaveRequest->user_id !== auth()->id() || $leaveRequest->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
        ]);

        try {
            $user = Auth::user();
            
            // Check leave balance
            $leaveType = LeaveType::findOrFail($request->leave_type_id);
            $startDate = \Carbon\Carbon::parse($request->start_date);
            $endDate = \Carbon\Carbon::parse($request->end_date);
            $requestedDays = $startDate->diffInDays($endDate) + 1;
            $availableBalance = $this->leaveBalanceService->getLeaveBalance($user->id, $leaveType->id);

            if ($availableBalance < $requestedDays) {
                return back()->with('error', "Insufficient leave balance. Available: {$availableBalance} days, Requested: {$requestedDays} days");
            }

            $leaveRequest->update([
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'days_requested' => $requestedDays,
            ]);

            return redirect()->route('employee.leave.index')
                ->with('success', 'Leave request updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update leave request. Please try again.');
        }
    }

    public function history()
    {
        $user = Auth::user();
        
        $leaveRequests = LeaveRequest::where('user_id', $user->id)
            ->with('leaveType')
            ->whereIn('status', ['approved', 'rejected', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('employee.leave.history', compact('leaveRequests'));
    }

    public function statistics()
    {
        $user = Auth::user();
        
        $stats = [
            'total_requests' => LeaveRequest::where('user_id', $user->id)->count(),
            'approved_this_year' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereYear('start_date', now()->year)
                ->count(),
            'pending_requests' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'rejected_this_year' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'rejected')
                ->whereYear('start_date', now()->year)
                ->count(),
            'total_days_taken_this_year' => LeaveRequest::where('user_id', $user->id)
                ->where('status', 'approved')
                ->whereYear('start_date', now()->year)
                ->sum('days_requested'),
        ];

        // Leave taken by type this year
        $leaveByType = LeaveRequest::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereYear('start_date', now()->year)
            ->with('leaveType')
            ->get()
            ->groupBy('leaveType.name')
            ->map(function($requests) {
                return $requests->sum('days_requested');
            });

        return view('employee.leave.statistics', compact('stats', 'leaveByType'));
    }

    /**
     * Get recent leave activities for dashboard
     */
    public static function getRecentActivities($userId, $limit = 5)
    {
        $activities = [];
        
        $leaveRequests = LeaveRequest::where('user_id', $userId)
            ->with('leaveType')
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();

        foreach ($leaveRequests as $leave) {
            $statusClass = match($leave->status) {
                'approved' => 'success',
                'rejected' => 'danger',
                default => 'warning'
            };
            $icon = $leave->status === 'approved' ? 'fa-check-circle' : 
                    ($leave->status === 'rejected' ? 'fa-times-circle' : 'fa-hourglass-half');
            
            $activities[] = [
                'type' => 'leave',
                'title' => 'Leave ' . ucfirst($leave->status),
                'description' => $leave->leaveType->name . ' leave from ' . $leave->start_date->format('M d') . ' to ' . $leave->end_date->format('M d'),
                'time' => $leave->created_at,
                'icon' => $icon,
                'badge_class' => 'badge-soft-' . $statusClass
            ];
        }
        
        return $activities;
    }
}
