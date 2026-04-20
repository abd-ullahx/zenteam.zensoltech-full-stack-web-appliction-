<?php

namespace App\Services;

use App\Models\User;
use App\Models\JobApplication;
use App\Models\EmployeeProfile;
use App\Models\CandidateProfile;
use App\Models\LeaveType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ConversionService
{
    public function convertCandidateToEmployee(User $candidate, JobApplication $application, $additionalData = [])
    {
        return DB::transaction(function () use ($candidate, $application, $additionalData) {
            // Update user role
            $candidate->update(['role' => 'employee']);

            // Create or update employee profile
            $employeeProfileData = [
                'user_id' => $candidate->id,
                'employee_id' => $additionalData['employee_id'] ?? $this->generateEmployeeId($candidate),
                'department' => $additionalData['department'] ?? $application->jobPosition->department,
                'position' => $additionalData['position'] ?? $application->jobPosition->title,
                'hire_date' => $additionalData['hire_date'] ?? now()->format('Y-m-d'),
                'remote_eligible' => $additionalData['remote_eligible'] ?? false,
            ];

            if ($candidate->employeeProfile) {
                $candidate->employeeProfile->update($employeeProfileData);
            } else {
                EmployeeProfile::create($employeeProfileData);
                // Reload the relationship so we can access it
                $candidate->load('employeeProfile');
            }

            // Copy all candidate profile data to employee profile
            $candidateProfile = $candidate->candidateProfile;
            if ($candidateProfile && $candidate->employeeProfile) {
                $candidate->employeeProfile->update([
                    'cnic' => $candidateProfile->cnic,
                    'date_of_birth' => $candidateProfile->date_of_birth,
                    'gender' => $candidateProfile->gender,
                    'nationality' => $candidateProfile->nationality,
                    'address' => $candidateProfile->current_address,
                    'permanent_address' => $candidateProfile->permanent_address,
                    'emergency_contact_name' => $candidateProfile->emergency_contact_name,
                    'emergency_contact_phone' => $candidateProfile->emergency_contact_phone,
                ]);
            }

            // Initialize leave balances
            $this->initializeLeaveBalances($candidate->id);

            // Log the conversion
            $this->logConversion($candidate, $application);

            // Send welcome email to new employee
            $this->sendWelcomeEmail($candidate, $application);

            return $candidate->fresh();
        });
    }

    private function generateEmployeeId(User $candidate)
    {
        // Determine prefix based on gender from candidate profile
        $gender = $candidate->candidateProfile?->gender ?? 'other';
        $prefix = ($gender === 'female') ? 'TSF' : 'TSM';
        
        // Find the last employee ID with this prefix
        $lastEmployee = EmployeeProfile::where('employee_id', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastEmployee) {
            // Extract the numeric part after the prefix
            $lastNumber = (int)substr($lastEmployee->employee_id, strlen($prefix));
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
    }

    private function initializeLeaveBalances($userId)
    {
        $leaveTypes = LeaveType::active()->get();
        
        foreach ($leaveTypes as $leaveType) {
            // Leave balances are calculated dynamically based on hire date
            // No need to store static balances
        }
    }

    private function logConversion(User $candidate, JobApplication $application)
    {
        // Log to audit trail
        \App\Models\AuditLog::log(
            auth()->id(),
            'converted',
            'User',
            $candidate->id,
            "Converted candidate {$candidate->name} to employee for position {$application->jobPosition->title}",
            [
                'previous_role' => 'candidate',
                'new_role' => 'employee',
                'job_position' => $application->jobPosition->title,
                'application_id' => $application->id,
            ],
            [
                'role' => 'employee',
                'employee_id' => $candidate->employeeProfile->employee_id,
                'department' => $candidate->employeeProfile->department,
                'position' => $candidate->employeeProfile->position,
                'hire_date' => $candidate->employeeProfile->hire_date,
            ]
        );
    }

    private function sendWelcomeEmail(User $employee, JobApplication $application)
    {
        try {
            Mail::to($employee->email)->send(new \App\Mail\EmployeeWelcome($employee, $application));
        } catch (\Exception $e) {
            // Log email error but don't fail the conversion
            \Log::error('Failed to send welcome email: ' . $e->getMessage());
        }
    }

    public function getConversionStatistics($startDate = null, $endDate = null)
    {
        $query = User::where('role', 'employee')
            ->whereHas('employeeProfile');

        if ($startDate) {
            $query->whereHas('employeeProfile', function($q) use ($startDate) {
                $q->whereDate('hire_date', '>=', $startDate);
            });
        }

        if ($endDate) {
            $query->whereHas('employeeProfile', function($q) use ($endDate) {
                $q->whereDate('hire_date', '<=', $endDate);
            });
        }

        $employees = $query->with('employeeProfile')->get();

        $statistics = [
            'total_conversions' => $employees->count(),
            'by_department' => $employees->groupBy('employeeProfile.department')
                ->map(function($group) {
                    return $group->count();
                }),
            'by_position' => $employees->groupBy('employeeProfile.position')
                ->map(function($group) {
                    return $group->count();
                }),
            'by_month' => $employees->groupBy(function($employee) {
                    return $employee->employeeProfile->hire_date->format('Y-m');
                })
                ->map(function($group) {
                    return $group->count();
                }),
            'average_time_to_convert' => $this->calculateAverageConversionTime(),
        ];

        return $statistics;
    }

    private function calculateAverageConversionTime()
    {
        // Calculate average time from application to conversion
        $conversions = User::where('role', 'employee')
            ->whereHas('employeeProfile')
            ->with(['employeeProfile', 'jobApplications'])
            ->get();

        $totalDays = 0;
        $count = 0;

        foreach ($conversions as $employee) {
            $firstApplication = $employee->jobApplications->sortBy('created_at')->first();
            if ($firstApplication && $employee->employeeProfile->hire_date) {
                $days = $firstApplication->created_at->diffInDays($employee->employeeProfile->hire_date);
                $totalDays += $days;
                $count++;
            }
        }

        return $count > 0 ? round($totalDays / $count, 2) : 0;
    }

    public function validateConversionData(User $candidate, JobApplication $application, $data = [])
    {
        $errors = [];

        // Check if candidate is eligible for conversion
        if ($application->status !== 'selected') {
            $errors[] = 'Candidate must have a selected application to be converted.';
        }

        // Check if candidate is already an employee
        if ($candidate->role === 'employee') {
            $errors[] = 'Candidate is already an employee.';
        }

        // Validate employee ID uniqueness if provided
        if (isset($data['employee_id'])) {
            $existingEmployee = EmployeeProfile::where('employee_id', $data['employee_id'])->first();
            if ($existingEmployee) {
                $errors[] = 'Employee ID already exists.';
            }
        }

        // Validate hire date
        if (isset($data['hire_date'])) {
            $hireDate = \Carbon\Carbon::parse($data['hire_date']);
            if ($hireDate > now()) {
                $errors[] = 'Hire date cannot be in the future.';
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }

    public function getConversionHistory($limit = 50)
    {
        return User::where('role', 'employee')
            ->whereHas('employeeProfile')
            ->with(['employeeProfile', 'jobApplications.jobPosition'])
            ->orderBy('employeeProfile.hire_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($employee) {
                $application = $employee->jobApplications->where('status', 'selected')->first();
                
                return [
                    'employee' => $employee,
                    'employee_profile' => $employee->employeeProfile,
                    'conversion_date' => $employee->employeeProfile->hire_date,
                    'original_application' => $application,
                    'time_to_convert' => $application ? 
                        $application->created_at->diffInDays($employee->employeeProfile->hire_date) : null,
                ];
            });
    }

    public function revertConversion(User $employee)
    {
        return DB::transaction(function () use ($employee) {
            // Check if employee has any attendance records
            if ($employee->attendance()->count() > 0) {
                throw new \Exception('Cannot revert conversion: Employee has attendance records.');
            }

            // Check if employee has any leave requests
            if ($employee->leaveRequests()->count() > 0) {
                throw new \Exception('Cannot revert conversion: Employee has leave requests.');
            }

            // Store employee profile data before deletion
            $employeeProfile = $employee->employeeProfile;
            $employeeProfileData = $employeeProfile ? $employeeProfile->toArray() : null;

            // Delete employee profile
            if ($employeeProfile) {
                $employeeProfile->delete();
            }

            // Change role back to candidate
            $employee->update(['role' => 'candidate']);

            // Log the reversion
            \App\Models\AuditLog::log(
                auth()->id(),
                'reverted',
                'User',
                $employee->id,
                "Reverted employee {$employee->name} back to candidate",
                [
                    'previous_role' => 'employee',
                    'new_role' => 'candidate',
                    'employee_data' => $employeeProfileData,
                ],
                ['role' => 'candidate']
            );

            return $employee->fresh();
        });
    }
}
