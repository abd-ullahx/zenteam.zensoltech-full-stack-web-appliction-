<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Progress Report | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">Monthly Progress Report</h1>
            </div>

            <!-- Month Selector -->
            <div class="mb-4">
                <div class="d-flex align-items-center gap-3">
                    <label class="fw-semibold text-secondary">Select Month:</label>
                    <div class="dropdown">
                        <button class="btn btn-light border rounded-3 px-3 py-2 d-flex align-items-center gap-5" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="background: white; min-width: 200px;">
                            <span>January 2024</span>
                            <i class="fas fa-chevron-down ms-auto text-secondary" style="font-size: 0.75rem;"></i>
                        </button>
                        <ul class="dropdown-menu border-0 shadow rounded-3 mt-1" style="min-width: 200px;">
                            <li><a class="dropdown-item py-2" href="#">January 2024</a></li>
                            <li><a class="dropdown-item py-2" href="#">December 2023</a></li>
                            <li><a class="dropdown-item py-2" href="#">November 2023</a></li>
                            <li><a class="dropdown-item py-2" href="#">October 2023</a></li>
                            <li><a class="dropdown-item py-2" href="#">September 2023</a></li>
                            <li><a class="dropdown-item py-2" href="#">August 2023</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Report Summary and Reviewer Comments -->
            <div class="row g-4 mb-4">
                <!-- Report Summary -->
                <div class="col-lg-7">
                    <div class="card border-0 rounded-4 p-4 h-100" style="background: #F3F0FF;">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #A855F7;">
                                <i class="fas fa-file-alt text-white fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0">Report Summary</h5>
                                <small class="text-secondary">January 2024</small>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-column gap-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Tasks Completed:</small>
                                <span class="fw-bold fs-6">23</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">In Progress:</small>
                                <span class="fw-bold fs-6" style="color: #F59E0B;">5</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Overall Rating:</small>
                                <span class="fw-bold fs-6" style="color: #10B981;">Excellent</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reviewer Comments -->
                <div class="col-lg-5">
                    <div class="card border-0 rounded-4 p-4 h-100" style="background: #FAFAFA;">
                        <h6 class="fw-semibold mb-3">Reviewer Comments</h6>
                        <div class="p-3 rounded-3" style="background: #ECFDF5; border: 1px solid #D1FAE5;">
                            <p class="text-secondary mb-3" style="font-size: 0.9rem;">"Outstanding performance this month. John has demonstrated exceptional technical skills and leadership qualities. His contribution to the database migration project was invaluable. Keep up the excellent work!"</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-secondary">Reviewed by: Sarah Johnson</small>
                                <small class="text-secondary">Feb 5, 2024</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Deliverables -->
            <div class="card border rounded-4 p-4 mb-4" style="background: #FAFAFA; border-color: #E5E7EB;">
                <h6 class="fw-semibold mb-3">Key Deliverables</h6>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; background: #10B981; color: white; font-size: 0.75rem;">1</span>
                        <span>Completed database migration for employee records system</span>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; background: #10B981; color: white; font-size: 0.75rem;">2</span>
                        <span>Implemented new authentication module with multi-factor authentication</span>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; background: #10B981; color: white; font-size: 0.75rem;">3</span>
                        <span>Conducted code review for 15+ pull requests</span>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; background: #10B981; color: white; font-size: 0.75rem;">4</span>
                        <span>Mentored 2 junior developers on React best practices</span>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 24px; height: 24px; background: #10B981; color: white; font-size: 0.75rem;">5</span>
                        <span>Fixed 23 critical bugs in the production environment</span>
                    </div>
                </div>
            </div>

            <!-- View Full Report Button -->
            <div class="d-flex justify-content-end">
                <button class="btn btn-primary">
                    <i class="far fa-eye me-2"></i>View Full Report
                </button>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
