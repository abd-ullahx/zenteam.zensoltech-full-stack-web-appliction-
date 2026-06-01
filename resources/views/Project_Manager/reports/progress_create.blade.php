<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Monthly Progress Report - ZenTeams</title>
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
        .report-header::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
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
        /* Live Search Styles */
        .employee-search-wrapper { position: relative; }
        .employee-search-input {
            padding-left: 40px;
            border-radius: 0.5rem;
            border: 1.5px solid #dee2e6;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .employee-search-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }
        .employee-dropdown {
            position: absolute;
            top: calc(100% + 4px);
            left: 0; right: 0;
            background: #fff;
            border: 1.5px solid #e2e8f0;
            border-radius: 0.5rem;
            box-shadow: 0 8px 24px rgba(0,0,0,0.10);
            max-height: 260px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        .employee-dropdown.show { display: block; }
        .emp-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            cursor: pointer;
            transition: background 0.15s;
            border-bottom: 1px solid #f1f5f9;
        }
        .emp-item:last-child { border-bottom: none; }
        .emp-item:hover { background: #eff6ff; }
        .emp-avatar {
            width: 38px; height: 38px;
            border-radius: 50%;
            object-fit: cover;
            background: #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #3b82f6; font-size: 1rem;
            flex-shrink: 0;
            overflow: hidden;
        }
        .emp-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .emp-name { font-weight: 600; font-size: 0.92rem; color: #1e293b; }
        .emp-meta { font-size: 0.78rem; color: #64748b; }
        .emp-id-badge {
            margin-left: auto;
            background: #eff6ff;
            color: #3b82f6;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 10px;
            white-space: nowrap;
        }
        .selected-employee-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: #eff6ff;
            border: 1.5px solid #3b82f6;
            border-radius: 0.5rem;
            margin-top: 8px;
        }
        .chip-name { font-weight: 600; color: #1e40af; font-size: 0.9rem; }
        .chip-clear {
            margin-left: auto;
            background: none;
            border: none;
            color: #64748b;
            font-size: 1.1rem;
            cursor: pointer;
            line-height: 1;
            padding: 0 4px;
        }
        .chip-clear:hover { color: #dc2626; }
        .emp-no-results { padding: 16px; text-align: center; color: #94a3b8; font-size: 0.9rem; }
    </style>
</head>
<body class="bg-manager">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid max-w-5xl mx-auto" style="max-width: 1000px;">
            <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
                <div class="card-body p-4 p-md-5">
                    
                    <div class="mb-4">
                        <a href="{{ route('manager.reports.progress') }}" class="btn btn-outline-secondary btn-sm rounded-pill fw-bold">
                            <i class="fa fa-arrow-left me-2"></i>Back to Monthly Evaluation
                        </a>
                    </div>

                    <form action="{{ route('manager.reports.progress.store') }}" method="POST" id="progressReportForm">
                        @csrf
                        
                        <!-- Top Inputs -->
                        <div class="row g-4 mb-5">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Report Month<span class="text-danger">*</span></label>
                                <input type="month" class="form-control" name="report_month" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-dark">Search Candidate<span class="text-danger">*</span></label>
                                <!-- Hidden field that actually gets submitted -->
                                <input type="hidden" name="employee_id" id="selectedEmployeeId" required>
                                <div class="employee-search-wrapper" id="employeeSearchWrapper">
                                    <span class="search-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                                    </span>
                                    <input
                                        type="text"
                                        id="employeeSearchInput"
                                        class="form-control employee-search-input"
                                        placeholder="Type name, ID or email..."
                                        autocomplete="off"
                                    >
                                    <div class="employee-dropdown" id="employeeDropdown"></div>
                                </div>
                                <!-- Selected employee chip -->
                                <div class="selected-employee-chip d-none" id="selectedChip">
                                    <div class="emp-avatar" id="chipAvatar"></div>
                                    <div>
                                        <div class="chip-name" id="chipName"></div>
                                        <div class="emp-meta" id="chipMeta"></div>
                                    </div>
                                    <button type="button" class="chip-clear" id="clearEmployee" title="Clear selection">&times;</button>
                                </div>
                            </div>
                        </div>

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
                            <textarea name="feedback" class="form-control" rows="4" placeholder="Provide any additional comments or feedback for this candidate here..."></textarea>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold rounded-pill shadow-sm">Submit Report</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        const searchInput   = document.getElementById('employeeSearchInput');
        const dropdown      = document.getElementById('employeeDropdown');
        const hiddenInput   = document.getElementById('selectedEmployeeId');
        const chip          = document.getElementById('selectedChip');
        const chipAvatar    = document.getElementById('chipAvatar');
        const chipName      = document.getElementById('chipName');
        const chipMeta      = document.getElementById('chipMeta');
        const clearBtn      = document.getElementById('clearEmployee');
        const searchUrl     = '{{ route("manager.reports.progress.search") }}';
        let debounceTimer;

        function showDropdown(results) {
            if (!results.length) {
                dropdown.innerHTML = '<div class="emp-no-results"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="margin-bottom:6px"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg><br>No employees found</div>';
                dropdown.classList.add('show');
                return;
            }
            dropdown.innerHTML = results.map(emp => {
                const initials = emp.name.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
                const avatarHtml = emp.photo
                    ? `<div class="emp-avatar"><img src="${emp.photo}" alt="${emp.name}"></div>`
                    : `<div class="emp-avatar">${initials}</div>`;
                return `<div class="emp-item" data-id="${emp.id}" data-name="${emp.name}" data-email="${emp.email||''}" data-photo="${emp.photo||''}" data-empid="${emp.emp_id}">
                    ${avatarHtml}
                    <div>
                        <div class="emp-name">${emp.name}</div>
                        <div class="emp-meta">${emp.email||''}</div>
                    </div>
                    <span class="emp-id-badge">${emp.emp_id}</span>
                </div>`;
            }).join('');
            dropdown.classList.add('show');
            dropdown.querySelectorAll('.emp-item').forEach(item => {
                item.addEventListener('click', () => selectEmployee(item));
            });
        }

        function selectEmployee(item) {
            const id    = item.dataset.id;
            const name  = item.dataset.name;
            const email = item.dataset.email;
            const photo = item.dataset.photo;
            const empid = item.dataset.empid;
            hiddenInput.value = id;
            // Build chip
            const initials = name.split(' ').map(w => w[0]).join('').substring(0,2).toUpperCase();
            chipAvatar.innerHTML = photo ? `<img src="${photo}" alt="${name}">` : initials;
            chipName.textContent = name;
            chipMeta.textContent = email ? `${email} · ${empid}` : `${empid}`;
            chip.classList.remove('d-none');
            // Hide search input
            searchInput.closest('.employee-search-wrapper').style.display = 'none';
            dropdown.classList.remove('show');
            searchInput.value = '';
        }

        clearBtn.addEventListener('click', () => {
            hiddenInput.value = '';
            chip.classList.add('d-none');
            searchInput.closest('.employee-search-wrapper').style.display = '';
            searchInput.value = '';
            searchInput.focus();
        });

        searchInput.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const q = searchInput.value.trim();
            if (!q) { dropdown.classList.remove('show'); return; }
            debounceTimer = setTimeout(() => {
                fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
                    headers: { 'Accept': 'application/json',
                               'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(r => r.json())
                .then(data => showDropdown(data))
                .catch(() => { dropdown.classList.remove('show'); });
            }, 250);
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim()) dropdown.classList.add('show');
        });

        document.addEventListener('click', e => {
            if (!document.getElementById('employeeSearchWrapper').contains(e.target)) {
                dropdown.classList.remove('show');
            }
        });
    })();
    </script>
</body>
</html>
