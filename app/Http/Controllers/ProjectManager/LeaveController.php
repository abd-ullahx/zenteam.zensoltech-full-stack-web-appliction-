<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            
        $leaveBalances = $this->leaveBalanceService->getAllLeaveBalances($user->id);
        $leaveTypes = LeaveType::where('is_active', true)->get();

        return view('Project_Manager.leave', compact('leaveRequests', 'leaveBalances', 'leaveTypes'));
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

            $leaveRequest = LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'status' => 'pending',
                'days_requested' => $requestedDays,
            ]);

            // Notify HR users
            $hrUsers = User::where('role', 'hr')->get();
            foreach ($hrUsers as $hr) {
                Notification::notifyNewLeaveRequest($hr->id, $leaveRequest, $user);
            }

            return redirect()->route('manager.leave.index')
                ->with('success', 'Leave request for ' . $requestedDays . ' day(s) submitted successfully. HR will review it shortly.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to submit leave request: ' . $e->getMessage());
        }
    }
}
