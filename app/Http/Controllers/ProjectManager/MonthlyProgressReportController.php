<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MonthlyProgressReport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MonthlyProgressReportController extends Controller
{
    public function index(Request $request)
    {
        $filtersApplied = $request->filled('employee_id') || $request->filled('report_month');

        $query = MonthlyProgressReport::where('manager_id', Auth::id())
            ->where('status', 'evaluated')
            ->with('employee')
            ->orderBy('report_month', 'desc');

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('report_month')) {
            $query->where('report_month', $request->report_month);
        }

        $reports = $query->paginate(10)->withQueryString();

        // Load all pending reports that need evaluation
        $pendingReports = MonthlyProgressReport::where('manager_id', Auth::id())
            ->where('status', 'submitted')
            ->with('employee')
            ->orderBy('report_month', 'asc')
            ->get();

        // Selected employee info for chip display
        $selectedEmployee = null;
        if ($request->filled('employee_id')) {
            $selectedEmployee = User::with('employeeProfile:user_id,employee_id')->select('id', 'name', 'email', 'profile_photo')
                ->find($request->employee_id);
        }

        return view('Project_Manager.reports.progress_index', compact('reports', 'pendingReports', 'filtersApplied', 'selectedEmployee'));
    }

    public function create()
    {
        return view('Project_Manager.reports.progress_create');
    }

    public function show($id)
    {
        $report = MonthlyProgressReport::where('manager_id', Auth::id())
            ->with(['employee', 'manager'])
            ->findOrFail($id);
            
        return view('hr.reports.monthly_show', compact('report')); // Re-using the same show UI
    }

    public function search(Request $request)
    {
        $term = $request->query('q');
        
        if (empty($term)) {
            return response()->json([]);
        }

        $employees = User::whereHas('employeeProfile', function($q) use ($term) {
                $q->where('employee_id', 'LIKE', "%{$term}%");
            })->orWhere(function($q) use ($term) {
                $q->where('name', 'LIKE', "%{$term}%")
                  ->orWhere('email', 'LIKE', "%{$term}%");
            })
            ->where('role', 'employee')
            ->with('employeeProfile:user_id,employee_id')
            ->select('id', 'name', 'email', 'profile_photo')
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'photo' => $user->profile_photo_url,
                    'emp_id'=> $user->employeeProfile ? $user->employeeProfile->employee_id : 'ID #'.$user->id,
                ];
            });

        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:users,id',
            'report_month' => 'required|string|max:50',
            'reading_writing_marks' => 'required|integer|min:4|max:10',
            'listening_communication_marks' => 'required|integer|min:4|max:10',
            'professional_career_marks' => 'required|integer|min:4|max:10',
            'interpersonal_teamwork_marks' => 'required|integer|min:4|max:10',
            'basic_work_habits_marks' => 'required|integer|min:4|max:10',
            'feedback' => 'nullable|string'
        ]);

        // Check if report already exists for this employee + month by this manager
        $exists = MonthlyProgressReport::where('manager_id', Auth::id())
            ->where('employee_id', $request->employee_id)
            ->where('report_month', $request->report_month)
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'A monthly progress report for this employee for ' . $request->report_month . ' has already been submitted. You can only submit one report per employee per month.');
        }

        $report = MonthlyProgressReport::create([
            'manager_id' => Auth::id(),
            'employee_id' => $request->employee_id,
            'report_month' => $request->report_month,
            'reading_writing_marks' => $request->reading_writing_marks,
            'listening_communication_marks' => $request->listening_communication_marks,
            'professional_career_marks' => $request->professional_career_marks,
            'interpersonal_teamwork_marks' => $request->interpersonal_teamwork_marks,
            'basic_work_habits_marks' => $request->basic_work_habits_marks,
            'feedback' => $request->feedback,
        ]);

        // Send Notification to Employee
        $employee = User::find($request->employee_id);
        if ($employee) {
            \App\Models\Notification::createNotification(
                $employee->id,
                'Monthly Progress Report Received',
                'Your monthly progress report for ' . $request->report_month . ' has been submitted by your manager.',
                'info',
                ['report_id' => $report->id, 'type' => 'monthly_progress_report']
            );
        }

        // Send Notification to all HR users
        $hrs = User::where('role', 'hr')->get();
        foreach ($hrs as $hr) {
            \App\Models\Notification::createNotification(
                $hr->id,
                'New Monthly Evaluation Report',
                'A monthly progress report for ' . ($employee->name ?? 'an employee') . ' (' . $request->report_month . ') has been submitted.',
                'info',
                ['report_id' => $report->id, 'type' => 'monthly_progress_report']
            );
        }

        return redirect()->route('manager.reports.progress')->with('success', 'Monthly Progress Report submitted successfully.');
    }

    public function evaluateForm($id)
    {
        $report = MonthlyProgressReport::where('manager_id', Auth::id())
            ->where('status', 'submitted')
            ->with('employee')
            ->findOrFail($id);

        // Fetch tasks for this month
        if (preg_match('/^([0-9]{4})-([0-9]{2})$/', $report->report_month, $matches)) {
            $year = $matches[1];
            $month = $matches[2];
            $tasks = \App\Models\DailyTask::where('user_id', $report->employee_id)
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->orderBy('date', 'asc')
                ->get();
        } else {
            $tasks = collect();
        }

        return view('Project_Manager.reports.progress_evaluate', compact('report', 'tasks'));
    }

    public function evaluateStore(Request $request, $id)
    {
        $request->validate([
            'reading_writing_marks' => 'required|integer|min:4|max:10',
            'listening_communication_marks' => 'required|integer|min:4|max:10',
            'professional_career_marks' => 'required|integer|min:4|max:10',
            'interpersonal_teamwork_marks' => 'required|integer|min:4|max:10',
            'basic_work_habits_marks' => 'required|integer|min:4|max:10',
            'feedback' => 'nullable|string'
        ]);

        $report = MonthlyProgressReport::where('manager_id', Auth::id())
            ->where('status', 'submitted')
            ->with('employee')
            ->findOrFail($id);

        $report->update([
            'reading_writing_marks' => $request->reading_writing_marks,
            'listening_communication_marks' => $request->listening_communication_marks,
            'professional_career_marks' => $request->professional_career_marks,
            'interpersonal_teamwork_marks' => $request->interpersonal_teamwork_marks,
            'basic_work_habits_marks' => $request->basic_work_habits_marks,
            'feedback' => $request->feedback,
            'status' => 'evaluated'
        ]);

        // Send Notification to Employee
        \App\Models\Notification::createNotification(
            $report->employee_id,
            'Monthly Progress Report Evaluated',
            'Your monthly progress report for ' . $report->report_month . ' has been evaluated by your manager.',
            'info',
            ['report_id' => $report->id, 'type' => 'monthly_progress_report']
        );

        // Send Notification to all HR users
        $hrs = User::where('role', 'hr')->get();
        foreach ($hrs as $hr) {
            \App\Models\Notification::createNotification(
                $hr->id,
                'New Monthly Evaluation Report',
                'A monthly progress report for ' . ($report->employee->name ?? 'an employee') . ' (' . $report->report_month . ') has been evaluated and submitted.',
                'info',
                ['report_id' => $report->id, 'type' => 'monthly_progress_report']
            );
        }

        return redirect()->route('manager.reports.progress')->with('success', 'Monthly Progress Report evaluated and finalized successfully.');
    }
}
