<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Monthly Evaluations - ZenTeams</title>
    <style>
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
        .transition-all { transition: all 0.3s ease; }

        /* ---- Filter Search Styles ---- */
        .filter-search-wrapper { position: relative; }
        .filter-search-input {
            padding-left: 38px;
            border-radius: 0.5rem;
            border: 1.5px solid #dee2e6;
            height: 42px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .filter-search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
            outline: none;
        }
        .filter-search-icon {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }
        .emp-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0; right: 0;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.10);
            max-height: 240px;
            overflow-y: auto;
            z-index: 1050;
            display: none;
        }
        .emp-dropdown.show { display: block; }
        .emp-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 13px;
            cursor: pointer;
            transition: background 0.15s;
            border-bottom: 1px solid #f1f5f9;
        }
        .emp-item:last-child { border-bottom: none; }
        .emp-item:hover { background: #eff6ff; }
        .emp-avatar-sm {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #3b82f6; font-size: 0.82rem;
            flex-shrink: 0; overflow: hidden;
        }
        .emp-avatar-sm img { width: 100%; height: 100%; object-fit: cover; }
        .emp-name-sm { font-weight: 600; font-size: 0.88rem; color: #1e293b; }
        .emp-email-sm { font-size: 0.75rem; color: #64748b; }
        .emp-id-badge-sm {
            margin-left: auto;
            background: #eff6ff; color: #3b82f6;
            border-radius: 999px; font-size: 0.7rem; font-weight: 700;
            padding: 1px 8px; white-space: nowrap;
        }
        .emp-no-results { padding: 14px; text-align: center; color: #94a3b8; font-size: 0.88rem; }

        /* Selected chip */
        .selected-chip {
            display: flex; align-items: center; gap: 8px;
            padding: 6px 12px;
            background: #eff6ff; border: 1.5px solid #3b82f6;
            border-radius: 0.5rem;
        }
        .chip-clear-btn {
            background: none; border: none; color: #64748b;
            font-size: 1rem; cursor: pointer; padding: 0 3px; line-height: 1;
        }
        .chip-clear-btn:hover { color: #dc2626; }

        /* Score badge colors based on value */
        .score-exceptional { background: #d1fae5; color: #065f46; }
        .score-good        { background: #dbeafe; color: #1e40af; }
        .score-average     { background: #fef3c7; color: #92400e; }
        .score-below       { background: #fee2e2; color: #991b1b; }

        /* Empty state */
        .empty-state-box {
            border: 2px dashed #e2e8f0;
            border-radius: 1rem;
            padding: 60px 20px;
            text-align: center;
            color: #94a3b8;
        }
        .empty-state-icon {
            width: 72px; height: 72px;
            background: #f1f5f9;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
    <div class="container-fluid">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-1">Monthly Evaluations</h3>
                <p class="text-secondary small mb-0">Evaluate employee monthly reports and view evaluation history.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('manager.tasks.index') }}" class="btn btn-outline-primary fw-bold rounded-pill px-3 hover-lift">
                    <i class="fas fa-tasks me-2"></i>Daily Tasks
                </a>
            </div>
        </div>

        {{-- ==================== PENDING EVALUATIONS SECTION ==================== --}}
        @if($pendingReports->count() > 0)
        <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-5 border-warning animate__animated animate__fadeIn">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10" style="width:48px; height:48px;">
                        <i class="fas fa-star-half-alt text-warning fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">
                            <span class="badge bg-danger rounded-pill me-2">{{ $pendingReports->count() }}</span>
                            Employee Report{{ $pendingReports->count() > 1 ? 's' : '' }} Awaiting Your Evaluation
                        </h5>
                        <p class="text-muted small mb-0">These employees submitted their monthly reports. Review their daily tasks and assign scores.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 bg-white rounded-3 overflow-hidden">
                        <thead class="bg-warning bg-opacity-10 text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">Employee</th>
                                <th>Report Month</th>
                                <th>Daily Tasks Count</th>
                                <th>Submitted On</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingReports as $p_report)
                            @php
                                [$py, $pm] = explode('-', $p_report->report_month);
                                $taskCount = \App\Models\DailyTask::where('user_id', $p_report->employee_id)
                                    ->whereYear('date', $py)->whereMonth('date', $pm)->count();
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="emp-avatar-sm" style="width:36px;height:36px;">
                                            @if($p_report->employee && $p_report->employee->profile_photo)
                                                <img src="{{ $p_report->employee->profile_photo_url }}" alt="Profile">
                                            @else
                                                {{ substr($p_report->employee->name ?? '?', 0, 1) }}
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold small">{{ $p_report->employee->name ?? 'Unknown' }}</div>
                                            <div class="text-muted" style="font-size:0.72rem">{{ $p_report->employee->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $p_report->report_month)->format('F Y') }}</td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 rounded-pill px-3">
                                        <i class="fas fa-tasks me-1"></i> {{ $taskCount }} task{{ $taskCount != 1 ? 's' : '' }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $p_report->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-1">
                                        ⏳ Awaiting Evaluation
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('manager.reports.progress.evaluate', $p_report->id) }}" class="btn btn-sm btn-warning fw-bold rounded-pill px-3 shadow-sm hover-lift text-dark">
                                        <i class="fas fa-star-half-alt me-1"></i> Evaluate Now
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4 d-flex align-items-center gap-2">
            <i class="fas fa-check-double fa-lg"></i>
            <div><strong>All caught up!</strong> No monthly reports are currently awaiting your evaluation.</div>
        </div>
        @endif

        {{-- ==================== EVALUATION HISTORY ==================== --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h5 class="fw-bold text-dark mb-4"><i class="fas fa-history me-2 text-primary"></i>Evaluation History</h5>

                {{-- Filter Card --}}
                <form method="GET" action="{{ route('manager.reports.progress') }}" id="filterForm" class="mb-4">
                    {{-- Hidden employee_id submitted with form --}}
                    <input type="hidden" name="employee_id" id="filterEmployeeId" value="{{ request('employee_id') }}">

                    <div class="row g-3 align-items-end">
                        {{-- Employee Search --}}
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-uppercase text-secondary mb-1">Search Employee</label>

                            @if($selectedEmployee)
                            {{-- Show chip if employee already selected --}}
                            <div class="selected-chip" id="filterSelectedChip">
                                <div class="emp-avatar-sm">
                                    @if($selectedEmployee->profile_photo)
                                        <img src="{{ $selectedEmployee->profile_photo_url }}" alt="{{ $selectedEmployee->name }}">
                                    @else
                                        {{ substr($selectedEmployee->name, 0, 1) }}
                                    @endif
                                </div>
                                <div>
                                    <div class="emp-name-sm">{{ $selectedEmployee->name }}</div>
                                    <div class="emp-email-sm">{{ $selectedEmployee->email }} · {{ $selectedEmployee->employeeProfile ? $selectedEmployee->employeeProfile->employee_id : 'ID #'.$selectedEmployee->id }}</div>
                                </div>
                                <button type="button" class="chip-clear-btn ms-auto" id="filterClearEmployee" title="Clear">&times;</button>
                            </div>
                            <div class="filter-search-wrapper d-none" id="filterSearchWrapper">
                            @else
                            <div class="filter-search-wrapper" id="filterSearchWrapper">
                            @endif
                                <span class="filter-search-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                </span>
                                <input
                                    type="text"
                                    id="filterSearchInput"
                                    class="form-control filter-search-input"
                                    placeholder="Type name, ID or email..."
                                    autocomplete="off"
                                    value=""
                                >
                                <div class="emp-dropdown" id="filterDropdown"></div>
                            </div>
                        </div>

                        {{-- Month Picker --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary mb-1">Report Month</label>
                            <input
                                type="month"
                                name="report_month"
                                class="form-control"
                                style="height:42px; border-radius:0.5rem; border: 1.5px solid #dee2e6;"
                                value="{{ request('report_month') }}"
                            >
                        </div>

                        {{-- Buttons --}}
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary rounded-3 flex-grow-1 fw-bold shadow-sm" style="height:42px;">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                            <a href="{{ route('manager.reports.progress') }}" class="btn btn-light border rounded-3 fw-bold shadow-sm" style="height:42px; min-width:42px;" title="Reset">
                                <i class="fas fa-undo"></i>
                            </a>
                        </div>
                    </div>
                </form>

                {{-- Results --}}
                @if(!$filtersApplied)
                {{-- Default empty state --}}
                <div class="empty-state-box">
                    <div class="empty-state-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    </div>
                    <h5 class="fw-bold text-muted">Search to view past evaluations</h5>
                    <p class="text-muted small">Select an employee, a month, or both above and click <strong>Search</strong>.</p>
                </div>

                @else
                {{-- Results Table --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4">Employee</th>
                                <th>Report Month</th>
                                <th>Avg Score</th>
                                <th>Reading / Writing</th>
                                <th>Listening</th>
                                <th>Professional</th>
                                <th>Interpersonal</th>
                                <th>Work Habits</th>
                                <th>Submitted On</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $report)
                            @php
                                $avg = round($report->total_marks / 5, 1);
                                $scoreClass = $avg >= 9 ? 'score-exceptional' : ($avg >= 7 ? 'score-good' : ($avg >= 5 ? 'score-average' : 'score-below'));
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="emp-avatar-sm" style="width:36px;height:36px;">
                                            @if($report->employee && $report->employee->profile_photo)
                                                <img src="{{ $report->employee->profile_photo_url }}" alt="Profile">
                                            @else
                                                {{ substr($report->employee->name ?? '?', 0, 1) }}
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold small">{{ $report->employee->name ?? 'Unknown' }}</div>
                                            <div class="text-muted" style="font-size:0.72rem">{{ $report->employee->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small fw-semibold">{{ \Carbon\Carbon::createFromFormat('Y-m', $report->report_month)->format('F Y') }}</td>
                                <td>
                                    <span class="badge {{ $scoreClass }} px-3 py-2 rounded-pill fw-bold" style="font-size:0.82rem">
                                        {{ $avg }} / 10
                                    </span>
                                </td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->reading_writing_marks }}/10</span></td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->listening_communication_marks }}/10</span></td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->professional_career_marks }}/10</span></td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->interpersonal_teamwork_marks }}/10</span></td>
                                <td><span class="badge bg-light text-dark border rounded-pill px-2">{{ $report->basic_work_habits_marks }}/10</span></td>
                                <td class="small text-muted">{{ $report->created_at->format('M d, Y') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('manager.reports.progress.show', $report->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                        View
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-file-alt fa-3x mb-3 opacity-25"></i>
                                    <h5>No evaluations found.</h5>
                                    <p class="small">No records match the selected filters.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(method_exists($reports, 'hasPages') && $reports->hasPages())
                <div class="border-top pt-3 mt-3">
                    {{ $reports->appends(request()->query())->links() }}
                </div>
                @endif
                @endif
            </div>
        </div>

    </div>{{-- container-fluid --}}
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        const searchInput  = document.getElementById('filterSearchInput');
        const dropdown     = document.getElementById('filterDropdown');
        const hiddenInput  = document.getElementById('filterEmployeeId');
        const searchWrapper= document.getElementById('filterSearchWrapper');
        const clearBtn     = document.getElementById('filterClearEmployee');
        const chipEl       = document.getElementById('filterSelectedChip');
        const searchUrl    = '{{ route("manager.reports.progress.search") }}';
        let debounceTimer;

        if (!searchInput) return; // already has a chip selected, search wrapper is hidden

        function showDropdown(results) {
            if (!results.length) {
                dropdown.innerHTML = '<div class="emp-no-results">No employees found</div>';
                dropdown.classList.add('show');
                return;
            }
            dropdown.innerHTML = results.map(emp => {
                const initials = emp.name.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
                const avatarHtml = emp.photo
                    ? `<div class="emp-avatar-sm"><img src="${emp.photo}" alt="${emp.name}"></div>`
                    : `<div class="emp-avatar-sm">${initials}</div>`;
                return `<div class="emp-item" data-id="${emp.id}" data-name="${emp.name}" data-email="${emp.email||''}" data-photo="${emp.photo||''}" data-empid="${emp.emp_id}">
                    ${avatarHtml}
                    <div>
                        <div class="emp-name-sm">${emp.name}</div>
                        <div class="emp-email-sm">${emp.email||''}</div>
                    </div>
                    <span class="emp-id-badge-sm">${emp.emp_id}</span>
                </div>`;
            }).join('');
            dropdown.classList.add('show');
            dropdown.querySelectorAll('.emp-item').forEach(item => {
                item.addEventListener('click', () => {
                    hiddenInput.value = item.dataset.id;
                    searchInput.value = item.dataset.name;
                    dropdown.classList.remove('show');
                    // auto-submit
                    document.getElementById('filterForm').submit();
                });
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                const q = searchInput.value.trim();
                if (!q) { dropdown.classList.remove('show'); hiddenInput.value = ''; return; }
                debounceTimer = setTimeout(() => {
                    fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
                        headers: {'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}
                    })
                    .then(r => r.json())
                    .then(data => showDropdown(data))
                    .catch(() => dropdown.classList.remove('show'));
                }, 250);
            });

            searchInput.addEventListener('focus', () => {
                if (searchInput.value.trim()) dropdown.classList.add('show');
            });
        }

        document.addEventListener('click', e => {
            if (searchWrapper && !searchWrapper.contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });

        // Clear chip
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                hiddenInput.value = '';
                if (chipEl) chipEl.classList.add('d-none');
                if (searchWrapper) searchWrapper.classList.remove('d-none');
                if (searchInput) { searchInput.value = ''; searchInput.focus(); }
            });
        }
    })();
    </script>
</body>
</html>
