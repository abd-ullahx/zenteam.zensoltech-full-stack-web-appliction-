<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LeaveController extends Controller
{
    /**
     * Get user's leave history
     */
    public function index()
    {
        try {
            $user = Auth::user();
            $leaves = LeaveRequest::where('user_id', $user->id)
                ->with('leaveType')
                ->orderBy('created_at', 'desc')
                ->paginate(15);

            return response()->json([
                'status' => 'success',
                'message' => 'Leave history retrieved successfully.',
                'data' => $leaves
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve leave history.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available leave types
     */
    public function leaveTypes()
    {
        try {
            $types = LeaveType::where('is_active', true)->get();
            return response()->json([
                'status' => 'success',
                'message' => 'Leave types retrieved successfully.',
                'data' => $types
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve leave types.'
            ], 500);
        }
    }

    /**
     * Apply for a new leave
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date|after_or_equal:today',
                'end_date' => 'required|date|after_or_equal:start_date',
                'reason' => 'required|string|max:500',
            ]);

            $user = Auth::user();

            // Check if user has already submitted a leave request today
            $alreadyAppliedToday = LeaveRequest::where('user_id', $user->id)
                ->whereDate('created_at', Carbon::today())
                ->exists();

            if ($alreadyAppliedToday) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You cannot apply for more than one leave request in a single day.'
                ], 422);
            }

            // Calculate days requested
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);
            $days = $start->diffInDays($end) + 1;

            $leave = LeaveRequest::create([
                'user_id' => $user->id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'days_requested' => $days,
                'reason' => $request->reason,
                'status' => 'pending',
            ]);

            // Notify Admins/HR
            $admins = User::whereIn('role', ['admin', 'hr'])->get();
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'New Leave Request',
                    'message' => $user->name . " has applied for leave from " . $request->start_date . " to " . $request->end_date,
                    'type' => 'leave_request',
                    'is_read' => false,
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Leave application submitted successfully. It is now pending approval.',
                'data' => $leave
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to submit leave application.',
                'debug' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get details of a specific leave
     */
    public function show($id)
    {
        try {
            $leave = LeaveRequest::where('user_id', Auth::id())
                ->with(['leaveType', 'approvedBy', 'rejectedBy'])
                ->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Leave details retrieved successfully.',
                'data' => $leave
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Leave request not found.'
            ], 404);
        }
    }

    /**
     * Cancel a pending leave request
     */
    public function cancel(Request $request, $id)
    {
        try {
            $leave = LeaveRequest::where('user_id', Auth::id())
                ->where('status', 'pending')
                ->findOrFail($id);

            $leave->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancellation_reason' => $request->reason ?? 'Cancelled by user via mobile app'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Leave request has been cancelled.',
                'data' => $leave
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to cancel leave request. It may already be approved or rejected.'
            ], 400);
        }
    }
}
