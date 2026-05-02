<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceCorrection;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->whereDate('created_at', today())->get();
        return view('Project_Manager.attendance', compact('attendances'));
    }

    public function markAttendance()
    {
        $employees = User::where('role', 'employee')->get();
        return view('Project_Manager.markattendance', compact('employees'));
    }

    public function store(Request $request)
    {
        // Logic to mark attendance for team members
    }

    public function corrections()
    {
        $corrections = AttendanceCorrection::with('user')->where('status', 'pending')->get();
        return view('Project_Manager.attendance_corrections', compact('corrections'));
    }

    public function calendar()
    {
        // Return attendance calendar view for manager
        return view('Project_Manager.attendance');
    }

    public function checkOut(Request $request)
    {
        // Logic for check-out
        return response()->json(['success' => true]);
    }
}
