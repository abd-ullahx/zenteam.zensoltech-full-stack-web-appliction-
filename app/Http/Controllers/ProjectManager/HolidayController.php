<?php

namespace App\Http\Controllers\ProjectManager;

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
        return view('Project_Manager.holidays', compact('holidays'));
    }
}
