<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Manual Attendance Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        .manual-stats-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.2s ease;
            height: 100%;
            border: 1px solid #f3f4f6;
        }
        .manual-stats-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #e5e7eb;
        }
        .manual-stats-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.5px;
        }
        .manual-stats-value.total { color: #111827; }
        .manual-stats-value.pending { color: #f59e0b; }
        .manual-stats-value.approved { color: #10b981; }
        .manual-stats-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }
        .manual-tabs {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 4px;
            display: inline-flex;
            gap: 2px;
            margin-bottom: 16px;
        }
        .manual-tab-btn {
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
        .manual-tab-btn.active {
            background: white;
            color: #111827;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }
        .manual-tab-btn:hover:not(.active) {
            color: #374151;
        }
        .manual-request-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
            padding: 16px 20px;
            margin-bottom: 10px;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
        }
        .manual-request-card:hover {
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
            border-color: #d1d5db;
        }
        .manual-request-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .manual-request-employee {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .manual-avatar {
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
        .manual-employee-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 2px;
        }
        .manual-employee-info .request-type {
            font-size: 12px;
            color: #6b7280;
            font-weight: 400;
        }
        .manual-badge {
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 500;
            background: #f3f4f6;
            color: #6b7280;
        }
        .manual-request-dates {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 14px;
            padding: 10px 0;
            border-top: 1px solid #f3f4f6;
            border-bottom: 1px solid #f3f4f6;
        }
        .manual-date-item {
            display: flex;
            flex-direction: column;
        }
        .manual-date-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
            font-weight: 500;
        }
        .manual-date-value {
            font-size: 13px;
            color: #111827;
            font-weight: 500;
        }
        .manual-reason-section {
            background: #f9fafb;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 10px;
            border-left: 3px solid #d1d5db;
        }
        .manual-reason-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
            font-weight: 500;
        }
        .manual-reason-text {
            font-size: 13px;
            color: #374151;
            line-height: 1.4;
        }
        .manual-attachment {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }
        .manual-attachment-link {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #3b82f6;
            font-size: 12px;
            text-decoration: none;
            font-weight: 500;
        }
        .manual-attachment-link:hover {
            color: #2563eb;
            text-decoration: underline;
        }
        .manual-attachment-icon {
            color: #9ca3af;
            font-size: 12px;
        }
        .manual-submitted-date {
            font-size: 11px;
            color: #9ca3af;
            font-weight: 500;
        }
        .manual-actions {
            display: flex;
            flex-direction: column;
            gap: 5px;
            align-items: flex-end;
        }
        .manual-action-btn {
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
        .manual-action-btn.approve {
            background: #10b981;
            color: white;
            border: 1px solid #10b981;
        }
        .manual-action-btn.approve:hover {
            background: #059669;
            border-color: #059669;
            transform: translateY(-1px);
        }
        .manual-action-btn.reject {
            background: white;
            color: #dc2626;
            border: 1px solid #dc2626;
        }
        .manual-action-btn.reject:hover {
            background: #fef2f2;
            transform: translateY(-1px);
        }
        .manual-action-btn.review {
            background: white;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }
        .manual-action-btn.review:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }
        @media (max-width: 991px) {
            .manual-request-dates {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            .manual-request-header {
                flex-direction: column;
                gap: 16px;
            }
            .manual-actions {
                flex-direction: row;
                width: 100%;
            }
        }
        @media (max-width: 768px) {
            .manual-stats-value {
                font-size: 24px;
            }
            .manual-tabs {
                width: 100%;
                overflow-x: auto;
            }
        }
        @media (max-width: 576px) {
            .manual-stats-card {
                padding: 16px 12px;
            }
            .manual-stats-value {
                font-size: 20px;
            }
            .manual-request-card {
                padding: 16px;
            }
            .manual-actions {
                flex-direction: column;
            }
            .manual-action-btn {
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
                    <h2 class="h4 fw-bold mb-1">Manual Attendance Requests</h2>
                    <p class="text-secondary mb-0">Review and approve manual attendance corrections</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-4">
                    <div class="manual-stats-card">
                        <div class="manual-stats-value total">3</div>
                        <div class="manual-stats-label">Total Requests</div>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="manual-stats-card">
                        <div class="manual-stats-value pending">2</div>
                        <div class="manual-stats-label">Pending Review</div>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="manual-stats-card">
                        <div class="manual-stats-value approved">1</div>
                        <div class="manual-stats-label">Approved</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="manual-tabs">
                <button class="manual-tab-btn active">Pending (2)</button>
                <button class="manual-tab-btn">Approved</button>
                <button class="manual-tab-btn">Rejected</button>
            </div>

            <!-- Manual Requests -->
            <div class="manual-requests-list">
                @php
                    $manualRequests = [
                        [
                            'name' => 'Robert Taylor',
                            'initials' => 'RT',
                            'color' => '#8b5cf6',
                            'empId' => 'EMP015',
                            'requestType' => 'Manual Attendance Request',
                            'date' => '2026-02-20',
                            'checkIn' => '09:00 AM',
                            'checkOut' => '06:00 PM',
                            'reason' => 'Forgot to mark attendance due to system issues',
                            'attachment' => 'system_error_screenshot.png',
                            'submittedOn' => '2026-02-21',
                            'status' => 'pending'
                        ],
                        [
                            'name' => 'Lisa Anderson',
                            'initials' => 'LA',
                            'color' => '#6366f1',
                            'empId' => 'EMP016',
                            'requestType' => 'Manual Attendance Request',
                            'date' => '2026-02-19',
                            'checkIn' => '10:00 AM',
                            'checkOut' => '02:00 PM',
                            'reason' => 'Client meeting outside office',
                            'attachment' => 'meeting_invite.pdf',
                            'submittedOn' => '2026-02-20',
                            'status' => 'pending'
                        ]
                    ];
                @endphp

                @foreach($manualRequests as $request)
                <div class="manual-request-card">
                    <div class="row">
                        <div class="col-lg-10">
                            <div class="manual-request-header">
                                <div class="manual-request-employee">
                                    <div class="manual-avatar" style="background: {{ $request['color'] }};">
                                        {{ $request['initials'] }}
                                    </div>
                                    <div class="manual-employee-info">
                                        <h4>{{ $request['name'] }}</h4>
                                        <div class="request-type">{{ $request['requestType'] }}</div>
                                    </div>
                                </div>
                                <div class="d-none d-lg-block">
                                    <span class="manual-badge">{{ $request['empId'] }}</span>
                                </div>
                            </div>
                            
                            <div class="manual-request-dates">
                                <div class="manual-date-item">
                                    <span class="manual-date-label">Date</span>
                                    <span class="manual-date-value">{{ $request['date'] }}</span>
                                </div>
                                <div class="manual-date-item">
                                    <span class="manual-date-label">Check In</span>
                                    <span class="manual-date-value">{{ $request['checkIn'] }}</span>
                                </div>
                                <div class="manual-date-item">
                                    <span class="manual-date-label">Check Out</span>
                                    <span class="manual-date-value">{{ $request['checkOut'] }}</span>
                                </div>
                            </div>
                            
                            <div class="manual-reason-section">
                                <div class="manual-reason-label">Reason:</div>
                                <div class="manual-reason-text">{{ $request['reason'] }}</div>
                            </div>
                            
                            <div class="manual-attachment">
                                <a href="#" class="manual-attachment-link">
                                    <i class="fas fa-file-alt"></i>
                                    {{ $request['attachment'] }}
                                </a>
                                <a href="#" class="manual-attachment-icon">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            
                            <div class="manual-submitted-date">
                                Submitted on: {{ $request['submittedOn'] }}
                            </div>
                        </div>
                        
                        <div class="col-lg-2 mt-3 mt-lg-0 d-flex align-items-start justify-content-end">
                            <div class="d-flex d-lg-none mb-3">
                                <span class="manual-badge">{{ $request['empId'] }}</span>
                            </div>
                            <div class="manual-actions">
                                <button class="manual-action-btn approve">
                                    <i class="fas fa-check-circle"></i> Approve
                                </button>
                                <button class="manual-action-btn reject">
                                    <i class="fas fa-times-circle"></i> Reject
                                </button>
                                <button class="manual-action-btn review">
                                    <i class="fas fa-eye"></i> Review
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
