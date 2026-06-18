<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Holiday;

class HolidayController extends Controller
{
    /**
     * Display a list of scheduled company holidays.
     */
    public function index()
    {
        $holidays = Holiday::orderBy('start_date', 'asc')->get();
        return view('employee.holidays', compact('holidays'));
    }
}
