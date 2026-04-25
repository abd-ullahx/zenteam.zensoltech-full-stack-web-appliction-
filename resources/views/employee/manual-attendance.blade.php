<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Manual Attendance | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <style>
        /* Mobile Responsive Fixes */
        @media (max-width: 768px) {
            .attendance-item {
                flex-direction: column !important;
                gap: 15px !important;
                padding: 15px !important;
            }
            .attendance-main {
                flex-direction: column !important;
                gap: 15px !important;
                width: 100% !important;
            }
            .date-box {
                flex-direction: row !important;
                align-items: center !important;
                gap: 8px !important;
                padding: 10px 15px !important;
                min-width: auto !important;
                width: fit-content !important;
            }
            .date-day {
                font-size: 20px !important;
            }
            .date-month {
                font-size: 14px !important;
            }
            .attendance-info {
                width: 100% !important;
            }
            .info-header {
                flex-direction: column !important;
                align-items: flex-start !important;
                gap: 8px !important;
            }
            .time-range {
                flex-direction: column !important;
                gap: 10px !important;
                align-items: flex-start !important;
            }
            .time-connector {
                display: none !important;
            }
            .reason-box {
                margin-top: 10px !important;
            }
            .attendance-actions {
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                width: 100% !important;
                border-top: 1px solid #e5e7eb !important;
                padding-top: 10px !important;
                margin-top: 5px !important;
            }
            .page-header {
                flex-direction: column !important;
                align-items: flex-start !important;
            }
            .page-header > div:last-child {
                flex-direction: column !important;
                width: 100% !important;
            }
            .page-header form {
                width: 100% !important;
            }
            .page-header .form-select-modern {
                flex: 1 !important;
            }
        }
        @media (max-width: 576px) {
            .stat-card {
                padding: 12px !important;
            }
            .stat-icon {
                width: 36px !important;
                height: 36px !important;
                font-size: 16px !important;
            }
            .stat-value {
                font-size: 20px !important;
            }
            .stat-label {
                font-size: 11px !important;
            }
        }

        /* ============================================
           MODERN FILTER CONTROLS LAYOUT
           ============================================ */
        .attendance-controls {
            display: flex;
            align-items: flex-end;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .month-selector-wrapper {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .selector-label {
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            margin: 0;
        }

        .month-input {
            padding: 10px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #1e293b;
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
            min-width: 160px;
        }

        .month-input:hover {
            border-color: #cbd5e1;
        }

        .month-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .btn-filter {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px -4px rgba(79, 70, 229, 0.4);
        }

        .btn-filter i {
            font-size: 12px;
        }

        .btn-clear {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            background: #f1f5f9;
            color: #64748b;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-clear:hover {
            background: #e2e8f0;
            color: #475569;
            border-color: #cbd5e1;
        }

        .btn-clear i {
            font-size: 12px;
        }

        /* Tablet Responsive */
        @media (max-width: 768px) {
            .attendance-controls {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .filter-group {
                width: 100%;
                flex-direction: column;
                align-items: stretch;
            }

            .month-selector-wrapper {
                width: 100%;
            }

            .month-input {
                width: 100%;
                min-width: auto;
            }

            .filter-actions {
                width: 100%;
            }

            .btn-filter,
            .btn-clear {
                flex: 1;
                justify-content: center;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 480px) {
            .page-header {
                flex-direction: column !important;
                align-items: stretch !important;
            }

            .btn-filter,
            .btn-clear {
                padding: 12px 16px;
                font-size: 15px;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('employee.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header with Actions -->
            <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="page-title mb-1">My Manual Attendance</h1>
                    @php
                        $isAllMonths = empty($month);
                        $filterLabel = $isAllMonths ? 'All Months' : \Carbon\Carbon::parse($month)->format('F Y');
                        $isCurrentMonth = !$isAllMonths && \Carbon\Carbon::parse($month)->format('Y-m') === now()->format('Y-m');
                    @endphp
                    <p class="page-subtitle">
                        <i class="far fa-calendar-alt me-1"></i>
                        Showing: <strong>{{ $filterLabel }}</strong>
                        @if($isCurrentMonth)
                            <span class="badge bg-primary ms-1">Current Month</span>
                        @endif
                    </p>
                </div>
                <div class="attendance-controls">
                    <form id="filterForm" action="{{ route('employee.manual-attendance') }}" method="GET" class="filter-group">
                        <div class="month-selector-wrapper">
                            <label class="selector-label">Select Month</label>
                            <input type="month" name="month" id="monthInput" class="month-input" value="{{ $month ?? now()->format('Y-m') }}">
                        </div>
                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="fas fa-filter"></i>
                                <span>Filter</span>
                            </button>
                            <button type="button" class="btn-clear" onclick="resetFilter()">
                                <i class="fas fa-times"></i>
                                <span>Clear</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Stats Cards -->
            @php
                $totalRequests = $manualAttendanceRequests->count();
                $pendingRequests = $manualAttendanceRequests->where('status', 'pending')->count();
                $approvedRequests = $manualAttendanceRequests->where('status', 'approved')->count();
                $rejectedRequests = $manualAttendanceRequests->where('status', 'rejected')->count();
            @endphp
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">{{ $totalRequests }}</span>
                            <span class="stat-label">Total Requests</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">{{ $pendingRequests }}</span>
                            <span class="stat-label">Pending</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">{{ $approvedRequests }}</span>
                            <span class="stat-label">Approved</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-value">{{ $rejectedRequests }}</span>
                            <span class="stat-label">Rejected</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="alert alert-info bg-info bg-opacity-10 border-0 rounded-4 mb-4 d-flex align-items-start gap-3">
                <div class="alert-icon-large text-info">
                    <i class="fas fa-info-circle fa-lg"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1 text-info-dark">About Manual Attendance</h6>
                    <p class="mb-0 text-secondary small">Manual attendance requests are for missed check-ins/check-outs due to system errors or technical issues. HR will review and approve your request within 24-48 hours. Only pending requests can be deleted.</p>
                </div>
            </div>

            <!-- Attendance Cards -->
            <div class="attendance-list">
                @forelse($manualAttendanceRequests as $request)
                <div class="attendance-item">
                    <div class="attendance-main">
                        <div class="date-box">
                            <span class="date-day">{{ $request->request_date ? \Carbon\Carbon::parse($request->request_date)->format('d') : 'N/A' }}</span>
                            <span class="date-month">{{ $request->request_date ? \Carbon\Carbon::parse($request->request_date)->format('M') : '' }}</span>
                        </div>
                        
                        <div class="attendance-info">
                            <div class="info-header">
                                <h6 class="info-title">Manual Attendance Request</h6>
                                <div class="d-flex gap-2">
                                    <span class="type-badge type-{{ $request->attendance_type }}">
                                        {{ str_replace('_', ' ', ucfirst($request->attendance_type)) }}
                                    </span>
                                    <span class="status-pill status-{{ $request->status }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="time-range">
                                <div class="time-box">
                                    <span class="time-icon check-in"><i class="fas fa-sign-in-alt"></i></span>
                                    <div class="time-detail">
                                        <span class="time-label-sm">Check-in</span>
                                        <span class="time-val">{{ $request->requested_check_in ? \Carbon\Carbon::parse($request->requested_check_in)->format('h:i A') : 'N/A' }}</span>
                                    </div>
                                </div>
                                
                                <div class="time-connector">
                                    <span class="connector-line"></span>
                                    <i class="fas fa-arrow-right"></i>
                                </div>
                                
                                <div class="time-box">
                                    <span class="time-icon check-out"><i class="fas fa-sign-out-alt"></i></span>
                                    <div class="time-detail">
                                        <span class="time-label-sm">Check-out</span>
                                        <span class="time-val">{{ $request->requested_check_out ? \Carbon\Carbon::parse($request->requested_check_out)->format('h:i A') : 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="reason-box">
                                <span class="reason-title">Reason:</span>
                                <p class="reason-content">{{ $request->reason }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="attendance-actions">
                        @if($request->status === 'pending')
                        <button type="button" class="action-btn delete" title="Delete"
                            data-id="{{ $request->id }}"
                            data-date="{{ $request->request_date }}"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                        <span class="request-ref">#{{ $request->id }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-view">
                    <div class="empty-icon">
                        <i class="far fa-calendar-times"></i>
                    </div>
                    <h5>No requests {{ $month === 'all' ? 'found' : 'for ' . ($month ? \Carbon\Carbon::parse($month)->format('F Y') : 'selected period') }}</h5>
                    <p>{{ $month === 'all' ? 'You have no manual attendance requests' : 'Select a different month or apply for manual attendance' }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <i class="fas fa-trash-alt text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <p class="mb-1">Are you sure you want to delete this manual attendance request?</p>
                    <p class="text-secondary small mb-0" id="deleteDateDisplay"></p>
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center gap-2">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Set notification context - marks attendance notifications as read automatically when viewing attendance page
        if (typeof window.notificationContext !== 'undefined') {
            window.notificationContext = { type: 'attendance', id: null, active: true };
        }
        
        /**
         * Reset filter to show current month
         */
        function resetFilter() {
            // Show loading state
            const clearBtn = document.querySelector('.clear-btn');
            const originalText = clearBtn.innerHTML;
            clearBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
            clearBtn.disabled = true;
            
            // Get current month
            const now = new Date();
            const currentMonth = now.toISOString().slice(0, 7); // YYYY-MM format
            
            // Update URL with current month
            const url = new URL(window.location.href);
            url.searchParams.set('month', currentMonth);
            
            // Navigate to URL with current month
            window.location.href = url.toString();
        }
        
        /**
         * Validate month input before form submission
         */
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            const monthInput = document.getElementById('monthInput');
            const filterBtn = document.querySelector('.filter-btn');
            
            // Show loading state
            filterBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Filtering...';
            filterBtn.disabled = true;
        });
        
        // Handle delete button clicks
        document.querySelectorAll('.action-btn.delete').forEach(btn => {
            btn.addEventListener('click', function() {
                const date = this.dataset.date;
                const id = this.dataset.id;
                
                // Display the date in the modal
                const dateObj = new Date(date);
                const formattedDate = dateObj.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                document.getElementById('deleteDateDisplay').textContent = 'Date: ' + formattedDate;
                
                // Update form action URL
                document.getElementById('deleteForm').action = '/employee/manual-attendance/' + id;
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
