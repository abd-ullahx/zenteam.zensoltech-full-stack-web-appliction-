<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\JobPosition;
use App\Models\JobApplication;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class JobPostingController extends Controller
{
    /**
     * Display job postings list
     */
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->get('search', ''),
            'status' => $request->get('status', 'all'),
            'department' => $request->get('department', 'all'),
            'employment_type' => $request->get('employment_type', 'all'),
        ];

        $query = JobPosition::with(['postedBy', 'applications'])
            ->withCount(['applications', 'applications as pending_applications_count' => function ($q) {
                $q->where('status', 'submitted');
            }]);

        // Apply filters
        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('location', 'like', '%' . $filters['search'] . '%');
            });
        }

        if ($filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if ($filters['department'] !== 'all') {
            $query->where('department', $filters['department']);
        }

        if ($filters['employment_type'] !== 'all') {
            $query->where('employment_type', $filters['employment_type']);
        }

        $jobPostings = $query->orderBy('created_at', 'desc')->paginate(10);

        // Get statistics
        $stats = $this->getJobPostingStats();

        // Get filter options - use departments from the departments table
        $departments = Department::pluck('department_name')->toArray();
        if (empty($departments)) {
            $departments = ['Engineering', 'Product', 'Design', 'Marketing', 'Sales', 'HR', 'Finance', 'Operations'];
        }
        
        $employmentTypes = [
            'full_time' => 'Full Time',
            'part_time' => 'Part Time',
            'contract' => 'Contract',
            'internship' => 'Internship'
        ];
        $statuses = [
            'open' => 'Open',
            'closed' => 'Closed',
            'on_hold' => 'On Hold'
        ];

        return view('hr.job-postings', compact(
            'jobPostings',
            'stats',
            'filters',
            'departments',
            'employmentTypes',
            'statuses'
        ));
    }

    /**
     * Get job posting statistics
     */
    private function getJobPostingStats()
    {
        return Cache::remember('job_posting_stats', 300, function () {
            return [
                'total' => JobPosition::count(),
                'open' => JobPosition::where('status', 'open')->count(),
                'closed' => JobPosition::where('status', 'closed')->count(),
                'on_hold' => JobPosition::where('status', 'on_hold')->count(),
                'total_applications' => JobApplication::count(),
                'pending_applications' => JobApplication::where('status', 'submitted')->count(),
            ];
        });
    }

    /**
     * Store a new job posting
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'department' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'salary_range' => 'nullable|string|max:100',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'status' => 'required|in:open,closed,on_hold',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $jobPosition = JobPosition::create([
                'title' => $request->title,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'department' => $request->department,
                'location' => $request->location,
                'salary' => $request->salary,
                'employment_type' => $request->employment_type,
                'status' => $request->status,
                'posted_by' => Auth::id(),
            ]);

            // Clear cache
            Cache::forget('job_posting_stats');
            Cache::forget('hr_dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Job posting created successfully!',
                'data' => $jobPosition->load(['postedBy', 'applications'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create job posting: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get job posting details for edit
     */
    public function edit($id)
    {
        try {
            $jobPosting = JobPosition::with(['postedBy', 'applications'])
                ->withCount('applications')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $jobPosting
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Job posting not found'
            ], 404);
        }
    }

    /**
     * Update a job posting
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'department' => 'required|string|max:100',
            'location' => 'required|string|max:100',
            'salary_range' => 'nullable|string|max:100',
            'employment_type' => 'required|in:full_time,part_time,contract,internship',
            'status' => 'required|in:open,closed,on_hold',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $jobPosition = JobPosition::findOrFail($id);
            
            $jobPosition->update([
                'title' => $request->title,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'department' => $request->department,
                'location' => $request->location,
                'salary' => $request->salary,
                'employment_type' => $request->employment_type,
                'status' => $request->status,
            ]);

            // Clear cache
            Cache::forget('job_posting_stats');
            Cache::forget('hr_dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Job posting updated successfully!',
                'data' => $jobPosition->fresh(['postedBy', 'applications'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update job posting: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a job posting
     */
    public function destroy($id)
    {
        try {
            $jobPosition = JobPosition::findOrFail($id);
            
            // Check if job has applications
            $applicationCount = $jobPosition->applications()->count();
            if ($applicationCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete job posting with ' . $applicationCount . ' application(s). Please close it instead.'
                ], 422);
            }

            $jobPosition->delete();

            // Clear cache
            Cache::forget('job_posting_stats');
            Cache::forget('hr_dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Job posting deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete job posting: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle job status (open/closed/on_hold)
     */
    public function toggleStatus($id)
    {
        try {
            $jobPosition = JobPosition::findOrFail($id);
            
            $newStatus = match($jobPosition->status) {
                'open' => 'closed',
                'closed' => 'open',
                'on_hold' => 'open',
                default => 'open'
            };

            $jobPosition->update(['status' => $newStatus]);

            // Clear cache
            Cache::forget('job_posting_stats');
            Cache::forget('hr_dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Job status updated to ' . ucfirst($newStatus) . '!',
                'status' => $newStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get job applications for a specific job
     */
    public function getApplications($id)
    {
        try {
            $jobPosition = JobPosition::findOrFail($id);
            
            $applications = JobApplication::with('user')
                ->where('job_position_id', $id)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'job' => $jobPosition,
                    'applications' => $applications,
                    'statistics' => $jobPosition->getApplicationStatistics()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to load applications: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Duplicate a job posting
     */
    public function duplicate($id)
    {
        try {
            $originalJob = JobPosition::findOrFail($id);
            
            $newJob = JobPosition::create([
                'title' => $originalJob->title . ' (Copy)',
                'description' => $originalJob->description,
                'requirements' => $originalJob->requirements,
                'department' => $originalJob->department,
                'location' => $originalJob->location,
                'salary' => $originalJob->salary,
                'employment_type' => $originalJob->employment_type,
                'status' => 'open',
                'posted_by' => Auth::id(),
            ]);

            // Clear cache
            Cache::forget('job_posting_stats');
            Cache::forget('hr_dashboard_stats');

            return response()->json([
                'success' => true,
                'message' => 'Job posting duplicated successfully!',
                'data' => $newJob->load(['postedBy', 'applications'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate job posting: ' . $e->getMessage()
            ], 500);
        }
    }
}
