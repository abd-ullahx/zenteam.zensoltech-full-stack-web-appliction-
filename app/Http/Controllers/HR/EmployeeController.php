<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmployeeProfile;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = $this->fetchEmployees($request);
        $departments = EmployeeProfile::distinct()->pluck('department')->filter()->values();
        
        $stats = [
            'total' => User::where('role', 'employee')->count(),
            'active' => User::where('role', 'employee')->where('status', 'active')->count(),
            'on_leave' => User::where('role', 'employee')->where('status', 'on-leave')->count(),
            'inactive' => User::where('role', 'employee')->where('status', 'inactive')->count(),
        ];
        
        return view('hr.employees', compact('employees', 'departments', 'stats'));
    }

    public function getEmployeeData(Request $request)
    {
        $employees = $this->fetchEmployees($request);
        
        return response()->json([
            'html' => view('hr.partials.employee_list', compact('employees'))->render(),
            'pagination' => (string) $employees->links('pagination::bootstrap-5')
        ]);
    }

    private function fetchEmployees(Request $request)
    {
        $query = User::where('role', 'employee')->with('employeeProfile');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('employeeProfile', function($pq) use ($search) {
                      $pq->where('employee_id', 'like', "%{$search}%")
                        ->orWhere('position', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Department
        if ($request->filled('department') && $request->department !== 'all') {
            $query->whereHas('employeeProfile', function($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        // Filter by Status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        return $query->latest()->paginate(10);
    }
}
