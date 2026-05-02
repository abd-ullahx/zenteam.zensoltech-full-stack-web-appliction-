<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\AttendanceCorrection;
use App\Models\JobApplication;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ApprovalController extends Controller
{
    /**
     * Approve a leave request.
     */
    public function approveLeave(LeaveRequest $leaveRequest): JsonResponse
    {
        $leaveRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);
        
        // Notify the employee
        Notification::notifyLeaveApproved($leaveRequest->user_id, $leaveRequest);
        
        return response()->json([
            'success' => true,
            'message' => 'Leave request approved successfully'
        ]);
    }
    
    /**
     * Reject a leave request.
     */
    public function rejectLeave(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);
        
        $leaveRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);
        
        // Notify the employee
        Notification::notifyLeaveRejected($leaveRequest->user_id, $leaveRequest);
        
        return response()->json([
            'success' => true,
            'message' => 'Leave request rejected successfully'
        ]);
    }
    
    /**
     * Approve an attendance correction.
     */
    public function approveAttendanceCorrection(AttendanceCorrection $correction): JsonResponse
    {
        $correction->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);
        
        // Update the original attendance record if needed
        if ($correction->attendance) {
            $correction->attendance->update([
                'check_in' => $correction->requested_check_in,
                'check_out' => $correction->requested_check_out,
                'status' => 'corrected'
            ]);
        }
        
        // Notify the employee
        Notification::notifyAttendanceCorrection($correction->user_id, $correction);
        
        return response()->json([
            'success' => true,
            'message' => 'Attendance correction approved successfully'
        ]);
    }
    
    /**
     * Reject an attendance correction.
     */
    public function rejectAttendanceCorrection(Request $request, AttendanceCorrection $correction): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);
        
        $correction->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);
        
        // Notify the employee
        Notification::notifyAttendanceCorrection($correction->user_id, $correction);
        
        return response()->json([
            'success' => true,
            'message' => 'Attendance correction rejected successfully'
        ]);
    }
    
    /**
     * Approve a candidate application.
     */
    public function approveCandidate(JobApplication $application): JsonResponse
    {
        $application->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now()
        ]);
        
        // Notify the candidate
        Notification::notifyApplicationStatusChange($application->user_id, $application);
        
        return response()->json([
            'success' => true,
            'message' => 'Candidate application approved successfully'
        ]);
    }
    
    /**
     * Reject a candidate application.
     */
    public function rejectCandidate(Request $request, JobApplication $application): JsonResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:255'
        ]);
        
        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_by' => auth()->id(),
            'rejected_at' => now()
        ]);
        
        // Notify the candidate
        Notification::notifyApplicationStatusChange($application->user_id, $application);
        
        return response()->json([
            'success' => true,
            'message' => 'Candidate application rejected successfully'
        ]);
    }
}
