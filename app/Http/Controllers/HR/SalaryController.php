<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmployeeProfile;
use App\Models\LeaveRequest;
use App\Models\MonthlySalary;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalaryController extends Controller
{
    /**
     * Display the salaries dashboard.
     */
    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $departments = EmployeeProfile::distinct()->pluck('department')->filter()->values();
        
        return view('hr.salaries.index', compact('departments', 'selectedMonth'));
    }

    /**
     * Get AJAX salary data for the dashboard.
     */
    public function getSalaryData(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        $search = $request->get('search', '');
        $department = $request->get('department', 'all');

        // 1. Fetch generated monthly salaries
        $salariesQuery = MonthlySalary::where('month', $month)
            ->with(['user.employeeProfile', 'processedBy']);

        if (!empty($search)) {
            $salariesQuery->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($pq) use ($search) {
                      $pq->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        if ($department !== 'all') {
            $salariesQuery->whereHas('user.employeeProfile', function($q) use ($department) {
                $q->where('department', $department);
            });
        }

        $salaries = $salariesQuery->get();

        // 2. Fetch all employees for the Base Salaries settings tab
        $employeesQuery = User::where('role', 'employee')->with('employeeProfile');

        if (!empty($search)) {
            $employeesQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($pq) use ($search) {
                      $pq->where('employee_id', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                  });
            });
        }

        if ($department !== 'all') {
            $employeesQuery->whereHas('employeeProfile', function($q) use ($department) {
                $q->where('department', $department);
            });
        }

        $employees = $employeesQuery->get();

        // 3. Compute stats
        $stats = [
            'total_payroll' => $salaries->sum('net_salary'),
            'total_count' => $salaries->count(),
            'paid_count' => $salaries->where('status', 'paid')->count(),
            'approved_count' => $salaries->where('status', 'approved')->count(),
            'draft_count' => $salaries->where('status', 'draft')->count(),
        ];

        // 4. Render HTML views for tables
        $salariesHtml = view('hr.salaries.partials.payroll_list', compact('salaries'))->render();
        $employeesHtml = view('hr.salaries.partials.base_salaries_list', compact('employees'))->render();

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'salariesHtml' => $salariesHtml,
            'employeesHtml' => $employeesHtml
        ]);
    }

    /**
     * Generate or recalculate salaries for all active employees for a given month.
     */
    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $month = $request->month;
        
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();
        $daysInMonth = $startDate->daysInMonth;

        // Fetch all active employees
        $employees = User::where('role', 'employee')
            ->where('status', 'active')
            ->with('employeeProfile')
            ->get();

        $generatedCount = 0;

        foreach ($employees as $employee) {
            $baseSalary = $employee->employeeProfile->base_salary ?? 0.00;

            // Find all approved leave requests of the employee overlapping this month
            $leaves = LeaveRequest::where('user_id', $employee->id)
                ->where('status', 'approved')
                ->where('start_date', '<=', $endDate)
                ->where('end_date', '>=', $startDate)
                ->get();

            // Calculate overlap days
            $takenLeaves = 0;
            foreach ($leaves as $leave) {
                $overlapStart = $leave->start_date->greaterThan($startDate) ? $leave->start_date : $startDate;
                $overlapEnd = $leave->end_date->lessThan($endDate) ? $leave->end_date : $endDate;
                if ($overlapStart->lte($overlapEnd)) {
                    $takenLeaves += $overlapStart->diffInDays($overlapEnd) + 1;
                }
            }

            $allowedLeaves = 2;
            $unpaidLeaves = max(0, $takenLeaves - $allowedLeaves);
            
            $deductions = 0.00;
            if ($baseSalary > 0 && $unpaidLeaves > 0) {
                $dailyRate = $baseSalary / $daysInMonth;
                $deductions = round($unpaidLeaves * $dailyRate, 2);
            }

            $netSalary = max(0.00, $baseSalary - $deductions);

            // Create or update monthly salary record (resets to draft)
            MonthlySalary::updateOrCreate(
                ['user_id' => $employee->id, 'month' => $month],
                [
                    'base_salary' => $baseSalary,
                    'allowed_leaves' => $allowedLeaves,
                    'taken_leaves' => $takenLeaves,
                    'unpaid_leaves' => $unpaidLeaves,
                    'deductions' => $deductions,
                    'net_salary' => $netSalary,
                    'status' => 'draft',
                ]
            );

            $generatedCount++;
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully generated/recalculated payroll records for {$generatedCount} employees."
        ]);
    }

    /**
     * Update base salary in an employee's profile.
     */
    public function updateBaseSalary(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'base_salary' => 'required|numeric|min:0',
        ]);

        $user = User::findOrFail($request->user_id);
        $profile = $user->employeeProfile;

        if ($profile) {
            $profile->update([
                'base_salary' => $request->base_salary
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Base salary updated successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Employee profile not found.'
        ], 404);
    }

    /**
     * Update an individual Monthly Salary record (HR control override).
     */
    public function update(Request $request, $id)
    {
        $salary = MonthlySalary::findOrFail($id);

        $request->validate([
            'base_salary' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'net_salary' => 'required|numeric|min:0',
            'status' => 'required|in:draft,approved,paid',
            'notes' => 'nullable|string',
        ]);

        $oldStatus = $salary->status;
        $newStatus = $request->status;

        $salary->update([
            'base_salary' => $request->base_salary,
            'deductions' => $request->deductions,
            'net_salary' => $request->net_salary,
            'status' => $newStatus,
            'notes' => $request->notes,
            'processed_by' => auth()->id(),
            'paid_at' => ($newStatus === 'paid' && $oldStatus !== 'paid') ? now() : $salary->paid_at,
        ]);

        // Send notification to employee if marked as Paid
        if ($newStatus === 'paid' && $oldStatus !== 'paid') {
            $monthCarbon = Carbon::parse($salary->month . '-01');
            $monthName = $monthCarbon->format('F Y');
            \App\Models\Notification::createNotification(
                $salary->user_id,
                'Salary Sent to Your Account',
                "Your salary for {$monthName} has been sent to your account.",
                'success',
                ['salary_id' => $salary->id, 'month' => $salary->month]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Salary record updated successfully!'
        ]);
    }

    /**
     * Bulk update status of selected salaries.
     */
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:monthly_salaries,id',
            'status' => 'required|in:approved,paid',
        ]);

        $salaries = MonthlySalary::whereIn('id', $request->ids)->get();
        $updatedCount = 0;

        foreach ($salaries as $salary) {
            $oldStatus = $salary->status;
            $newStatus = $request->status;

            if ($oldStatus !== $newStatus) {
                $salary->update([
                    'status' => $newStatus,
                    'processed_by' => auth()->id(),
                    'paid_at' => ($newStatus === 'paid' && $oldStatus !== 'paid') ? now() : $salary->paid_at,
                ]);

                if ($newStatus === 'paid' && $oldStatus !== 'paid') {
                    $monthCarbon = Carbon::parse($salary->month . '-01');
                    $monthName = $monthCarbon->format('F Y');
                    \App\Models\Notification::createNotification(
                        $salary->user_id,
                        'Salary Sent to Your Account',
                        "Your salary for {$monthName} has been sent to your account.",
                        'success',
                        ['salary_id' => $salary->id, 'month' => $salary->month]
                    );
                }
                $updatedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Successfully updated {$updatedCount} salary records."
        ]);
    }

    /**
     * Get details breakdown of a monthly salary record (including list of leaves).
     */
    public function showDetails($id)
    {
        $salary = MonthlySalary::with(['user.employeeProfile', 'processedBy'])->findOrFail($id);
        
        $startDate = Carbon::parse($salary->month . '-01')->startOfMonth();
        $endDate = Carbon::parse($salary->month . '-01')->endOfMonth();

        // Get leaves that overlap this month
        $leaves = LeaveRequest::where('user_id', $salary->user_id)
            ->where('status', 'approved')
            ->where('start_date', '<=', $endDate)
            ->where('end_date', '>=', $startDate)
            ->with('leaveType')
            ->get();

        $leavesList = [];
        foreach ($leaves as $leave) {
            $overlapStart = $leave->start_date->greaterThan($startDate) ? $leave->start_date : $startDate;
            $overlapEnd = $leave->end_date->lessThan($endDate) ? $leave->end_date : $endDate;
            $overlapDaysCount = 0;
            if ($overlapStart->lte($overlapEnd)) {
                $overlapDaysCount = $overlapStart->diffInDays($overlapEnd) + 1;
            }

            $leavesList[] = [
                'type' => $leave->leaveType->name ?? 'N/A',
                'start_date' => $leave->start_date->format('Y-m-d'),
                'end_date' => $leave->end_date->format('Y-m-d'),
                'total_days' => $leave->days_requested,
                'overlap_days' => $overlapDaysCount,
                'reason' => $leave->reason,
            ];
        }

        return response()->json([
            'success' => true,
            'salary' => $salary,
            'employee' => [
                'name' => $salary->user->name,
                'employee_id' => $salary->user->employeeProfile->employee_id ?? 'N/A',
                'department' => $salary->user->employeeProfile->department ?? 'N/A',
                'position' => $salary->user->employeeProfile->position ?? 'N/A',
            ],
            'leaves' => $leavesList,
            'days_in_month' => $startDate->daysInMonth,
            'processed_by_name' => $salary->processedBy ? $salary->processedBy->name : null,
        ]);
    }

    /**
     * Display the monthly salary reports.
     */
    public function reports(Request $request)
    {
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $search = $request->get('search', '');
        $department = $request->get('department', 'all');
        $status = $request->get('status', 'paid'); 

        $query = MonthlySalary::where('month', $selectedMonth)
            ->with(['user.employeeProfile', 'processedBy']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($pq) use ($search) {
                      $pq->where('employee_id', 'like', "%{$search}%");
                  });
            });
        }

        if ($department !== 'all') {
            $query->whereHas('user.employeeProfile', function($q) use ($department) {
                $q->where('department', $department);
            });
        }

        $salaries = $query->get();

        // Calculate stats
        $stats = [
            'total_paid' => $salaries->where('status', 'paid')->sum('net_salary'),
            'total_deductions' => $salaries->sum('deductions'),
            'total_employees' => $salaries->count(),
            'avg_net_salary' => $salaries->count() > 0 ? $salaries->avg('net_salary') : 0,
        ];

        $departments = EmployeeProfile::distinct()->pluck('department')->filter()->values();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'stats' => $stats,
                'html' => view('hr.salaries.partials.report_table_rows', compact('salaries'))->render()
            ]);
        }

        return view('hr.salaries.reports', compact('salaries', 'departments', 'selectedMonth', 'stats', 'status'));
    }
}
