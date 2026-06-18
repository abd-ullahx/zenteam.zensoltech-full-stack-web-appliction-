<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\MonthlyProgressReport;
use Illuminate\Http\Request;

class MonthlyProgressReportController extends Controller
{
    /**
     * List all reports across the company.
     * Always shows complaints pending response. Filters allow narrowing by month/employee.
     */
    public function index(Request $request)
    {
        $filtersApplied = $request->filled('month') || $request->filled('search');

        // Always load pending complaints (for the top alert section)
        $pendingComplaints = MonthlyProgressReport::with(['manager', 'employee'])
            ->whereNotNull('complaint')
            ->whereNull('hr_response')
            ->orderBy('complained_at', 'asc')
            ->get();

        // Always load all evaluated reports (filterable)
        $query = MonthlyProgressReport::with(['manager', 'employee'])
            ->where('status', 'evaluated')
            ->orderByDesc('report_month');

        if ($request->filled('month')) {
            $query->where('report_month', $request->month);
        }
        if ($request->filled('search')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('email', 'LIKE', '%' . $request->search . '%');
            });
        }

        $reports = $query->paginate(15)->withQueryString();

        return view('hr.reports.monthly', compact('reports', 'pendingComplaints', 'filtersApplied'));
    }

    /**
     * Show a single report (read-only detail view).
     */
    public function show($id)
    {
        $report = MonthlyProgressReport::with(['manager', 'employee'])->findOrFail($id);

        return view('hr.reports.monthly_show', compact('report'));
    }

    /**
     * Respond to an employee's evaluation complaint.
     */
    public function respondToComplaint(Request $request, $id)
    {
        $request->validate([
            'hr_response' => 'required|string|max:1000'
        ]);

        $report = MonthlyProgressReport::findOrFail($id);

        if (!$report->complaint) {
            return redirect()->back()->with('error', 'No complaint has been filed for this progress report.');
        }

        $report->hr_response = $request->hr_response;
        $report->hr_responded_at = now();
        $report->save();

        // Send Notification to Employee
        \App\Models\Notification::createNotification(
            $report->employee_id,
            'HR Response Received',
            'HR has responded to your evaluation complaint/dispute for ' . $report->report_month . '.',
            'info',
            ['report_id' => $report->id, 'type' => 'monthly_progress_report']
        );

        return redirect()->back()->with('success', 'Your response has been submitted and sent to the employee successfully.');
    }
}