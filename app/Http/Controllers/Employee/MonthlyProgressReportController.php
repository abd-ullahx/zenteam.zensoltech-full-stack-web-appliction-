<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\MonthlyProgressReport;
use Illuminate\Support\Facades\Auth;

class MonthlyProgressReportController extends Controller
{
    /**
     * List all reports for the logged-in employee with table view.
     */
    public function index(\Illuminate\Http\Request $request)
    {
        $filtersApplied = $request->filled('report_month');

        $reports = collect(); // empty by default

        if ($filtersApplied) {
            $query = MonthlyProgressReport::with('manager')
                ->where('employee_id', Auth::id())
                ->orderByDesc('report_month');

            if ($request->filled('report_month')) {
                $query->where('report_month', $request->report_month);
            }

            $reports = $query->paginate(10)->withQueryString();
        }

        return view('employee.reports.monthly', compact('reports', 'filtersApplied'));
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
}