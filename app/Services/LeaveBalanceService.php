<?php

namespace App\Services;

use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;

class LeaveBalanceService
{
    public function getLeaveBalance($userId, $leaveTypeId, $year = null)
    {
        $year = $year ?: now()->year;
        $leaveType = LeaveType::findOrFail($leaveTypeId);
        
        $totalDays = $leaveType->days_per_year;
        $usedDays = $this->getUsedDaysByUser($userId, $leaveTypeId, $year);
        
        return max(0, $totalDays - $usedDays);
    }

    public function getAllLeaveBalances($userId, $year = null)
    {
        $year = $year ?: now()->year;
        $leaveTypes = LeaveType::active()->get();
        
        $balances = collect();
        
        foreach ($leaveTypes as $leaveType) {
            $totalDays = $leaveType->days_per_year;
            $usedDays = $this->getUsedDaysByUser($userId, $leaveType->id, $year);
            $remainingDays = max(0, $totalDays - $usedDays);
            
            $balances->push((object) [
                'leave_type_id' => $leaveType->id,
                'leave_type_name' => $leaveType->name,
                'total_days' => $totalDays,
                'used_days' => $usedDays,
                'remaining_days' => $remainingDays,
                'is_paid' => $leaveType->is_paid,
            ]);
        }
        
        return $balances;
    }

    public function getUsedDaysByUser($userId, $leaveTypeId, $year)
    {
        return LeaveRequest::where('user_id', $userId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('days_requested');
    }

    public function getLeaveStatistics($userId, $year = null)
    {
        $year = $year ?: now()->year;
        
        $totalRequests = LeaveRequest::where('user_id', $userId)
            ->whereYear('start_date', $year)
            ->count();
            
        $approvedRequests = LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->count();
            
        $rejectedRequests = LeaveRequest::where('user_id', $userId)
            ->where('status', 'rejected')
            ->whereYear('start_date', $year)
            ->count();
            
        $pendingRequests = LeaveRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->whereYear('start_date', $year)
            ->count();
            
        $totalDaysTaken = LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->sum('days_requested');

        return [
            'total_requests' => $totalRequests,
            'approved_requests' => $approvedRequests,
            'rejected_requests' => $rejectedRequests,
            'pending_requests' => $pendingRequests,
            'total_days_taken' => $totalDaysTaken,
            'approval_rate' => $totalRequests > 0 ? round(($approvedRequests / $totalRequests) * 100, 2) : 0,
        ];
    }

    public function checkLeaveEligibility($userId, $leaveTypeId, $requestedDays, $startDate, $endDate)
    {
        // Check if user has sufficient balance
        $availableBalance = $this->getLeaveBalance($userId, $leaveTypeId);
        if ($availableBalance < $requestedDays) {
            return [
                'eligible' => false,
                'reason' => "Insufficient leave balance. Available: {$availableBalance} days, Requested: {$requestedDays} days",
            ];
        }

        // Check for overlapping leave requests
        $overlappingLeave = LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->first();

        if ($overlappingLeave) {
            return [
                'eligible' => false,
                'reason' => 'You already have approved leave during this period.',
            ];
        }

        // Check advance notice requirement
        $leaveType = LeaveType::findOrFail($leaveTypeId);
        $daysUntilLeave = now()->diffInDays($startDate);
        
        if ($daysUntilLeave < 3 && $leaveType->requires_approval) {
            return [
                'eligible' => false,
                'reason' => 'Leave requests must be submitted at least 3 days in advance.',
            ];
        }

        return [
            'eligible' => true,
            'reason' => 'Leave request is eligible for approval.',
        ];
    }

    public function getLeaveTrend($userId, $months = 12)
    {
        $trend = collect();
        
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();
            
            $leaveDays = LeaveRequest::where('user_id', $userId)
                ->where('status', 'approved')
                ->whereBetween('start_date', [$monthStart, $monthEnd])
                ->sum('days_requested');
                
            $trend->push([
                'month' => $month->format('M Y'),
                'year' => $month->year,
                'month_number' => $month->month,
                'days_taken' => $leaveDays,
            ]);
        }
        
        return $trend;
    }

    public function getTeamLeaveSummary($teamMemberIds, $date)
    {
        $date = Carbon::parse($date);
        
        $leaveRequests = LeaveRequest::with(['user.employeeProfile', 'leaveType'])
            ->whereIn('user_id', $teamMemberIds)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->get();

        $summary = [
            'total_team_members' => count($teamMemberIds),
            'on_leave_today' => $leaveRequests->count(),
            'leave_details' => $leaveRequests->map(function($leave) {
                return [
                    'employee_name' => $leave->user->name,
                    'employee_id' => $leave->user->employeeProfile->employee_id ?? 'N/A',
                    'leave_type' => $leave->leaveType->name,
                    'start_date' => $leave->start_date->format('Y-m-d'),
                    'end_date' => $leave->end_date->format('Y-m-d'),
                    'reason' => $leave->reason,
                ];
            }),
        ];

        $summary['available_today'] = $summary['total_team_members'] - $summary['on_leave_today'];

        return $summary;
    }

    public function calculateLeaveAccrual($userId, $joinDate)
    {
        $joinDate = Carbon::parse($joinDate);
        $currentDate = now();
        
        // Calculate months of service
        $monthsOfService = $joinDate->diffInMonths($currentDate);
        
        // Pro-rata calculation based on months worked
        $leaveTypes = LeaveType::active()->get();
        $accruals = collect();
        
        foreach ($leaveTypes as $leaveType) {
            $annualDays = $leaveType->days_per_year;
            $monthlyAccrual = $annualDays / 12;
            $accruedDays = min($annualDays, $monthlyAccrual * $monthsOfService);
            
            $usedDays = $this->getUsedDaysByUser($userId, $leaveType->id, $currentDate->year);
            $availableDays = max(0, $accruedDays - $usedDays);
            
            $accruals->push([
                'leave_type' => $leaveType->name,
                'annual_entitlement' => $annualDays,
                'monthly_accrual' => round($monthlyAccrual, 2),
                'months_worked' => $monthsOfService,
                'accrued_days' => round($accruedDays, 2),
                'used_days' => $usedDays,
                'available_days' => round($availableDays, 2),
            ]);
        }
        
        return $accruals;
    }

    public function getLeaveCalendarData($userId, $year = null)
    {
        $year = $year ?: now()->year;
        
        $leaveRequests = LeaveRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->whereYear('start_date', $year)
            ->with('leaveType')
            ->get();

        $calendarData = [];
        
        foreach ($leaveRequests as $leave) {
            $currentDate = $leave->start_date->copy();
            
            while ($currentDate <= $leave->end_date) {
                $calendarData[$currentDate->format('Y-m-d')] = [
                    'date' => $currentDate->format('Y-m-d'),
                    'leave_type' => $leave->leaveType->name,
                    'reason' => $leave->reason,
                    'is_paid' => $leave->leaveType->is_paid,
                ];
                
                $currentDate->addDay();
            }
        }
        
        return $calendarData;
    }
}
