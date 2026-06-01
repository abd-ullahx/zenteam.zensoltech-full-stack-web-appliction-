<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\MonthlyProgressReport;
use Illuminate\Http\Request;

class MonthlyProgressReportController extends Controller
{
    /**
     * List all reports across the company.
     */
    public function index(Request $request)
    {
        $filtersApplied = $request->filled('month') || $request->filled('search');

        $reports = collect(); // empty by default

        if ($filtersApplied) {
            $query = MonthlyProgressReport::with(['manager', 'employee'])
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
            $reports = $query->paginate(10)->withQueryString();
        }

        return view('hr.reports.monthly', compact('reports', 'filtersApplied'));
    }

    /**
     * Show a single report (read-only detail view).
     */
    public function show($id)
    {
        $report = MonthlyProgressReport::with(['manager', 'employee'])->findOrFail($id);

        return view('hr.reports.monthly_show', compact('report'));
    }
}