@extends('layouts.employee')

@section('title', 'Monthly Progress Report')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Progress Report</h1>
            <p class="text-secondary small mb-0">Monthly performance analysis and professional growth tracking.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <div class="dropdown">
                <button class="btn btn-outline-primary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                    <i class="far fa-calendar-alt text-primary"></i>
                    <span>January 2024</span>
                    <i class="fas fa-chevron-down small opacity-50 ms-2"></i>
                </button>
                <ul class="dropdown-menu border-0 shadow-lg rounded-4 mt-2 p-2">
                    <li><a class="dropdown-item rounded-3 py-2 fw-medium active" href="#">January 2024</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 fw-medium" href="#">December 2023</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 fw-medium" href="#">November 2023</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item rounded-3 py-2 fw-medium text-secondary" href="#">Archives...</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Report Summary Card -->
        <div class="col-lg-7 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="card border-0 shadow-sm rounded-5 overflow-hidden h-100 bg-white">
                <div class="card-body p-4 p-xl-5">
                    <div class="d-flex align-items-center gap-4 mb-5">
                        <div class="rounded-4 d-flex align-items-center justify-content-center shadow-sm" style="width: 72px; height: 72px; background: rgba(79, 70, 229, 0.1); color: #4F46E5;">
                            <i class="fas fa-chart-bar fs-2"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-dark mb-1">Report Summary</h4>
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-bold">Period: Jan 2024</span>
                        </div>
                    </div>
                    
                    <div class="row g-4">
                        <div class="col-sm-4">
                            <div class="p-3 rounded-4 bg-light bg-opacity-50 border text-center hover-lift transition-all">
                                <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-2">Completed</h6>
                                <div class="h3 fw-bold text-dark mb-0">23</div>
                                <div class="text-success extra-small fw-bold mt-1"><i class="fas fa-caret-up me-1"></i>12%</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-4 bg-light bg-opacity-50 border text-center hover-lift transition-all">
                                <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-2">Ongoing</h6>
                                <div class="h3 fw-bold text-warning mb-0">05</div>
                                <div class="text-warning extra-small fw-bold mt-1">Stable</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-10 text-center hover-lift transition-all shadow-sm">
                                <h6 class="text-primary extra-small fw-bold text-uppercase tracking-wider mb-2">Rating</h6>
                                <div class="h3 fw-bold text-primary mb-0">A+</div>
                                <div class="text-primary extra-small fw-bold mt-1">Excellent</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-top">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="text-secondary small fw-bold">Overall Completion Rate</span>
                            <span class="text-primary fw-bold">92%</span>
                        </div>
                        <div class="progress rounded-pill" style="height: 10px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 92%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviewer Comments Card -->
        <div class="col-lg-5 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
            <div class="card border-0 shadow-sm rounded-5 h-100 bg-white">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4 px-2">Manager's Feedback</h5>
                    
                    <div class="p-4 rounded-4 bg-light border-0 position-relative mb-4" style="background: linear-gradient(135deg, rgba(243, 244, 246, 0.5) 0%, rgba(229, 231, 235, 0.5) 100%);">
                        <div class="quote-icon position-absolute opacity-10" style="top: 10px; left: 10px; font-size: 3rem;">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p class="text-secondary small lh-lg mb-4 position-relative z-1" style="font-style: italic;">
                            "Outstanding performance this month. You've demonstrated exceptional technical skills and leadership qualities. Your contribution to the core infrastructure migration project was invaluable. The attention to detail in your code reviews has significantly improved team standards. Keep up the excellent work!"
                        </p>
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=4F46E5&color=fff" class="rounded-circle shadow-sm" width="40" height="40" alt="Sarah Johnson">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Sarah Johnson</h6>
                                <small class="text-secondary extra-small fw-bold text-uppercase">Project Manager • Feb 05, 2024</small>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-success border-0 rounded-4 d-flex align-items-center gap-3 py-3 mb-0">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 32px; height: 32px; flex-shrink: 0;">
                            <i class="fas fa-award small"></i>
                        </div>
                        <div>
                            <h6 class="alert-heading fw-bold small mb-0 text-success">Key Achievement Recognized</h6>
                            <p class="text-success small mb-0 opacity-75">Infrastructure Migration Success</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Deliverables Card -->
    <div class="card border-0 shadow-sm rounded-5 bg-white animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
        <div class="card-body p-4 p-xl-5">
            <h5 class="fw-bold text-dark mb-5 border-bottom pb-3">Key Deliverables & Milestones</h5>
            
            <div class="timeline-modern">
                <div class="deliverable-item d-flex gap-4 mb-4 position-relative">
                    <div class="timeline-marker bg-success shadow-sm rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; z-index: 1;">
                        <i class="fas fa-check small"></i>
                    </div>
                    <div class="p-4 rounded-4 bg-light border-0 w-100 hover-lift transition-all">
                        <h6 class="fw-bold text-dark mb-2">Database Migration</h6>
                        <p class="text-secondary small mb-0">Completed full database migration for the employee records system with zero downtime and 100% data integrity verified.</p>
                    </div>
                </div>

                <div class="deliverable-item d-flex gap-4 mb-4 position-relative">
                    <div class="timeline-marker bg-success shadow-sm rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; z-index: 1;">
                        <i class="fas fa-check small"></i>
                    </div>
                    <div class="p-4 rounded-4 bg-light border-0 w-100 hover-lift transition-all">
                        <h6 class="fw-bold text-dark mb-2">MFA Authentication Module</h6>
                        <p class="text-secondary small mb-0">Successfully implemented multi-factor authentication across all panels, increasing system security by 60%.</p>
                    </div>
                </div>

                <div class="deliverable-item d-flex gap-4 mb-4 position-relative">
                    <div class="timeline-marker bg-primary shadow-sm rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; z-index: 1;">
                        <i class="fas fa-sync fa-spin small"></i>
                    </div>
                    <div class="p-4 rounded-4 bg-light border-0 w-100 hover-lift transition-all border-start border-primary border-4">
                        <h6 class="fw-bold text-dark mb-2">Peer Mentorship Program</h6>
                        <p class="text-secondary small mb-0">Actively mentoring 2 junior developers on React best practices and design patterns. Bi-weekly sessions ongoing.</p>
                    </div>
                </div>

                <div class="deliverable-item d-flex gap-4 mb-0 position-relative">
                    <div class="timeline-marker bg-success shadow-sm rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 32px; height: 32px; z-index: 1;">
                        <i class="fas fa-bug small"></i>
                    </div>
                    <div class="p-4 rounded-4 bg-light border-0 w-100 hover-lift transition-all">
                        <h6 class="fw-bold text-dark mb-2">Bug Resolution Campaign</h6>
                        <p class="text-secondary small mb-0">Resolved 23 critical and high-priority bugs in the production environment during the monthly maintenance window.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Actions -->
    <div class="d-flex justify-content-end mt-4 mb-5 gap-3 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
        <button class="btn btn-light rounded-pill px-4 border fw-bold shadow-sm hover-lift bg-white">
            <i class="fas fa-download me-2"></i> Download PDF
        </button>
        <button class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift">
            <i class="far fa-eye me-2"></i> View Full Details
        </button>
    </div>
</div>
@endsection

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    .timeline-modern::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: rgba(0,0,0,0.05);
        margin-left: 16px;
    }
    .deliverable-item { position: relative; }
</style>
