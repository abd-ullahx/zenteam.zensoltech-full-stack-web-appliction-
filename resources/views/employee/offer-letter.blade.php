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
                    <h1 class="h3 fw-semibold mb-1">
                        @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                            Interview Scheduled
                        @else
                            Offer Letter
                        @endif
                    </h1>
                    <p class="text-secondary mb-0">
                        @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                            Your interview has been scheduled. Offer letter will be sent after interview.
                        @else
                            Review and respond to your job offer
                        @endif
                    </p>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="offer-header d-flex align-items-center gap-3" style="background: linear-gradient(135deg, #317764 0%, #23428E 100%);">
                        <div class="offer-icon">
                            <i class="fas fa-file-signature"></i>
                        </div>
                        <div>
                            @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                                <h2 class="h5 fw-semibold mb-1">Interview Scheduled</h2>
                                <p class="mb-0 small opacity-75">{{ $application->jobPosition->title ?? 'Position' }} - {{ $application->jobPosition->department ?? 'Department' }}</p>
                            @else
                                <h2 class="h5 fw-semibold mb-1">Job Offer Letter</h2>
                                <p class="mb-0 small opacity-75">{{ $application->jobPosition->title ?? 'Position' }} - {{ $application->jobPosition->department ?? 'Department' }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="card-body p-4">
                        @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                            {{-- Show Interview Details --}}
                            <div class="alert alert-info d-flex gap-3 mb-4">
                                <i class="fas fa-calendar-check text-info mt-1"></i>
                                <div>
                                    <h6 class="alert-heading fw-semibold mb-1">Interview Scheduled</h6>
                                    <p class="small mb-0">Congratulations! Your interview has been scheduled. Please attend the interview at the scheduled time. An official offer letter will be sent to you after the interview process is completed.</p>
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="position-box rounded-3 p-3 h-100">
                                        <h5 class="fw-semibold mb-3">Interview Details</h5>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Position:</span>
                                            <span class="fw-medium">{{ $application->jobPosition->title ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Department:</span>
                                            <span class="fw-medium">{{ $application->jobPosition->department ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Date:</span>
                                            <span class="fw-medium">{{ $interview->scheduled_at->format('F j, Y') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-secondary">Time:</span>
                                            <span class="fw-medium">{{ $interview->scheduled_at->format('g:i A') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="compensation-box rounded-3 p-3 h-100">
                                        <h5 class="fw-semibold mb-3">Interview Information</h5>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Type:</span>
                                            <span class="fw-medium">{{ ucfirst($interview->interview_type) }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Duration:</span>
                                            <span class="fw-medium">{{ $interview->duration }} minutes</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Location:</span>
                                            <span class="fw-medium">{{ $interview->location }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-secondary">Interviewer:</span>
                                            <span class="fw-medium">{{ $interview->interviewer_name }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($interview->feedback)
                            <div class="mb-4">
                                <h5 class="fw-semibold mb-2">Additional Notes</h5>
                                <p class="text-secondary mb-0">{{ $interview->feedback }}</p>
                            </div>
                            @endif

                            <div class="alert alert-warning border-warning d-flex gap-3 mb-4">
                                <i class="fas fa-clock text-warning mt-1"></i>
                                <div>
                                    <h6 class="alert-heading fw-semibold mb-1">What's Next?</h6>
                                    <p class="small mb-0">Please attend your interview as scheduled. After the interview, HR will review your application and send you an official offer letter if you are selected. You will receive a notification when the offer letter is ready.</p>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 justify-content-center">
                                <a href="{{ route('employee.view-tracking') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Back to Application Status
                                </a>
                            </div>
                        @else
                            {{-- Show Offer Letter --}}
                            @php
                                $offerSentAt = $application->offer_sent_at;
                                $expiryDate = $offerSentAt ? $offerSentAt->copy()->addDays(5) : now()->addDays(5);
                                $remainingDays = now()->diffInDays($expiryDate, false);
                                $isExpired = $remainingDays < 0;
                            @endphp

                            <p class="text-secondary small mb-4">Date Issued: {{ $offerSentAt ? $offerSentAt->format('F j, Y') : now()->format('F j, Y') }}</p>

                            <p class="mb-3">Dear {{ Auth::user()->name }},</p>

                            <div class="mb-4">
                                <p class="text-secondary mb-3">Congratulations! On behalf of <strong>ZenTeams</strong>, we are delighted to extend this formal offer of employment to you for the position of <strong>{{ $application->jobPosition->title ?? 'Position' }}</strong> within the {{ $application->jobPosition->department ?? 'Department' }} department.</p>
                                
                                <p class="text-secondary mb-3">Following a thorough evaluation of your application, qualifications, and interview performance, our selection committee has determined that your skills, experience, and professional background align exceptionally well with the requirements of this role. We are confident that your contribution will significantly strengthen our team and support our mission to deliver excellence in public service.</p>
                                
                                <p class="text-secondary mb-0">This appointment reflects our commitment to attracting talented individuals who demonstrate both expertise and dedication. We look forward to welcoming you to our organization and working together toward achieving our shared goals.</p>
                            </div>

                            @php
                                // Get offer details from application
                                $offer = $application->offer ?? null;
                                $salary = $offer ? $offer->formatted_salary : 'PKR 200,000/month';
                            @endphp

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="position-box rounded-3 p-3 h-100">
                                        <h5 class="fw-semibold mb-3">Position Details</h5>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Position:</span>
                                            <span class="fw-medium">{{ $application->jobPosition->title ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Department:</span>
                                            <span class="fw-medium">{{ $application->jobPosition->department ?? 'N/A' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Job Type:</span>
                                            <span class="fw-medium">Full-time</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2 small">
                                            <span class="text-secondary">Location:</span>
                                            <span class="fw-medium">{{ $application->jobPosition->location ?? 'Not specified' }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between small">
                                            <span class="text-secondary">Salary:</span>
                                            <span class="fw-bold text-primary">{{ $salary }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-semibold mb-2">Employment Terms</h5>
                                <p class="text-secondary mb-2">Your employment will commence on <strong>{{ $offer?->join_date?->format('F j, Y') ?? 'April 1, 2026' }}</strong>. This position offers a competitive compensation package as outlined above, along with comprehensive employee benefits including health coverage, retirement plans, and professional growth opportunities.</p>
                                <p class="text-secondary mb-0">Please note that this offer is contingent upon the successful completion of all required documentation and verification processes as per ZenTeams employment regulations.</p>
                            </div>

                            @if($isExpired)
                                <div class="alert alert-danger border-danger d-flex gap-3 mb-4">
                                    <i class="fas fa-exclamation-triangle text-danger mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading fw-semibold mb-1">Offer Expired</h6>
                                        <p class="small mb-0">This offer expired on <strong>{{ $expiryDate->format('F j, Y') }}</strong>. You did not respond within the 5-day validity period. Your application has been rejected.</p>
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-info border-info d-flex gap-3 mb-4">
                                    <i class="fas fa-info-circle text-info mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading fw-semibold mb-1">Response Required</h6>
                                        <p class="small mb-0">We kindly request that you review this offer thoroughly and provide your response by <strong>{{ $expiryDate->format('F j, Y') }}</strong>. You have <strong>{{ ceil($remainingDays) }} days</strong> remaining to accept or decline this position. Should you have any questions regarding the terms of employment, please do not hesitate to contact our HR department for clarification.</p>
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex flex-wrap gap-2 justify-content-center">
                                @if(!$isExpired)
                                    <button id="downloadOfferBtn" class="btn btn-outline-secondary">
                                        <i class="fas fa-download me-2"></i> Download Full Offer
                                    </button>
                                    <button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#declineModal">
                                        <i class="fas fa-times me-2"></i> Decline Offer
                                    </button>
                                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#acceptModal">
                                        <i class="fas fa-check me-2"></i> Accept Offer
                                    </button>
                                @else
                                    <a href="{{ route('employee.view-tracking') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-arrow-left me-2"></i> Back to Application Status
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    @if(!isset($interview) || in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
    <!-- Accept Modal -->
    <div class="modal fade" id="acceptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('employee.accept-offer', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-center">
                        <div class="mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #D1FAE5;">
                                <i class="fas fa-check text-success fs-3"></i>
                            </div>
                        </div>
                        <h5 class="fw-semibold mb-2">Accept Job Offer?</h5>
                        <p class="text-secondary small mb-4">By accepting this offer, you agree to join as {{ $application->jobPosition->title ?? 'Position' }}. Your role will be converted to employee.</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check me-2"></i>Confirm Acceptance
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Decline Modal -->
    <div class="modal fade" id="declineModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <form action="{{ route('employee.reject-offer', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 text-center">
                        <div class="mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #FEE2E2;">
                                <i class="fas fa-times text-danger fs-3"></i>
                            </div>
                        </div>
                        <h5 class="fw-semibold mb-2">Decline Job Offer?</h5>
                        <p class="text-secondary small mb-3">Are you sure you want to decline this job offer? You will remain a candidate and can apply for other positions.</p>
                        <div class="mb-3 text-start">
                            <label class="form-label small text-secondary">Reason for Declining (Optional)</label>
                            <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Please provide a reason for declining this offer..."></textarea>
                        </div>
                        <div class="d-flex gap-2 justify-content-center">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-times me-2"></i>Confirm Decline
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @if(!isset($interview) || in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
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
                    console.error('Download error:', error);
                    showToast('Error downloading offer letter. Please try again.', 'error');
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        });
    </script>
    @endif
    @if(session('download_offer_letter') && (!isset($interview) || in_array($application->status, ['offer_sent', 'offer_accepted', 'hired'])))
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
