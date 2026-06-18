<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Evaluate Monthly Progress - ZenTeams</title>
    <style>
        .report-header {
            background: linear-gradient(135deg, #4b1a45 0%, #1e1b4b 100%);
            border-radius: 12px;
            padding: 24px;
            color: white;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }
        .form-section-title {
            color: #dc2626;
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .skill-description {
            background-color: #f8fafc;
            border-left: 4px solid #3b82f6;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 0.95rem;
            color: #334155;
        }
        .rating-card {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            height: 100%;
        }
        .rating-card:hover {
            border-color: #94a3b8;
            background-color: #f8fafc;
        }
        .rating-input:checked + .rating-card {
            border-color: #3b82f6;
            background-color: #eff6ff;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.1);
        }
        .rating-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 4px;
        }
        .rating-desc {
            font-size: 0.8rem;
            color: #64748b;
        }
        .tasks-scroll-box {
            max-height: 350px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background-color: #f8fafc;
            padding: 12px;
        }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid max-w-5xl mx-auto" style="max-width: 1000px;">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="mb-4">
                        <a href="{{ route('manager.reports.progress') }}" class="btn btn-outline-secondary btn-sm rounded-pill fw-bold">
                            <i class="fa fa-arrow-left me-2"></i>Back to Monthly Evaluation
                        </a>
                    </div>

                    <!-- Evaluation Hero -->
                    <div class="report-header d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <span class="badge bg-warning bg-opacity-20 text-warning mb-2 px-3 py-1.5 rounded-pill fw-bold">Pending Evaluation</span>
                            <h4 class="fw-bold mb-1">Evaluate Monthly Progress</h4>
                            <p class="mb-0 text-white-50">Employee: <strong>{{ $report->employee->name }}</strong> &nbsp;|&nbsp; Month: <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}</strong></p>
                        </div>
                        <div class="d-none d-md-block">
                            <i class="fas fa-file-invoice-dollar fa-3x text-white-50 opacity-25"></i>
                        </div>
                    </div>

                    <!-- Submitted Daily Tasks Section for Review -->
                    <div class="mb-5">
                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-tasks me-2 text-primary"></i>Review Employee's Work Progress</h5>
                        <p class="small text-secondary mb-3">Below are all the daily tasks submitted by {{ $report->employee->name }} during this month. Review them to decide their scores.</p>
                        <div class="tasks-scroll-box">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm small bg-white align-middle mb-0">
                                    <thead class="bg-light text-muted">
                                        <tr>
                                            <th class="p-2">Date</th>
                                            <th class="p-2">Task</th>
                                            <th class="p-2">Description</th>
                                            <th class="p-2">Challenges</th>
                                            <th class="p-2">Feedback Given</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tasks as $t)
                                            <tr>
                                                <td class="p-2 text-muted" style="white-space: nowrap;">{{ \Carbon\Carbon::parse($t->date)->format('M d, Y') }}</td>
                                                <td class="p-2 fw-bold text-dark">{{ $t->title }}</td>
                                                <td class="p-2">{{ $t->description }}</td>
                                                <td class="p-2 text-danger">{{ $t->challenges }}</td>
                                                <td class="p-2">
                                                    @if($t->manager_comment)
                                                        @if($t->is_liked)
                                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded"><i class="fas fa-thumbs-up me-1"></i> Liked</span>
                                                        @else
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded text-wrap">{{ $t->manager_comment }}</span>
                                                        @endif
                                                    @else
                                                        <span class="text-muted italic">—</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center p-4 text-muted">No daily tasks recorded for this month.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('manager.reports.progress.evaluate.store', $report->id) }}" method="POST" id="evaluateReportForm">
                        @csrf
                        
                        <!-- Skill 1 -->
                        <div class="mb-5 border-bottom pb-4">
                            <h5 class="form-section-title">Reading / Writing / Computation Skills <span class="text-danger">*</span></h5>
                            <div class="skill-description">
                                Applies critical thinking skills to analyze and sort out issues.
                            </div>
                            <div class="row g-3">
                                @foreach([['val'=>4, 'title'=>'Below Average', 'desc'=>'Never demonstrates this ability'], ['val'=>6, 'title'=>'Average', 'desc'=>'Seldom demonstrates this ability'], ['val'=>8, 'title'=>'Good', 'desc'=>'Usually demonstrates this ability'], ['val'=>10, 'title'=>'Exceptional', 'desc'=>'Always demonstrates this ability']] as $rating)
                                <div class="col-6 col-md-3">
                                    <input type="radio" name="reading_writing_marks" value="{{ $rating['val'] }}" id="rw_{{ $rating['val'] }}" class="d-none rating-input" required>
                                    <label for="rw_{{ $rating['val'] }}" class="rating-card d-block w-100 m-0">
                                        <div class="rating-title">{{ $rating['title'] }}</div>
                                        <div class="rating-desc">{{ $rating['desc'] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Skill 2 -->
                        <div class="mb-5 border-bottom pb-4">
                            <h5 class="form-section-title">Listening & Oral Communication Skills <span class="text-danger">*</span></h5>
                            <div class="skill-description">
                                Listens actively and communicates clearly in verbal interactions.
                            </div>
                            <div class="row g-3">
                                @foreach([['val'=>4, 'title'=>'Below Average', 'desc'=>'Never demonstrates this ability'], ['val'=>6, 'title'=>'Average', 'desc'=>'Seldom demonstrates this ability'], ['val'=>8, 'title'=>'Good', 'desc'=>'Usually demonstrates this ability'], ['val'=>10, 'title'=>'Exceptional', 'desc'=>'Always demonstrates this ability']] as $rating)
                                <div class="col-6 col-md-3">
                                    <input type="radio" name="listening_communication_marks" value="{{ $rating['val'] }}" id="lc_{{ $rating['val'] }}" class="d-none rating-input" required>
                                    <label for="lc_{{ $rating['val'] }}" class="rating-card d-block w-100 m-0">
                                        <div class="rating-title">{{ $rating['title'] }}</div>
                                        <div class="rating-desc">{{ $rating['desc'] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Skill 3 -->
                        <div class="mb-5 border-bottom pb-4">
                            <h5 class="form-section-title">Professional & Career Development Skills <span class="text-danger">*</span></h5>
                            <div class="skill-description">
                                Self-motivation, professionalism, and commitment to growth.
                            </div>
                            <div class="row g-3">
                                @foreach([['val'=>4, 'title'=>'Below Average', 'desc'=>'Never demonstrates this ability'], ['val'=>6, 'title'=>'Average', 'desc'=>'Seldom demonstrates this ability'], ['val'=>8, 'title'=>'Good', 'desc'=>'Usually demonstrates this ability'], ['val'=>10, 'title'=>'Exceptional', 'desc'=>'Always demonstrates this ability']] as $rating)
                                <div class="col-6 col-md-3">
                                    <input type="radio" name="professional_career_marks" value="{{ $rating['val'] }}" id="pc_{{ $rating['val'] }}" class="d-none rating-input" required>
                                    <label for="pc_{{ $rating['val'] }}" class="rating-card d-block w-100 m-0">
                                        <div class="rating-title">{{ $rating['title'] }}</div>
                                        <div class="rating-desc">{{ $rating['desc'] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Skill 4 -->
                        <div class="mb-5 border-bottom pb-4">
                            <h5 class="form-section-title">Interpersonal & Teamwork Skills <span class="text-danger">*</span></h5>
                            <div class="skill-description">
                                Cooperative behavior and positive interaction with colleagues.
                            </div>
                            <div class="row g-3">
                                @foreach([['val'=>4, 'title'=>'Below Average', 'desc'=>'Never demonstrates this ability'], ['val'=>6, 'title'=>'Average', 'desc'=>'Seldom demonstrates this ability'], ['val'=>8, 'title'=>'Good', 'desc'=>'Usually demonstrates this ability'], ['val'=>10, 'title'=>'Exceptional', 'desc'=>'Always demonstrates this ability']] as $rating)
                                <div class="col-6 col-md-3">
                                    <input type="radio" name="interpersonal_teamwork_marks" value="{{ $rating['val'] }}" id="it_{{ $rating['val'] }}" class="d-none rating-input" required>
                                    <label for="it_{{ $rating['val'] }}" class="rating-card d-block w-100 m-0">
                                        <div class="rating-title">{{ $rating['title'] }}</div>
                                        <div class="rating-desc">{{ $rating['desc'] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Skill 5 -->
                        <div class="mb-5 border-bottom pb-4">
                            <h5 class="form-section-title">Basic Work Habits <span class="text-danger">*</span></h5>
                            <div class="skill-description">
                                Punctuality, attendance, and adherence to schedules.
                            </div>
                            <div class="row g-3">
                                @foreach([['val'=>4, 'title'=>'Below Average', 'desc'=>'Never demonstrates this ability'], ['val'=>6, 'title'=>'Average', 'desc'=>'Seldom demonstrates this ability'], ['val'=>8, 'title'=>'Good', 'desc'=>'Usually demonstrates this ability'], ['val'=>10, 'title'=>'Exceptional', 'desc'=>'Always demonstrates this ability']] as $rating)
                                <div class="col-6 col-md-3">
                                    <input type="radio" name="basic_work_habits_marks" value="{{ $rating['val'] }}" id="bwh_{{ $rating['val'] }}" class="d-none rating-input" required>
                                    <label for="bwh_{{ $rating['val'] }}" class="rating-card d-block w-100 m-0">
                                        <div class="rating-title">{{ $rating['title'] }}</div>
                                        <div class="rating-desc">{{ $rating['desc'] }}</div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Feedback Section -->
                        <div class="mb-5">
                            <h5 class="form-section-title">Manager Feedback (Reviewer Comments)</h5>
                            <textarea name="feedback" class="form-control" rows="4" placeholder="Provide marks reasoning, overall performance feedback, and improvement guidelines..."></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill shadow-sm">Submit Evaluation</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
