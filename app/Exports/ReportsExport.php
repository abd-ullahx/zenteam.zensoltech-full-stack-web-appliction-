<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\JobApplication;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReportsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new SummarySheet(),
            new AttendanceSheet(),
            new LeavesSheet(),
            new CandidatesSheet(),
            new StaffSheet(),
        ];
    }
}

class SummarySheet implements FromCollection, WithTitle, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();

        $data = collect();

        // Title
        $data->push(['ZENTEAMS EXECUTIVE REPORT - ' . now()->format('M Y')]);
        $data->push(['']);

        // 1. Attendance Summary
        $data->push(['ATTENDANCE DISTRIBUTION (CURRENT MONTH)']);
        $data->push(['Status', 'Count', 'Percentage']);
        $present = Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNotNull('check_in')->whereTime('check_in', '<=', '09:15:00')->count();
        $late = Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNotNull('check_in')->whereTime('check_in', '>', '09:15:00')->count();
        $absent = Attendance::whereBetween('date', [$monthStart, $monthEnd])->whereNull('check_in')->count();
        $totalAtt = max($present + $late + $absent, 1);
        $data->push(['Present', $present, round(($present / $totalAtt) * 100) . '%']);
        $data->push(['Late', $late, round(($late / $totalAtt) * 100) . '%']);
        $data->push(['Absent', $absent, round(($absent / $totalAtt) * 100) . '%']);
        $data->push(['']);

        // 2. Leave Summary
        $data->push(['LEAVE REQUESTS BREAKDOWN']);
        $data->push(['Status', 'Count']);
        $data->push(['Approved', LeaveRequest::where('status', 'approved')->count()]);
        $data->push(['Pending', LeaveRequest::where('status', 'pending')->count()]);
        $data->push(['Rejected', LeaveRequest::where('status', 'rejected')->count()]);
        $data->push(['']);

        // 3. Hiring Pipeline
        $data->push(['HIRING PIPELINE']);
        $data->push(['Status', 'Count']);
        $data->push(['Hired', JobApplication::whereIn('status', ['selected', 'offer_accepted'])->count()]);
        $data->push(['Rejected', JobApplication::where('status', 'rejected')->count()]);
        $data->push(['Pending', JobApplication::whereIn('status', ['submitted', 'under_review', 'shortlisted', 'interview_scheduled', 'offered'])->count()]);
        $data->push(['']);

        // 4. Workforce by Department
        $data->push(['WORKFORCE BY DEPARTMENT']);
        $data->push(['Department', 'Staff Count']);
        $depts = \App\Models\Department::withCount('employeeProfiles')->get();
        foreach ($depts as $dept) {
            $data->push([$dept->department_name, $dept->employee_profiles_count]);
        }

        return $data;
    }

    public function title(): string { return 'Executive Summary'; }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => '0D6EFD']]],
            3 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '444444']]],
            10 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '444444']]],
            16 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '444444']]],
            22 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '444444']]],
        ];
    }
}

class AttendanceSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Attendance::with('user')->get()->map(function($a) {
            return [
                $a->user->name ?? 'N/A',
                $a->date->format('Y-m-d'),
                $a->check_in ? $a->check_in->format('h:i A') : '--',
                $a->check_out ? $a->check_out->format('h:i A') : '--',
                $a->status,
            ];
        });
    }

    public function headings(): array { return ['Employee', 'Date', 'Check In', 'Check Out', 'Status']; }
    public function title(): string { return 'Attendance Data'; }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '0D6EFD']]],
        ];
    }
}

class LeavesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return LeaveRequest::with(['user', 'leaveType'])->get()->map(function($l) {
            return [
                $l->user->name ?? 'N/A',
                $l->leaveType->name ?? 'N/A',
                $l->start_date->format('Y-m-d'),
                $l->end_date->format('Y-m-d'),
                $l->days_requested,
                $l->status,
            ];
        });
    }

    public function headings(): array { return ['Employee', 'Type', 'Start', 'End', 'Days', 'Status']; }
    public function title(): string { return 'Leave Records'; }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '198754']]],
        ];
    }
}

class CandidatesSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return JobApplication::with(['candidate', 'jobPosition'])->get()->map(function($c) {
            return [
                $c->candidate->name ?? 'N/A',
                $c->jobPosition->title ?? 'N/A',
                $c->applied_at ? $c->applied_at->format('Y-m-d') : 'N/A',
                $c->status,
            ];
        });
    }

    public function headings(): array { return ['Candidate', 'Position', 'Applied At', 'Status']; }
    public function title(): string { return 'Hiring Pipeline'; }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '6F42C1']]],
        ];
    }
}

class StaffSheet implements FromCollection, WithHeadings, WithTitle, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return User::whereIn('role', ['employee', 'manager', 'hr'])->with('employeeProfile')->get()->map(function($u) {
            return [
                $u->name,
                $u->email,
                $u->role,
                $u->employeeProfile->department ?? 'N/A',
                $u->employeeProfile->position ?? 'N/A',
                $u->status,
            ];
        });
    }

    public function headings(): array { return ['Name', 'Email', 'Role', 'Department', 'Position', 'Status']; }
    public function title(): string { return 'Staff Directory'; }
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '212529']]],
        ];
    }
}
