<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\MonthlyProgressReport;
use Illuminate\Support\Facades\Auth;

class MonthlyProgressReportController extends Controller
{
    /**
     * List all reports or search/create report.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $reportMonth = $request->input('report_month');
        $filtersApplied = $request->filled('report_month');
        
        $report = null;
        $tasks = collect();

        if ($filtersApplied) {
            // Check if report exists
            $report = MonthlyProgressReport::with('manager')
                ->where('employee_id', Auth::id())
                ->where('report_month', $reportMonth)
                ->first();

            if (!$report) {
                // Fetch daily tasks for this month to display in submission preview
                if (preg_match('/^([0-9]{4})-([0-9]{2})$/', $reportMonth, $matches)) {
                    $year = $matches[1];
                    $month = $matches[2];
                    $tasks = \App\Models\DailyTask::where('user_id', Auth::id())
                        ->whereYear('date', $year)
                        ->whereMonth('date', $month)
                        ->orderBy('date', 'asc')
                        ->get();
                }
            }
        }

        // Always load all reports for history listing
        $reports = MonthlyProgressReport::with('manager')
            ->where('employee_id', Auth::id())
            ->orderByDesc('report_month')
            ->paginate(10)
            ->withQueryString();

        return view('employee.reports.monthly', compact('reports', 'report', 'tasks', 'filtersApplied', 'reportMonth'));
    }

    /**
     * Show detailed breakdown for one report.
     */
    public function show($id)
    {
        $report = MonthlyProgressReport::with(['manager', 'employee'])
            ->where('employee_id', Auth::id())
            ->findOrFail($id);

        return view('employee.reports.monthly_show', compact('report'));
    }

    /**
     * Submit report for evaluation.
     */
    public function submit(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'report_month' => 'required|string|regex:/^[0-9]{4}-[0-9]{2}$/'
        ]);

        $reportMonth = $request->report_month;

        // Check if report already exists
        $exists = MonthlyProgressReport::where('employee_id', Auth::id())
            ->where('report_month', $reportMonth)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'A monthly report for ' . $reportMonth . ' has already been submitted.');
        }

        $user = Auth::user();
        
        // Find manager
        $manager_id = null;
        $project = $user->projects()->first();
        if ($project) {
            $manager_id = $project->created_by;
        }

        if (!$manager_id) {
            return redirect()->back()->with('error', 'You must be assigned to a project with a project manager to submit a monthly report.');
        }

        // Verify that the employee actually has tasks for this month
        [$year, $month] = explode('-', $reportMonth);
        $taskCount = \App\Models\DailyTask::where('user_id', $user->id)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();

        if ($taskCount === 0) {
            return redirect()->back()->with('error', 'Cannot submit report: No daily tasks found for ' . $reportMonth . '.');
        }

        $report = MonthlyProgressReport::create([
            'employee_id' => $user->id,
            'manager_id' => $manager_id,
            'report_month' => $reportMonth,
            'status' => 'submitted',
        ]);

        // Send Notification to Manager
        \App\Models\Notification::createNotification(
            $manager_id,
            'Monthly Report Received',
            $user->name . ' has submitted their monthly report for ' . $reportMonth . '.',
            'info',
            ['report_id' => $report->id, 'type' => 'monthly_progress_report']
        );

        return redirect()->route('employee.reports.monthly.index', ['report_month' => $reportMonth])
            ->with('success', 'Monthly Progress Report for ' . $reportMonth . ' submitted successfully to your manager.');
    }

    /**
     * File a complaint about evaluation.
     */
    public function complain(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'complaint' => 'required|string|max:1000'
        ]);

        $report = MonthlyProgressReport::where('employee_id', Auth::id())
            ->where('status', 'evaluated')
            ->findOrFail($id);

        $report->complaint = $request->complaint;
        $report->complained_at = now();
        $report->save();

        // Send Notification to all HR users
        $hrs = \App\Models\User::where('role', 'hr')->get();
        foreach ($hrs as $hr) {
            \App\Models\Notification::createNotification(
                $hr->id,
                'Evaluation Complaint Filed',
                Auth::user()->name . ' has filed a complaint on their monthly evaluation for ' . $report->report_month . '.',
                'info',
                ['report_id' => $report->id, 'type' => 'monthly_progress_report']
            );
        }

        return redirect()->back()->with('success', 'Your complaint has been submitted to HR successfully.');
    }
}