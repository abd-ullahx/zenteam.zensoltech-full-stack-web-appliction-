@extends('layouts.employee')

@section('title', 'Progress Report Detail')

@push('styles')
<style>
    .report-hero {
        background: linear-gradient(135deg, #4b1a45 0%, #1e1b4b 100%);
        border-radius: 14px;
        padding: 28px 32px;
        color: white;
        margin-bottom: 28px;
    }

    /* Skill row */
    .skill-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .skill-row:last-child { border-bottom: none; }
    .skill-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .skill-info { flex: 1; min-width: 0; }
    .skill-title { font-weight: 700; color: #1e293b; font-size: 0.92rem; }
    .skill-desc  { font-size: 0.78rem; color: #64748b; }
    .skill-bar-wrap {
        flex: 0 0 180px;
    }
    .skill-bar {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .skill-bar-fill {
        height: 100%;
        border-radius: 4px;
    }
    .skill-badge {
        flex: 0 0 110px;
        text-align: right;
    }

    .mark-4  { background-color: #fee2e2; color: #dc2626; }
    .mark-6  { background-color: #fef9c3; color: #ca8a04; }
    .mark-8  { background-color: #dcfce7; color: #16a34a; }
    .mark-10 { background-color: #dbeafe; color: #2563eb; }

    .fill-4  { background-color: #dc2626; width: 40%;  }
    .fill-6  { background-color: #ca8a04; width: 60%;  }
    .fill-8  { background-color: #16a34a; width: 80%;  }
    .fill-10 { background-color: #2563eb; width: 100%; }

    /* Reviewer comments box */
    .reviewer-comments {
        background: #f8fafc;
        border-left: 4px solid #6366f1;
        border-radius: 6px;
        padding: 16px 20px;
        font-size: 0.93rem;
        color: #334155;
        line-height: 1.7;
    }
</style>
@endpush

@section('content')
<div class="animate__animated animate__fadeIn" style="max-width: 900px; margin: 0 auto;">

    {{-- Back link --}}
    <a href="{{ route('employee.reports.monthly.index') }}"
       class="btn btn-sm btn-outline-secondary rounded-pill mb-3">
        <i class="fa fa-arrow-left me-1"></i> All Reports
    </a>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Hero --}}
    <div class="report-hero d-flex align-items-center gap-4">
        <div>
            <div class="text-white-50 small fw-bold text-uppercase mb-1">Monthly Progress Report</div>
            <h3 class="fw-bold mb-1">
                {{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}
            </h3>
            <div class="text-white-50 small">
                Reviewed by <strong class="text-white">{{ $report->manager->name }}</strong>
                &nbsp;·&nbsp;
                {{ $report->created_at->format('d M Y') }}
            </div>
        </div>
    </div>

    {{-- Skills Breakdown --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3">
                <i class="fa fa-chart-bar me-2"></i> Skills Breakdown
            </h6>

            @php
            $skills = [
                [
                    'label' => 'Reading / Writing / Computation',
                    'desc'  => 'Critical thinking, analysis, and written communication',
                    'mark'  => $report->reading_writing_marks,
                    'icon'  => 'fa-book-open',
                    'color' => '#e0e7ff',
                    'icon_color' => '#4338ca',
                ],
                [
                    'label' => 'Listening & Oral Communication',
                    'desc'  => 'Active listening and clear verbal communication',
                    'mark'  => $report->listening_communication_marks,
                    'icon'  => 'fa-comments',
                    'color' => '#dcfce7',
                    'icon_color' => '#16a34a',
                ],
                [
                    'label' => 'Professional & Career Development',
                    'desc'  => 'Self-motivation and commitment to growth',
                    'mark'  => $report->professional_career_marks,
                    'icon'  => 'fa-briefcase',
                    'color' => '#fef3c7',
                    'icon_color' => '#d97706',
                ],
                [
                    'label' => 'Interpersonal & Teamwork',
                    'desc'  => 'Cooperation and positive interaction with colleagues',
                    'mark'  => $report->interpersonal_teamwork_marks,
                    'icon'  => 'fa-users',
                    'color' => '#fee2e2',
                    'icon_color' => '#dc2626',
                ],
                [
                    'label' => 'Basic Work Habits',
                    'desc'  => 'Punctuality, attendance, and schedule adherence',
                    'mark'  => $report->basic_work_habits_marks,
                    'icon'  => 'fa-clock',
                    'color' => '#f3e8ff',
                    'icon_color' => '#7c3aed',
                ],
            ];
            @endphp

            @foreach($skills as $skill)
            <div class="skill-row">
                <div class="skill-icon" style="background-color: {{ $skill['color'] }}; color: {{ $skill['icon_color'] }};">
                    <i class="fa {{ $skill['icon'] }}"></i>
                </div>
                <div class="skill-info">
                    <div class="skill-title">{{ $skill['label'] }}</div>
                    <div class="skill-desc">{{ $skill['desc'] }}</div>
                </div>
                <div class="skill-bar-wrap d-none d-md-block">
                    <div class="skill-bar">
                        <div class="skill-bar-fill fill-{{ $skill['mark'] }}"></div>
                    </div>
                </div>
                <div class="skill-badge">
                    <span class="badge rounded-pill px-3 py-2 mark-{{ $skill['mark'] }}">
                        {{ \App\Models\MonthlyProgressReport::markLabel($skill['mark']) }}
                        <small>({{ $skill['mark'] }}/10)</small>
                    </span>
                </div>
            </div>
            @endforeach

        </div>
    </div>

    {{-- Reviewer Comments --}}
    @if($report->feedback)
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3">
                <i class="fa fa-message me-2"></i> Reviewer Comments
            </h6>
            <div class="reviewer-comments">
                {!! nl2br(e($report->feedback)) !!}
            </div>
            <div class="mt-3 text-muted small">
                — <strong>{{ $report->manager->name }}</strong>, {{ $report->created_at->format('d M Y') }}
            </div>
        </div>
    </div>
    @endif

    {{-- Complaint & Resolution Section --}}
    @if($report->complaint)
        <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 border-danger">
            <div class="card-body p-4">
                <h6 class="fw-bold text-uppercase text-danger small mb-3">
                    <i class="fa fa-exclamation-circle me-2"></i> Your Complaint / Dispute
                </h6>
                <div class="p-3 bg-light rounded-3 mb-3" style="color: #334155;">
                    {{ $report->complaint }}
                    <div class="text-muted small mt-2">Filed on: {{ \Carbon\Carbon::parse($report->complained_at)->format('d M Y, h:i A') }}</div>
                </div>

                @if($report->hr_response)
                    <hr>
                    <h6 class="fw-bold text-uppercase text-success small mb-3 mt-3">
                        <i class="fa fa-reply me-2"></i> HR Resolution & Response
                    </h6>
                    <div class="p-3 bg-success bg-opacity-10 rounded-3 border-start border-4 border-success small" style="color: #0f5132; border-color: #badbcc !important;">
                        {{ $report->hr_response }}
                        <div class="text-muted small mt-2">Responded on: {{ \Carbon\Carbon::parse($report->hr_responded_at)->format('d M Y, h:i A') }}</div>
                    </div>
                @else
                    <div class="text-muted small mt-3"><i class="fa fa-spinner fa-spin me-2"></i> Under review by HR. Awaiting response...</div>
                @endif
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark small mb-2">
                    Unhappy with this Evaluation?
                </h6>
                <p class="text-secondary small mb-3">If you believe there has been an error or you wish to dispute the marks or feedback given by your manager, you can file a complaint/dispute which will be reviewed directly by HR.</p>
                
                <button class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold shadow-sm" type="button" data-bs-toggle="collapse" data-bs-target="#complaintFormCollapse" aria-expanded="false" aria-controls="complaintFormCollapse">
                    <i class="fas fa-file-invoice me-2"></i>File a Complaint
                </button>

                <div class="collapse mt-3" id="complaintFormCollapse">
                    <form action="{{ route('employee.reports.monthly.complain', $report->id) }}" method="POST" class="border rounded-3 p-3 bg-light">
                        @csrf
                        <div class="mb-3">
                            <label for="complaint" class="form-label fw-bold text-dark small">Provide your reasons and detailed explanation <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="complaint" id="complaint" rows="4" placeholder="Explain why you are filing a complaint..." required maxlength="1000"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-danger btn-sm rounded-pill px-4 fw-bold shadow-sm">Submit Complaint to HR</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection