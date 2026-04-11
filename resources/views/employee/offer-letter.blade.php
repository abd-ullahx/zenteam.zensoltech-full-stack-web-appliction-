<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Offer Letter | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
            <div class="container-fluid" style="max-width: 900px;">
                <!-- Flash Messages -->
                @include('employee.partials.flash-messages')

                <div class="mb-4">
                    <h1 class="h3 fw-semibold mb-1">Offer Letter</h1>
                    <p class="text-secondary mb-0">Review and respond to your job offer</p>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="offer-header d-flex align-items-center gap-3" style="background: linear-gradient(135deg, #317764 0%, #23428E 100%);">
                        <div class="offer-icon">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div>
                            <h2 class="h5 fw-semibold mb-1">Job Offer Letter</h2>
                            <p class="mb-0 small opacity-75">Government of Pakistan - IT Department</p>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <p class="text-secondary small mb-4">Date Issued: March 1, 2026</p>

                        <p class="mb-3">Dear {{ Auth::user()->name }},</p>

                        <p class="text-secondary mb-4">We are pleased to offer you the position of <strong>Senior Software Engineer</strong> at the Information Technology Department, Government of Pakistan. We were impressed with your qualifications and believe you will be a valuable addition to our team.</p>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="position-box rounded-3 p-3 h-100">
                                    <h5 class="fw-semibold mb-3">Position Details</h5>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Position:</span>
                                        <span class="fw-medium">Senior Software Engineer</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Department:</span>
                                        <span class="fw-medium">IT Department</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Job Type:</span>
                                        <span class="fw-medium">Full-time</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-secondary">Location:</span>
                                        <span class="fw-medium">Islamabad, Pakistan</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="compensation-box rounded-3 p-3 h-100">
                                    <h5 class="fw-semibold mb-3">Compensation Package</h5>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Base Salary:</span>
                                        <span class="fw-medium">PKR 200,000/month</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Annual Bonus:</span>
                                        <span class="fw-medium">2 months salary</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2 small">
                                        <span class="text-secondary">Health Insurance:</span>
                                        <span class="fw-medium">Family Coverage</span>
                                    </div>
                                    <div class="d-flex justify-content-between small">
                                        <span class="text-secondary">Annual Leave:</span>
                                        <span class="fw-medium">25 days</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold mb-2">Key Benefits</h5>
                            <ul class="text-secondary mb-0 ps-3">
                                <li>Comprehensive health insurance for employee and family</li>
                                <li>Provident fund and gratuity benefits</li>
                                <li>Professional development and training opportunities</li>
                                <li>Work-life balance with flexible working hours</li>
                                <li>Transportation and meal allowances</li>
                            </ul>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold mb-2">Start Date</h5>
                            <p class="text-secondary mb-0">Your employment will commence on <strong>April 1, 2026</strong>.</p>
                        </div>

                        <div class="alert alert-warning border-warning d-flex gap-3 mb-4">
                            <i class="fas fa-exclamation-circle text-warning mt-1"></i>
                            <div>
                                <h6 class="alert-heading fw-semibold mb-1">Action Required</h6>
                                <p class="small mb-0">Please review this offer carefully and respond by <strong>March 31, 2026</strong>. You may accept or decline this offer using the buttons below.</p>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <button id="downloadOfferBtn" class="btn btn-outline-secondary">
                                <i class="fas fa-download me-2"></i> Download Full Offer
                            </button>
                            <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#declineModal">
                                <i class="fas fa-times me-2"></i> Decline Offer
                            </button>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#acceptModal">
                                <i class="fas fa-check me-2"></i> Accept Offer
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Accept Modal -->
    <div class="modal fade" id="acceptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #D1FAE5;">
                            <i class="fas fa-check text-success fs-3"></i>
                        </div>
                    </div>
                    <h5 class="fw-semibold mb-2">Accept Job Offer?</h5>
                    <p class="text-secondary small mb-4">By accepting this offer, you agree to join as Senior Software Engineer starting April 1, 2026.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success">Confirm Acceptance</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Decline Modal -->
    <div class="modal fade" id="declineModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #FEE2E2;">
                            <i class="fas fa-times text-danger fs-3"></i>
                        </div>
                    </div>
                    <h5 class="fw-semibold mb-2">Decline Job Offer?</h5>
                    <p class="text-secondary small mb-3">Are you sure you want to decline this job offer? This action cannot be undone.</p>
                    <div class="mb-3">
                        <label class="form-label small text-secondary text-start d-block">Reason for Declining (Optional)</label>
                        <textarea class="form-control form-control-sm" rows="3" placeholder="Please provide a reason for declining this offer..."></textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger">Confirm Decline</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('downloadOfferBtn').addEventListener('click', function() {
            const btn = this;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Generating PDF...';
            btn.disabled = true;

            fetch('{{ route('employee.offer-letter.download') }}')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to download offer letter');
                    }
                    return response.blob();
                })
                .then(blob => {
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'Offer_Letter_{{ Auth::user()->name }}_' + new Date().toISOString().split('T')[0] + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);
                })
                .catch(error => {
                    alert('Error downloading offer letter. Please try again.');
                    console.error('Download error:', error);
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        });
    </script>
    @if(session('download_offer_letter'))
    <script>
        // Auto-trigger PDF download after offer acceptance
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                document.getElementById('downloadOfferBtn').click();
            }, 1000); // Small delay to let page load
        });
    </script>
    @endif
    <script>
        // Set notification context - marks job/offer notifications as read automatically when viewing offer letter
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'job_application', id: null, active: true };
        }
    </script>
    @stack('scripts')
</body>
</html>
