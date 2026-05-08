@extends('layouts.employee')

@section('title', 'Offer Letter')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">
                @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                    Interview Details
                @else
                    Employment Offer
                @endif
            </h1>
            <p class="text-secondary small mb-0">
                @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
                    Review your scheduled interview and preparation guide.
                @else
                    Carefully review your official employment offer and terms.
                @endif
            </p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Dashboard
            </a>
        </div>
    </div>

    @if(isset($interview) && !in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
        <!-- Interview View -->
        <div class="card border-0 shadow-sm rounded-5 overflow-hidden bg-white mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="card-header bg-primary bg-opacity-10 border-0 p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary text-white shadow-sm">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold text-dark mb-0">Scheduled Interview</h5>
                        <p class="text-primary small fw-bold mb-0">{{ $application->jobPosition->title ?? 'Position' }}</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4 p-xl-5">
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-light border h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-info-circle text-primary me-2"></i>Session Details</h6>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-dashed">
                                <span class="text-secondary small">Type:</span>
                                <span class="fw-bold text-dark small text-capitalize">{{ $interview->interview_type }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-dashed">
                                <span class="text-secondary small">Duration:</span>
                                <span class="fw-bold text-dark small">{{ $interview->duration }} Minutes</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary small">Interviewer:</span>
                                <span class="fw-bold text-dark small">{{ $interview->interviewer_name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-10 h-100">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-clock text-primary me-2"></i>Time & Location</h6>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-dashed border-primary border-opacity-25">
                                <span class="text-secondary small">Date:</span>
                                <span class="fw-bold text-dark small">{{ $interview->scheduled_at->format('M d, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-dashed border-primary border-opacity-25">
                                <span class="text-secondary small">Time:</span>
                                <span class="fw-bold text-dark small">{{ $interview->scheduled_at->format('h:i A') }}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-secondary small">Link/Venue:</span>
                                <span class="fw-bold text-primary small">{{ $interview->location }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($interview->feedback)
                <div class="mb-5">
                    <h6 class="fw-bold text-dark mb-3">Preparation Notes</h6>
                    <div class="p-4 rounded-4 bg-light border-start border-4 border-primary">
                        <p class="text-secondary mb-0 small line-height-relaxed">{{ $interview->feedback }}</p>
                    </div>
                </div>
                @endif

                <div class="alert alert-info border-0 rounded-4 p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon bg-info text-white shadow-none">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">What's Next?</h6>
                        <p class="text-info small mb-0 opacity-75">Please be punctual. After the interview, your status will be updated, and a formal offer letter will be generated if you're selected.</p>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('employee.view-tracking') }}" class="btn btn-outline-secondary rounded-pill px-5 fw-bold hover-lift">
                        View Application Status
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Offer Letter View -->
        @php
            $offerSentAt = $application->offer_sent_at;
            $expiryDate = $offerSentAt ? $offerSentAt->copy()->addDays(5) : now()->addDays(5);
            $remainingDays = now()->diffInDays($expiryDate, false);
            $isExpired = $remainingDays < 0;
            $offer = $application->offer ?? null;
            $salary = $offer ? $offer->formatted_salary : 'PKR 200,000/month';
        @endphp

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Document Card -->
                <div class="card border-0 shadow-sm rounded-5 overflow-hidden bg-white mb-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
                    <div class="card-body p-4 p-xl-5 position-relative">
                        <!-- Watermark -->
                        <div class="position-absolute top-50 start-50 translate-middle opacity-05 pointer-events-none" style="z-index: 0;">
                            <img src="{{ asset('images/logo-icon.png') }}" width="400" alt="">
                        </div>

                        <div class="position-relative" style="z-index: 1;">
                            <div class="d-flex justify-content-between align-items-start mb-5 pb-4 border-bottom">
                                <div>
                                    <h4 class="fw-bold text-dark mb-1">OFFER OF EMPLOYMENT</h4>
                                    <p class="text-secondary small mb-0">Ref: ZT-OFF-{{ $application->id }}-{{ date('Y') }}</p>
                                </div>
                                <div class="text-end">
                                    <p class="text-secondary small mb-0 fw-bold">Date Issued</p>
                                    <p class="text-dark fw-bold mb-0">{{ $offerSentAt ? $offerSentAt->format('F j, Y') : now()->format('F j, Y') }}</p>
                                </div>
                            </div>

                            <div class="mb-5">
                                <h6 class="fw-bold text-dark mb-3">Dear {{ Auth::user()->name }},</h6>
                                <p class="text-secondary line-height-relaxed mb-4">
                                    We are pleased to offer you the position of <strong>{{ $application->jobPosition->title ?? 'Position' }}</strong> with <strong>ZenTeams</strong>. 
                                    Your application and performance during the selection process impressed our team, and we believe your skills will be a valuable asset to our organization.
                                </p>
                                <p class="text-secondary line-height-relaxed mb-4">
                                    This offer is contingent upon your acceptance of the terms and conditions outlined below and the successful completion of our onboarding verification process.
                                </p>
                            </div>

                            <div class="row g-4 mb-5">
                                <div class="col-md-6">
                                    <div class="p-4 rounded-4 bg-light border">
                                        <h6 class="fw-bold text-dark mb-3">Position Summary</h6>
                                        <ul class="list-unstyled mb-0">
                                            <li class="d-flex justify-content-between mb-2 small">
                                                <span class="text-secondary">Department:</span>
                                                <span class="fw-bold text-dark">{{ $application->jobPosition->department ?? 'N/A' }}</span>
                                            </li>
                                            <li class="d-flex justify-content-between mb-2 small">
                                                <span class="text-secondary">Reporting To:</span>
                                                <span class="fw-bold text-dark">Hiring Manager</span>
                                            </li>
                                            <li class="d-flex justify-content-between small">
                                                <span class="text-secondary">Employment:</span>
                                                <span class="fw-bold text-dark">Full-Time</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-4 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-10">
                                        <h6 class="fw-bold text-dark mb-3">Compensation</h6>
                                        <ul class="list-unstyled mb-0">
                                            <li class="d-flex justify-content-between mb-2 small">
                                                <span class="text-secondary">Monthly Base:</span>
                                                <span class="fw-bold text-primary">{{ $salary }}</span>
                                            </li>
                                            <li class="d-flex justify-content-between mb-2 small">
                                                <span class="text-secondary">Joining Date:</span>
                                                <span class="fw-bold text-dark">{{ $offer?->join_date?->format('M d, Y') ?? 'TBD' }}</span>
                                            </li>
                                            <li class="d-flex justify-content-between small">
                                                <span class="text-secondary">Benefits:</span>
                                                <span class="fw-bold text-dark">Standard Plan</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-5">
                                <h6 class="fw-bold text-dark mb-3">Terms of Employment</h6>
                                <p class="text-secondary small line-height-relaxed mb-3">
                                    1. <strong>Probation:</strong> You will be on a probationary period of 3 months from the date of joining.
                                </p>
                                <p class="text-secondary small line-height-relaxed mb-3">
                                    2. <strong>Confidentiality:</strong> You agree to maintain strict confidentiality regarding all company data and trade secrets.
                                </p>
                                <p class="text-secondary small line-height-relaxed">
                                    3. <strong>Working Hours:</strong> Standard working hours are 9:00 AM to 6:00 PM, Monday through Friday.
                                </p>
                            </div>

                            <div class="d-flex align-items-center gap-4 mt-5 pt-4 border-top">
                                <div class="text-center">
                                    <div class="mb-2" style="height: 60px;">
                                        <p class="font-signature h4 text-primary opacity-50 mb-0">ZenTeams HR</p>
                                    </div>
                                    <p class="text-dark fw-bold small mb-0">Authorized Signature</p>
                                    <p class="text-secondary extra-small mb-0">ZenTeams Recruitment Panel</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Action Sidebar -->
                <div class="card border-0 shadow-sm rounded-5 bg-white mb-4 sticky-top animate__animated animate__fadeInRight" style="top: 2rem; animation-delay: 0.2s">
                    <div class="card-body p-4">
                        @if($isExpired)
                            <div class="text-center mb-4">
                                <div class="stat-icon bg-danger text-white mx-auto mb-3 shadow-sm">
                                    <i class="fas fa-calendar-times"></i>
                                </div>
                                <h5 class="fw-bold text-danger">Offer Expired</h5>
                                <p class="text-secondary small">This offer reached its validity limit on {{ $expiryDate->format('M d, Y') }}.</p>
                            </div>
                            <a href="{{ route('employee.view-tracking') }}" class="btn btn-outline-secondary w-100 rounded-pill fw-bold py-2">
                                <i class="fas fa-arrow-left me-2"></i> Application Tracking
                            </a>
                        @else
                            <div class="text-center mb-4">
                                <div class="stat-icon bg-warning text-white mx-auto mb-3 shadow-sm">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <h5 class="fw-bold text-dark">Decision Pending</h5>
                                <p class="text-secondary small mb-1">Response required by</p>
                                <p class="fw-bold text-primary mb-0">{{ $expiryDate->format('F j, Y') }}</p>
                                <span class="badge rounded-pill bg-light text-primary border px-3 py-2 mt-2">
                                    {{ ceil($remainingDays) }} Days Remaining
                                </span>
                            </div>

                            <div class="d-grid gap-2">
                                <button id="downloadOfferBtn" class="btn btn-outline-primary rounded-pill fw-bold py-2 hover-lift shadow-sm">
                                    <i class="fas fa-download me-2"></i> Download PDF
                                </button>
                                <button class="btn btn-success rounded-pill fw-bold py-2 hover-lift shadow-sm mt-2" data-bs-toggle="modal" data-bs-target="#acceptModal">
                                    <i class="fas fa-check-circle me-2"></i> Accept Offer
                                </button>
                                <button class="btn btn-outline-danger border-0 rounded-pill fw-bold py-2 mt-2" data-bs-toggle="modal" data-bs-target="#declineModal">
                                    Decline Position
                                </button>
                            </div>

                            <div class="mt-4 pt-4 border-top">
                                <h6 class="fw-bold text-dark small mb-3">Need Assistance?</h6>
                                <p class="text-secondary extra-small mb-0">
                                    If you have any questions regarding the salary breakdown or contract terms, please contact our support team.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modals -->
@if(!isset($interview) || in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
    <!-- Accept Modal -->
    <div class="modal fade" id="acceptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-5">
                <form action="{{ route('employee.accept-offer', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 p-xl-5 text-center">
                        <div class="stat-icon bg-success text-white mx-auto mb-4 shadow-sm" style="width: 70px; height: 70px;">
                            <i class="fas fa-check fs-2"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Welcome to the Team!</h4>
                        <p class="text-secondary mb-4">By clicking confirm, you officially accept the offer for <strong>{{ $application->jobPosition->title ?? 'Position' }}</strong>. Your status will be updated to Employee immediately.</p>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill py-3 fw-bold shadow-sm hover-lift">
                                Confirm & Accept Offer
                            </button>
                            <button type="button" class="btn btn-light rounded-pill py-2 fw-bold" data-bs-dismiss="modal">
                                Review Again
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
            <div class="modal-content border-0 shadow-lg rounded-5">
                <form action="{{ route('employee.reject-offer', $application->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4 p-xl-5 text-center">
                        <div class="stat-icon bg-danger text-white mx-auto mb-4 shadow-sm" style="width: 70px; height: 70px;">
                            <i class="fas fa-times fs-2"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">Decline Offer?</h4>
                        <p class="text-secondary small mb-4">We are sorry to hear you won't be joining us. This action cannot be undone. Please let us know if there was a specific reason.</p>
                        
                        <div class="text-start mb-4">
                            <label class="form-label fw-bold small text-secondary">Feedback (Optional)</label>
                            <textarea name="rejection_reason" class="form-control rounded-4 shadow-none border-light-subtle" rows="3" placeholder="I found another opportunity..."></textarea>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-danger rounded-pill py-3 fw-bold shadow-sm hover-lift">
                                Confirm Decline
                            </button>
                            <button type="button" class="btn btn-light rounded-pill py-2 fw-bold" data-bs-dismiss="modal">
                                Keep Considering
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
@if(!isset($interview) || in_array($application->status, ['offer_sent', 'offer_accepted', 'hired']))
<script>
    document.getElementById('downloadOfferBtn')?.addEventListener('click', function() {
        const btn = this;
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
        btn.disabled = true;

        fetch('{{ route('employee.offer-letter.download') }}')
            .then(response => {
                if (!response.ok) throw new Error('Download failed');
                return response.blob();
            })
            .then(blob => {
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = 'ZenTeams_Offer_{{ Auth::user()->name }}.pdf';
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(url);
            })
            .catch(() => alert('Could not download the file. Please try again.'))
            .finally(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
            });
    });

    // Handle auto-download if session exists
    @if(session('download_offer_letter'))
        window.addEventListener('load', () => {
            setTimeout(() => document.getElementById('downloadOfferBtn')?.click(), 1000);
        });
    @endif
</script>
@endif
<script>
    if (typeof window.notificationContext !== 'undefined') {
        window.notificationContext = { type: 'job_application', id: null, active: true };
    }
</script>
@endpush

<style>
    .opacity-05 { opacity: 0.05; }
    .pointer-events-none { pointer-events: none; }
    .line-height-relaxed { line-height: 1.8; }
    .extra-small { font-size: 0.75rem; }
    .font-signature { font-family: 'Brush Script MT', cursive; }
    .border-dashed { border-style: dashed !important; }
    .stat-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
</style>
