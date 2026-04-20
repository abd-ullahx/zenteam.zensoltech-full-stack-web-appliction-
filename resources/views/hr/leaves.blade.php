<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Leave Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        .leave-stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.2s ease;
            height: 100%;
            border: 1px solid #f3f4f6;
        }
        .leave-stats-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #e5e7eb;
        }
        .leave-stats-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }
        .leave-stats-value.total { color: #111827; }
        .leave-stats-value.pending { color: #f59e0b; }
        .leave-stats-value.approved { color: #10b981; }
        .leave-stats-value.rejected { color: #ef4444; }
        .leave-stats-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }
        .leave-tabs {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 4px;
            display: inline-flex;
            gap: 2px;
            margin-bottom: 16px;
        }
        .leave-tab-btn {
            padding: 6px 14px;
            border-radius: 6px;
            border: none;
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.15s ease;
            background: transparent;
        }
        .leave-tab-btn.active {
            background: white;
            color: #111827;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }
        .leave-tab-btn:hover:not(.active) {
            color: #374151;
        }
        .leave-request-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
            padding: 16px 20px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }
        .leave-request-card:hover {
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            border-color: #d1d5db;
        }
        .leave-request-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .leave-request-employee {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .leave-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 13px;
            flex-shrink: 0;
        }
        .leave-employee-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 2px;
        }
        .leave-employee-info .leave-type {
            font-size: 12px;
            color: #6b7280;
            font-weight: 400;
        }
        .leave-badges {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .leave-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 500;
        }
        .leave-badge.id {
            background: #f3f4f6;
            color: #6b7280;
        }
        .leave-badge.dept {
            background: #ede9fe;
            color: #7c3aed;
        }
        .leave-request-dates {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 14px;
            padding: 10px 0;
            border-top: 1px solid #f3f4f6;
            border-bottom: 1px solid #f3f4f6;
        }
        .leave-date-item {
            display: flex;
            flex-direction: column;
        }
        .leave-date-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
            font-weight: 500;
        }
        .leave-date-value {
            font-size: 13px;
            color: #111827;
            font-weight: 500;
        }
        .leave-reason-section {
            background: #f9fafb;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 10px;
            border-left: 3px solid #d1d5db;
        }
        .leave-reason-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
            font-weight: 500;
        }
        .leave-reason-text {
            font-size: 13px;
            color: #374151;
            line-height: 1.4;
        }
        .leave-applied-date {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
        }
        .leave-actions {
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: flex-end;
        }
        .leave-action-btn {
            padding: 5px 12px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            min-width: 80px;
            width: auto;
        }
        .leave-action-btn.approve {
            background: #10b981;
            color: white;
            border: 1px solid #10b981;
        }
        .leave-action-btn.approve:hover {
            background: #059669;
            border-color: #059669;
            transform: translateY(-1px);
        }
        .leave-action-btn.reject {
            background: white;
            color: #dc2626;
            border: 1px solid #dc2626;
        }
        .leave-action-btn.reject:hover {
            background: #fef2f2;
            transform: translateY(-1px);
        }
        .leave-action-btn.details {
            background: white;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }
        .leave-action-btn.details:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }
        @media (max-width: 991px) {
            .leave-request-dates {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .leave-request-header {
                flex-direction: column;
                gap: 16px;
            }
            .leave-actions {
                flex-direction: row;
                width: 100%;
            }
        }
        @media (max-width: 768px) {
            .leave-stats-value {
                font-size: 24px;
            }
            .leave-tabs {
                width: 100%;
                overflow-x: auto;
            }
            .leave-tab-btn {
                white-space: nowrap;
            }
        }
        @media (max-width: 576px) {
            .leave-stats-card {
                padding: 16px 12px;
            }
            .leave-stats-value {
                font-size: 20px;
            }
            .leave-request-card {
                padding: 16px;
            }
            .leave-badges {
                flex-wrap: wrap;
            }
            .leave-actions {
                flex-direction: column;
            }
            .leave-action-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Leave Management</h2>
                    <p class="text-secondary mb-0">Manage employee leave requests and approvals</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="leave-stats-card">
                        <div class="leave-stats-value total">4</div>
                        <div class="leave-stats-label">Total Requests</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="leave-stats-card">
                        <div class="leave-stats-value pending">2</div>
                        <div class="leave-stats-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="leave-stats-card">
                        <div class="leave-stats-value approved">1</div>
                        <div class="leave-stats-label">Approved</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="leave-stats-card">
                        <div class="leave-stats-value rejected">1</div>
                        <div class="leave-stats-label">Rejected</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="leave-tabs">
                <button class="leave-tab-btn active">Pending Requests (2)</button>
                <button class="leave-tab-btn">Approved</button>
                <button class="leave-tab-btn">Rejected</button>
                <button class="leave-tab-btn">Calendar View</button>
            </div>

            <!-- Leave Requests -->
            <div class="leave-requests-list">
                @php
                    $leaveRequests = [
                        [
                            'name' => 'John Smith',
                            'initials' => 'JS',
                            'color' => '#8b5cf6',
                            'empId' => 'EMP010',
                            'department' => 'Engineering',
                            'leaveType' => 'Sick Leave',
                            'from' => '2026-02-25',
                            'to' => '2026-02-27',
                            'duration' => '3 days',
                            'reason' => 'Medical appointment and recovery',
                            'appliedOn' => '2026-02-20',
                            'status' => 'pending'
                        ],
                        [
                            'name' => 'Sarah Lee',
                            'initials' => 'SL',
                            'color' => '#6366f1',
                            'empId' => 'EMP011',
                            'department' => 'Marketing',
                            'leaveType' => 'Casual Leave',
                            'from' => '2026-03-01',
                            'to' => '2026-03-02',
                            'duration' => '2 days',
                            'reason' => 'Personal work',
                            'appliedOn' => '2026-02-21',
                            'status' => 'pending'
                        ]
                    ];
                @endphp

                @foreach($leaveRequests as $request)
                <div class="leave-request-card">
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="leave-request-header">
                                <div class="leave-request-employee">
                                    <div class="leave-avatar" style="background: {{ $request['color'] }};">
                                        {{ $request['initials'] }}
                                    </div>
                                    <div class="leave-employee-info">
                                        <h4>{{ $request['name'] }}</h4>
                                        <div class="leave-type">{{ $request['leaveType'] }}</div>
                                    </div>
                                </div>
                                <div class="leave-badges d-none d-lg-flex">
                                    <span class="leave-badge id">{{ $request['empId'] }}</span>
                                    <span class="leave-badge dept">{{ $request['department'] }}</span>
                                </div>
                            </div>
                            
                            <div class="leave-request-dates">
                                <div class="leave-date-item">
                                    <span class="leave-date-label">From</span>
                                    <span class="leave-date-value">{{ $request['from'] }}</span>
                                </div>
                                <div class="leave-date-item">
                                    <span class="leave-date-label">To</span>
                                    <span class="leave-date-value">{{ $request['to'] }}</span>
                                </div>
                                <div class="leave-date-item">
                                    <span class="leave-date-label">Duration</span>
                                    <span class="leave-date-value">{{ $request['duration'] }}</span>
                                </div>
                            </div>
                            
                            <div class="leave-reason-section">
                                <div class="leave-reason-label">Reason:</div>
                                <div class="leave-reason-text">{{ $request['reason'] }}</div>
                            </div>
                            
                            <div class="leave-applied-date">
                                Applied on: {{ $request['appliedOn'] }}
                            </div>
                        </div>
                        
                        <div class="col-lg-2 mt-3 mt-lg-0 d-flex align-items-start justify-content-end">
                            <div class="leave-badges d-flex d-lg-none mb-3">
                                <span class="leave-badge id">{{ $request['empId'] }}</span>
                                <span class="leave-badge dept">{{ $request['department'] }}</span>
                            </div>
                            <div class="leave-actions">
                                <button class="leave-action-btn approve">
                                    <i class="fas fa-check-circle"></i> Approve
                                </button>
                                <button class="leave-action-btn reject">
                                    <i class="fas fa-times-circle"></i> Reject
                                </button>
                                <button class="leave-action-btn details">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
