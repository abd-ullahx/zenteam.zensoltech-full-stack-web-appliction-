<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Manual Attendance | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header with Month Filter -->
            <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="page-title mb-1">My Manual Attendance</h1>
                    <p class="page-subtitle">View your manual attendance request history</p>
                </div>
                <form action="{{ route('employee.manual-attendance') }}" method="GET" class="d-flex align-items-center gap-2">
                    <label class="text-muted mb-0"><i class="far fa-calendar-alt me-1"></i>Filter by:</label>
                    <select name="month" class="form-select-modern" onchange="this.form.submit()">
                        @foreach($availableMonths as $value => $label)
                            <option value="{{ $value }}" {{ $month == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Attendance Cards -->
            <div class="attendance-list">
                @forelse($manualAttendanceRequests as $request)
                <div class="attendance-item">
                    <div class="attendance-main">
                        <div class="date-box">
                            <span class="date-day">{{ \Carbon\Carbon::parse($request->request_date)->format('d') }}</span>
                            <span class="date-month">{{ \Carbon\Carbon::parse($request->request_date)->format('M') }}</span>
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
                                        <span class="time-val">{{ \Carbon\Carbon::parse($request->requested_check_in)->format('h:i A') }}</span>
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
                                        <span class="time-val">{{ \Carbon\Carbon::parse($request->requested_check_out)->format('h:i A') }}</span>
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
                        <form action="{{ route('employee.manual-attendance.destroy', $request->id) }}" method="POST" onsubmit="return confirm('Delete this request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                        <span class="request-ref">#{{ $request->id }}</span>
                    </div>
                </div>
                @empty
                <div class="empty-view">
                    <div class="empty-icon">
                        <i class="far fa-calendar-times"></i>
                    </div>
                    <h5>No requests {{ $month === 'all' ? 'found' : 'for ' . \Carbon\Carbon::parse($month)->format('F Y') }}</h5>
                    <p>{{ $month === 'all' ? 'You have no manual attendance requests' : 'Select a different month or apply for manual attendance' }}</p>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f8fafc; }

        /* Header */
        .page-header { 
            margin-bottom: 32px; 
            padding-bottom: 20px; 
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .page-title { 
            font-size: 28px; 
            font-weight: 700; 
            color: #0f172a; 
            margin: 0; 
            letter-spacing: -0.5px;
        }
        .page-subtitle { 
            color: #64748b; 
            font-size: 14px; 
            margin-top: 6px; 
        }
        
        /* Filter */
        .form-select-modern { 
            border: 1px solid #d1d5db; 
            border-radius: 10px; 
            padding: 10px 16px; 
            font-size: 14px; 
            color: #374151; 
            background: white; 
            min-width: 160px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            cursor: pointer;
            transition: all 0.2s;
        }
        .form-select-modern:hover {
            border-color: #9ca3af;
        }
        .form-select-modern:focus { 
            border-color: #6366f1; 
            outline: none; 
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        /* List Layout */
        .attendance-list { 
            display: flex; 
            flex-direction: column; 
            gap: 20px; 
            max-width: 900px; 
        }

        /* Item Card */
        .attendance-item {
            display: flex; 
            justify-content: space-between; 
            align-items: stretch;
            background: white; 
            border-radius: 16px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.25s ease;
        }
        .attendance-item:hover { 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -2px rgba(0, 0, 0, 0.04);
            transform: translateY(-2px);
        }

        /* Main Content */
        .attendance-main { 
            display: flex; 
            flex: 1; 
            padding: 24px; 
            gap: 24px; 
        }

        /* Date Box */
        .date-box {
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white; 
            border-radius: 14px; 
            padding: 16px 20px; 
            min-width: 72px;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
        }
        .date-day { 
            font-size: 32px; 
            font-weight: 800; 
            line-height: 1; 
            margin-bottom: 4px;
        }
        .date-month { 
            font-size: 13px; 
            font-weight: 600;
            text-transform: uppercase; 
            letter-spacing: 1px; 
            opacity: 0.9; 
        }

        /* Info Section */
        .attendance-info { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            gap: 18px; 
        }
        
        .info-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            margin-bottom: 4px;
        }
        .info-title { 
            font-size: 17px; 
            font-weight: 700; 
            color: #1e293b; 
            margin: 0; 
        }
        
        /* Type Badges */
        .type-badge {
            padding: 6px 14px; 
            border-radius: 9999px; 
            font-size: 12px; 
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }
        .type-missed_check_in { 
            background: #dbeafe; 
            color: #1d4ed8; 
        }
        .type-missed_check_out { 
            background: #fce7f3; 
            color: #be185d; 
        }
        .type-missed_both { 
            background: #ede9fe; 
            color: #7c3aed; 
        }

        /* Status Pills */
        .status-pill {
            padding: 6px 14px; 
            border-radius: 9999px; 
            font-size: 12px; 
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.3px;
        }
        .status-pending { 
            background: #fef3c7; 
            color: #b45309; 
        }
        .status-approved { 
            background: #d1fae5; 
            color: #047857; 
        }
        .status-rejected { 
            background: #fee2e2; 
            color: #b91c1c; 
        }

        /* Time Range */
        .time-range { 
            display: flex; 
            align-items: center; 
            gap: 28px; 
            background: #f8fafc;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
        }
        .time-box { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
        }
        .time-icon { 
            width: 36px; 
            height: 36px; 
            border-radius: 10px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .time-icon.check-in { 
            background: #dcfce7; 
            color: #15803d; 
        }
        .time-icon.check-out { 
            background: #fee2e2; 
            color: #b91c1c; 
        }
        
        .time-detail { 
            display: flex; 
            flex-direction: column; 
        }
        .time-label-sm { 
            font-size: 11px; 
            color: #64748b; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            font-weight: 600;
            margin-bottom: 3px;
        }
        .time-val { 
            font-size: 15px; 
            font-weight: 700; 
            color: #0f172a;
            font-family: 'SF Mono', monospace; 
            letter-spacing: -0.3px;
        }

        .time-connector { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: #94a3b8; 
        }
        .connector-line { 
            width: 40px; 
            height: 2px; 
            background: #cbd5e1; 
            border-radius: 1px;
        }

        /* Reason Box */
        .reason-box { 
            background: #f8fafc; 
            border-left: 4px solid #6366f1; 
            padding: 14px 18px; 
            border-radius: 0 10px 10px 0;
        }
        .reason-title { 
            font-size: 11px; 
            color: #64748b; 
            text-transform: uppercase; 
            letter-spacing: 0.5px; 
            display: block; 
            margin-bottom: 6px;
            font-weight: 600;
        }
        .reason-content { 
            font-size: 14px; 
            color: #334155; 
            margin: 0; 
            line-height: 1.6; 
        }

        /* Actions */
        .attendance-actions { 
            display: flex; 
            flex-direction: column; 
            justify-content: space-between; 
            align-items: center;
            padding: 20px; 
            background: #f8fafc; 
            border-left: 1px solid #e2e8f0; 
            min-width: 80px;
        }
        .action-btn { 
            width: 40px; 
            height: 40px; 
            border-radius: 10px; 
            border: none; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            cursor: pointer;
            font-size: 15px; 
            transition: all 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .action-btn.delete { 
            background: #fee2e2; 
            color: #dc2626; 
        }
        .action-btn.delete:hover { 
            background: #dc2626; 
            color: white; 
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }
        .request-ref { 
            font-size: 12px; 
            color: #94a3b8; 
            font-family: 'SF Mono', monospace;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        /* Empty State */
        .empty-view { 
            text-align: center; 
            padding: 80px 40px; 
            background: white; 
            border-radius: 16px; 
            border: 2px dashed #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .empty-view .empty-icon { 
            width: 80px; 
            height: 80px; 
            background: #f1f5f9; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 24px; 
            font-size: 32px; 
            color: #94a3b8; 
        }
        .empty-view h5 { 
            font-size: 20px; 
            color: #1e293b; 
            margin: 0 0 10px;
            font-weight: 600;
        }
        .empty-view p { 
            color: #64748b; 
            font-size: 15px; 
            margin: 0; 
        }
    </style>
    @stack('scripts')
</body>
</html>
