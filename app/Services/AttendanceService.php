<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\User;
use App\Models\GeoFence;
use Carbon\Carbon;

class AttendanceService
{
    public function markAttendance($userId, $attendanceType, $latitude = null, $longitude = null)
    {
        // Check if attendance already marked for today
        $existingAttendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->first();

        if ($existingAttendance) {
            throw new \Exception('Attendance already marked for today');
        }

        // Validate geo-fence for on-site attendance
        if ($attendanceType === 'on_site') {
            $validation = $this->validateLocation($latitude, $longitude);
            if (!$validation['valid']) {
                throw new \Exception($validation['message']);
            }
        }

        return Attendance::create([
            'user_id' => $userId,
            'check_in_time' => now(),
            'attendance_type' => $attendanceType,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'location_address' => $this->getLocationAddress($latitude, $longitude),
        ]);
    }

    public function checkOut($userId)
    {
        $attendance = Attendance::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->whereNull('check_out_time')
            ->first();

        if (!$attendance) {
            throw new \Exception('No active attendance found for today');
        }

        $attendance->update(['check_out_time' => now()]);
        return $attendance;
    }

    public function validateLocation($latitude, $longitude)
    {
        return GeoFence::validateLocation($latitude, $longitude);
    }

    public function getLocationAddress($latitude, $longitude)
    {
        // This would integrate with a geocoding service like Google Maps API
        // For now, return coordinates as address
        return "Lat: {$latitude}, Lng: {$longitude}";
    }

    public function calculateWorkingHours($checkInTime, $checkOutTime)
    {
        if (!$checkInTime || !$checkOutTime) {
            return 0;
        }

        $checkIn = Carbon::parse($checkInTime);
        $checkOut = Carbon::parse($checkOutTime);

        return $checkIn->diffInHours($checkOut);
    }

    public function getAttendanceStatistics($userId, $startDate, $endDate)
    {
        $attendances = Attendance::where('user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $totalDays = $attendances->count();
        $presentDays = $attendances->whereNotNull('check_in_time')->count();
        $lateDays = $attendances->filter(function($attendance) {
            return $attendance->check_in_time && 
                   $attendance->check_in_time->format('H:i') > '09:15';
        })->count();

        $totalHours = $attendances->sum(function($attendance) {
            if ($attendance->check_in_time && $attendance->check_out_time) {
                return $attendance->check_in_time->diffInHours($attendance->check_out_time);
            }
            return 0;
        });

        return [
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $totalDays - $presentDays,
            'late_days' => $lateDays,
            'total_hours' => $totalHours,
            'avg_hours_per_day' => $presentDays > 0 ? $totalHours / $presentDays : 0,
            'attendance_rate' => $totalDays > 0 ? ($presentDays / $totalDays) * 100 : 0,
        ];
    }

    public function getTeamAttendanceStatistics($teamMemberIds, $date)
    {
        $attendances = Attendance::with('user.employeeProfile')
            ->whereIn('user_id', $teamMemberIds)
            ->whereDate('created_at', $date)
            ->get();

        return [
            'total_members' => count($teamMemberIds),
            'present' => $attendances->whereNotNull('check_in_time')->count(),
            'absent' => count($teamMemberIds) - $attendances->whereNotNull('check_in_time')->count(),
            'still_working' => $attendances->whereNotNull('check_in_time')->whereNull('check_out_time')->count(),
            'completed_shift' => $attendances->whereNotNull('check_out_time')->count(),
            'late_arrivals' => $attendances->filter(function($attendance) {
                return $attendance->check_in_time && 
                       $attendance->check_in_time->format('H:i') > '09:15';
            })->count(),
        ];
    }
}
