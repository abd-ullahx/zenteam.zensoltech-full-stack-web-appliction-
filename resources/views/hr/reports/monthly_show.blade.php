@extends('layouts.hr')

@section('title', 'Monthly Progress Report Detail')

@section('content')
<div class="container-fluid p-4" style="max-width: 900px;">
    
    <div class="mb-4">
        @if(Auth::user()->role === 'hr')
            <a href="{{ route('hr.reports.monthly.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="fa fa-arrow-left me-2"></i>Back to Reports
            </a>
        @else
            <a href="{{ route('manager.reports.progress') }}" class="btn btn-outline-secondary btn-sm rounded-pill">
                <i class="fa fa-arrow-left me-2"></i>Back to Reports
            </a>
        @endif
    </div>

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

    <!-- Hero -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 text-white" style="background: linear-gradient(135deg, #4b1a45 0%, #1e1b4b 100%);">
        <div class="card-body p-4 p-md-5 d-flex align-items-center gap-4">

            <div>
                <div class="text-white-50 small fw-bold text-uppercase mb-1">Monthly Progress Report</div>
                <h3 class="fw-bold mb-1">
                    {{ $report->employee->name }} - {{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}
                </h3>
                <div class="text-white-50 small">
                    Evaluated by <strong class="text-white">{{ $report->manager->name }}</strong> on {{ $report->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Skills Breakdown -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3">
                <i class="fa fa-chart-bar me-2"></i> Skills Breakdown
            </h6>

            @php
            $skills = [
                ['label' => 'Reading / Writing / Computation', 'mark' => $report->reading_writing_marks, 'icon' => 'fa-book-open', 'color' => '#e0e7ff', 'icon_color' => '#4338ca'],
                ['label' => 'Listening & Oral Communication', 'mark' => $report->listening_communication_marks, 'icon' => 'fa-comments', 'color' => '#dcfce7', 'icon_color' => '#16a34a'],
                ['label' => 'Professional & Career Development', 'mark' => $report->professional_career_marks, 'icon' => 'fa-briefcase', 'color' => '#fef3c7', 'icon_color' => '#d97706'],
                ['label' => 'Interpersonal & Teamwork', 'mark' => $report->interpersonal_teamwork_marks, 'icon' => 'fa-users', 'color' => '#fee2e2', 'icon_color' => '#dc2626'],
                ['label' => 'Basic Work Habits', 'mark' => $report->basic_work_habits_marks, 'icon' => 'fa-clock', 'color' => '#f3e8ff', 'icon_color' => '#7c3aed'],
            ];
            @endphp

            <div class="d-flex flex-column gap-3">
                @foreach($skills as $skill)
                <div class="d-flex align-items-center gap-3 p-3 border rounded-3 bg-light">
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: {{ $skill['color'] }}; color: {{ $skill['icon_color'] }}; font-size: 1.2rem;">
                        <i class="fa {{ $skill['icon'] }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-bold">{{ $skill['label'] }}</h6>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 6px;">
                                @php
                                    $bgClass = 'bg-primary';
                                    if($skill['mark'] <= 4) $bgClass = 'bg-danger';
                                    elseif($skill['mark'] <= 6) $bgClass = 'bg-warning';
                                    elseif($skill['mark'] <= 8) $bgClass = 'bg-success';
                                @endphp
                                <div class="progress-bar {{ $bgClass }}" style="width: {{ $skill['mark'] * 10 }}%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="text-end" style="min-width: 120px;">
                        <span class="badge rounded-pill px-3 py-2 bg-white text-dark border shadow-sm">
                            {{ \App\Models\MonthlyProgressReport::markLabel($skill['mark']) }} ({{ $skill['mark'] }})
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Manager Feedback -->
    @if($report->feedback)
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3">
                <i class="fa fa-comment-dots me-2"></i> Manager Feedback
            </h6>
            <div class="p-3 bg-light rounded-3 border-start border-4 border-primary" style="font-size: 0.95rem; color: #334155;">
                {!! nl2br(e($report->feedback)) !!}
            </div>
        </div>
    </div>
    @endif

    {{-- Complaint & HR Response Section --}}
    @if($report->complaint)
    <div class="card border-0 shadow-sm rounded-4 mt-4 border-start border-4 border-danger animate__animated animate__fadeIn">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-danger small mb-3">
                <i class="fa fa-exclamation-circle me-2"></i> Employee Dispute / Complaint
            </h6>
            <div class="p-3 bg-light rounded-3 mb-4" style="font-size: 0.95rem; color: #334155;">
                {{ $report->complaint }}
                <div class="text-muted small mt-2">Filed on: {{ \Carbon\Carbon::parse($report->complained_at)->format('d M Y, h:i A') }}</div>
            </div>

            @if($report->hr_response)
                <h6 class="fw-bold text-uppercase text-success small mb-3">
                    <i class="fa fa-reply me-2"></i> HR Response & Resolution
                </h6>
                <div class="p-3 bg-success bg-opacity-10 rounded-3 border-start border-4 border-success small" style="color: #0f5132; border-color: #badbcc !important;">
                    {{ $report->hr_response }}
                    <div class="text-muted small mt-2">Responded on: {{ \Carbon\Carbon::parse($report->hr_responded_at)->format('d M Y, h:i A') }}</div>
                </div>
            @else
                @if(Auth::user()->role === 'hr')
                    <hr class="my-4">
                    <h6 class="fw-bold text-dark small mb-3">Respond to Employee Dispute</h6>
                    <form action="{{ route('hr.reports.monthly.respond', $report->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="hr_response" class="form-label fw-bold text-secondary small">Provide final resolution notes <span class="text-danger">*</span></label>
                            <textarea name="hr_response" id="hr_response" class="form-control" rows="4" placeholder="Type resolution details and response to employee..." required maxlength="1000"></textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm">Submit Resolution</button>
                        </div>
                    </form>
                @else
                    <div class="text-muted small italic"><i class="fa fa-clock me-1"></i> Awaiting HR's response and resolution...</div>
                @endif
            @endif
        </div>
    </div>
    @endif

</div>
@endsection
