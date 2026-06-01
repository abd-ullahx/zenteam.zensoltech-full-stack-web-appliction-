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
    <div class="card border-0 shadow-sm rounded-4">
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

</div>
@endsection