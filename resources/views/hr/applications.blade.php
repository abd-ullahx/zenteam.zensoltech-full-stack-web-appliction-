<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Application Workflow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        .page-header {
            margin-bottom: 24px;
            display: flex;
            flex-direction: column;
        }
        .page-title {
            font-size: clamp(18px, 5vw, 24px);
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 4px;
            display: block;
            line-height: 1.3;
        }
        .page-subtitle {
            font-size: clamp(12px, 3vw, 14px);
            color: #6b7280;
            display: block;
            margin: 4px 0 0 0;
            line-height: 1.4;
        }
        @media (max-width: 1200px) {
            .page-title { font-size: 22px; }
            .page-subtitle { font-size: 13px; }
        }
        @media (max-width: 992px) {
            .page-title { font-size: 20px; }
        }
        @media (max-width: 768px) {
            .page-title { font-size: 18px; }
            .page-subtitle { font-size: 12px; }
        }
        @media (max-width: 576px) {
            .page-title { font-size: 16px; }
            .page-subtitle { font-size: 11px; }
            .view-toggle {
                gap: 4px;
            }
            .view-btn {
                padding: 6px 12px;
                font-size: 11px;
            }
        }
        @media (max-width: 375px) {
            .page-title { font-size: 15px; }
            .view-btn {
                padding: 5px 10px;
                font-size: 10px;
            }
        }
        .view-toggle {
            display: flex;
            background: #f3f4f6;
            border-radius: 8px;
            padding: 4px;
        }
        .view-btn {
            border: none;
            background: transparent;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .view-btn.active {
            background: white;
            color: #111827;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .btn-export {
            background: white;
            color: #374151;
            border: 1px solid #e5e7eb;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-export:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
        }
        .stat-card-stage {
            background: white;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }
        .stat-card-stage:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
            border-color: #e5e7eb;
        }
        .stat-number-stage {
            font-size: clamp(20px, 4vw, 28px);
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }
        .stat-label-stage {
            font-size: clamp(10px, 2.5vw, 12px);
            color: #6b7280;
        }
        @media (max-width: 576px) {
            .stat-number-stage { font-size: 20px; }
            .stat-label-stage { font-size: 10px; }
            .stat-card-stage { padding: 12px; }
        }
        @media (max-width: 375px) {
            .stat-number-stage { font-size: 18px; }
            .stat-label-stage { font-size: 9px; }
        }
        .search-bar {
            background: white;
            border-radius: 8px;
            padding: 10px 16px;
            border: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .search-input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 14px;
            background: transparent;
            min-width: 200px;
        }
        @media (max-width: 576px) {
            .search-bar {
                padding: 8px 12px;
                gap: 8px;
            }
            .search-input {
                font-size: 13px;
                min-width: 150px;
            }
            .filter-btn {
                padding: 6px 10px;
                font-size: 12px;
            }
        }
        .filter-btn {
            background: white;
            border: 1px solid #e5e7eb;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            color: #374151;
            white-space: nowrap;
        }
        /* Pipeline View */
        .pipeline-container {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            padding-bottom: 16px;
            -webkit-overflow-scrolling: touch;
        }
        .pipeline-column {
            min-width: 280px;
            max-width: 280px;
            flex-shrink: 0;
        }
        @media (max-width: 576px) {
            .pipeline-column {
                min-width: 260px;
                max-width: 260px;
            }
            .pipeline-card {
                padding: 12px;
            }
            .candidate-name {
                font-size: 13px;
            }
            .card-actions {
                gap: 6px;
            }
            .btn-view {
                padding: 6px;
                font-size: 12px;
            }
            .btn-icon {
                width: 32px;
                height: 32px;
            }
        }
        .pipeline-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 12px;
        }
        .pipeline-header.submitted { background: #f3f4f6; }
        .pipeline-header.under-review { background: #dbeafe; }
        .pipeline-header.shortlisted { background: #d1fae5; }
        .pipeline-header.interview { background: #f3e8ff; }
        .pipeline-header.offer-prepared { background: #ccfbf1; }
        .pipeline-header.offer-accepted { background: #fef3c7; }
        .pipeline-header.verification { background: #fce7f3; }
        .pipeline-header.approved { background: #dcfce7; }
        .pipeline-title {
            font-size: clamp(11px, 2.5vw, 13px);
            font-weight: 600;
            color: #374151;
        }
        .pipeline-count {
            font-size: clamp(10px, 2vw, 12px);
            font-weight: 600;
            color: #6b7280;
            background: white;
            padding: 2px 8px;
            border-radius: 12px;
        }
        @media (max-width: 576px) {
            .pipeline-title { font-size: 11px; }
            .pipeline-count { font-size: 10px; padding: 2px 6px; }
            .pipeline-header { padding: 10px 12px; }
        }
        .pipeline-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }
        .card-header-row {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 12px;
        }
        .candidate-name {
            font-size: clamp(12px, 3vw, 14px);
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }
        .candidate-position {
            font-size: clamp(10px, 2.5vw, 12px);
            color: #6b7280;
            margin: 0;
        }
        .priority-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: clamp(9px, 2vw, 10px);
            font-weight: 600;
            text-transform: uppercase;
        }
        .priority-low { background: #dcfce7; color: #166534; }
        .priority-medium { background: #1f2937; color: white; }
        .priority-high { background: #ef4444; color: white; }
        .card-meta {
            font-size: clamp(10px, 2.5vw, 11px);
            color: #6b7280;
            margin-bottom: 12px;
        }
        .card-meta i {
            margin-right: 4px;
        }
        .card-meta-row {
            display: flex;
            justify-content: space-between;
            font-size: clamp(10px, 2.5vw, 11px);
            color: #6b7280;
            margin-bottom: 4px;
        }
        @media (max-width: 375px) {
            .candidate-name { font-size: 11px; }
            .candidate-position { font-size: 9px; }
            .priority-badge { font-size: 8px; padding: 2px 8px; }
            .card-meta { font-size: 9px; }
            .card-meta-row { font-size: 9px; }
        }
        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }
        .btn-view {
            flex: 1;
            background: white;
            border: 1px solid #e5e7eb;
            padding: 8px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
        }
        .btn-icon {
            width: 36px;
            height: 36px;
            border: 1px solid #e5e7eb;
            background: white;
            border-radius: 6px;
            color: #6b7280;
        }
        /* List View */
        .applications-list {
            background: white;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .list-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }
        .list-item {
            padding: 16px 20px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .list-item:last-child {
            border-bottom: none;
        }
        @media (max-width: 576px) {
            .list-item {
                padding: 12px 16px;
                gap: 12px;
            }
            .list-item > *:nth-child(2) {
                flex: 1;
                min-width: 0;
            }
            .list-item > *:nth-child(3),
            .list-item > *:nth-child(4) {
                width: calc(50% - 6px);
            }
        }
        .candidate-avatar {
            width: clamp(32px, 8vw, 40px);
            height: clamp(32px, 8vw, 40px);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: clamp(11px, 3vw, 14px);
            flex-shrink: 0;
        }
        .candidate-info-list h6 {
            font-size: clamp(12px, 3vw, 14px);
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }
        .candidate-info-list p {
            font-size: clamp(10px, 2.5vw, 12px);
            color: #6b7280;
            margin: 0;
        }
        .status-badge-stage {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: clamp(10px, 2.5vw, 11px);
            font-weight: 500;
        }
        @media (max-width: 576px) {
            .candidate-avatar { width: 36px; height: 36px; font-size: 12px; }
            .status-badge-stage { padding: 3px 8px; font-size: 10px; }
        }
        @media (max-width: 375px) {
            .candidate-avatar { width: 32px; height: 32px; font-size: 11px; }
            .candidate-info-list h6 { font-size: 11px; }
            .candidate-info-list p { font-size: 9px; }
            .status-badge-stage { font-size: 9px; padding: 2px 6px; }
        }
        .status-submitted { background: #f3f4f6; color: #374151; }
        .status-under-review { background: #dbeafe; color: #1e40af; }
        .status-shortlisted { background: #d1fae5; color: #166534; }
        .status-interview { background: #f3e8ff; color: #7c3aed; }
        .status-offer-prepared { background: #ccfbf1; color: #0f766e; }
        .status-offer-accepted { background: #fef3c7; color: #92400e; }
        .status-verification { background: #fce7f3; color: #be185d; }
        .status-approved { background: #dcfce7; color: #166534; }
        .manage-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
            background: white;
            font-size: clamp(10px, 2.5vw, 12px);
            font-weight: 500;
            color: #374151;
        }
        @media (max-width: 576px) {
            .manage-btn { padding: 5px 10px; font-size: 10px; }
        }
        @media (max-width: 375px) {
            .manage-btn { padding: 4px 8px; font-size: 9px; }
        }
        .list-meta {
            font-size: clamp(10px, 2.5vw, 12px);
            color: #6b7280;
        }
        .list-meta small {
            display: block;
            color: #9ca3af;
        }
        /* Dropdown Styling */
        .filter-btn.dropdown-toggle::after {
            display: none;
        }
        .filter-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        .filter-btn:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            border-color: #6366f1;
        }
        .filter-dropdown-menu {
            min-width: 220px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            padding: 8px 0;
            margin-top: 8px;
        }
        .filter-dropdown-item {
            padding: 10px 16px;
            font-size: 13px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.15s ease;
        }
        .filter-dropdown-item:hover {
            background: #f3f4f6;
            color: #111827;
        }
        .filter-dropdown-item.active {
            background: #eef2ff;
            color: #4f46e5;
            font-weight: 500;
        }
        .stage-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .priority-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .dropdown-header {
            padding: 8px 16px;
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .dropdown-divider {
            margin: 8px 0;
            border-color: #e5e7eb;
        }
        
        /* Professional Corporate Modal Styles */
        .status-modal .modal-dialog {
            max-width: 480px;
        }
        @media (max-width: 576px) {
            .status-modal .modal-dialog {
                max-width: 100%;
                margin: 16px;
            }
            .status-modal .modal-header {
                padding: 16px;
                gap: 10px;
            }
            .status-modal .modal-icon {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }
            .status-modal .modal-title {
                font-size: 15px;
            }
            .status-modal .modal-body {
                padding: 16px;
            }
            .status-modal .modal-footer {
                padding: 12px 16px;
            }
        }
        .status-modal .modal-content {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            background: #ffffff;
        }
        .status-modal .modal-header {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .status-modal .modal-icon {
            width: 40px;
            height: 40px;
            background: #0f172a;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
        }
        .status-modal .modal-title {
            font-size: 16px;
            font-weight: 600;
            margin: 0;
            color: #0f172a;
            letter-spacing: -0.01em;
        }
        .status-modal .modal-subtitle {
            font-size: 13px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .btn-close-custom {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            border-radius: 4px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            font-size: 14px;
        }
        .btn-close-custom:hover {
            background: #f1f5f9;
            color: #475569;
        }
        .status-modal .modal-body {
            padding: 24px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .form-label i {
            color: #64748b;
            margin-right: 6px;
        }
        .custom-select-wrapper {
            position: relative;
        }
        .custom-select {
            width: 100%;
            padding: 10px 36px 10px 12px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            transition: all 0.15s ease;
            color: #1f2937;
        }
        .custom-select:hover {
            border-color: #9ca3af;
        }
        .custom-select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .select-arrow {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 10px;
            pointer-events: none;
        }
        .custom-textarea {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background: #ffffff;
            resize: none;
            transition: all 0.15s ease;
            font-family: inherit;
            color: #1f2937;
        }
        .custom-textarea:hover {
            border-color: #9ca3af;
        }
        .custom-textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .custom-textarea::placeholder {
            color: #9ca3af;
        }
        .helper-text {
            font-size: 11px;
            color: #6b7280;
            margin-top: 6px;
            display: block;
        }
        .status-modal .modal-footer {
            padding: 16px 24px 24px 24px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            background: #fafafa;
            border-radius: 0 0 8px 8px;
        }
        .btn-cancel {
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-cancel:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        .btn-update {
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 500;
            color: #ffffff;
            background: #0f172a;
            border: 1px solid #0f172a;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
            display: flex;
            align-items: center;
        }
        .btn-update:hover {
            background: #1e293b;
            border-color: #1e293b;
        }
        .btn-update:active {
            background: #0f172a;
        }
        
        /* Subtle Modal Animation */
        .status-modal.fade .modal-dialog {
            transform: translateY(-8px);
            opacity: 0;
            transition: all 0.2s ease-out;
        }
        .status-modal.show .modal-dialog {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
                <div class="page-header mb-0">
                    <h2 class="page-title">Application Workflow</h2>
                    <p class="page-subtitle">Track and manage recruitment pipeline</p>
                </div>
                <div class="d-flex gap-2 flex-shrink-0">
                    <button class="btn-export">
                        <i class="fas fa-download me-2"></i>Export
                    </button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Submitted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Under Review</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Shortlisted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Interview Scheduled</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Offer Prepared</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Offer Accepted</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">1</div>
                    <div class="stat-label-stage">Verification Pending</div>
                </div>
                <div class="stat-card-stage">
                    <div class="stat-number-stage">0</div>
                    <div class="stat-label-stage">Approved</div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="search-bar">
                <i class="fas fa-search text-muted"></i>
                <input type="text" class="search-input" placeholder="Search applications...">
                
                <!-- All Stages Dropdown -->
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        All Stages <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <ul class="dropdown-menu filter-dropdown-menu">
                        <li><a class="dropdown-item filter-dropdown-item active" href="#"><span class="stage-dot" style="background: #6b7280;"></span>All Stages</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #9ca3af;"></span>Submitted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #3b82f6;"></span>Under Review</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #22c55e;"></span>Shortlisted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #8b5cf6;"></span>Interview Scheduled</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #14b8a6;"></span>Offer Prepared</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #f59e0b;"></span>Offer Accepted</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #ec4899;"></span>Verification Pending</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #10b981;"></span>Approved</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="stage-dot" style="background: #ef4444;"></span>Rejected</a></li>
                    </ul>
                </div>
                
                <!-- More Filters Dropdown -->
                <div class="dropdown">
                    <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-sliders-h me-2"></i>More Filters
                    </button>
                    <ul class="dropdown-menu filter-dropdown-menu dropdown-menu-end">
                        <li><h6 class="dropdown-header">Priority</h6></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #dcfce7;"></span>Low</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #1f2937;"></span>Medium</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#"><span class="priority-indicator" style="background: #ef4444;"></span>High</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header">Date Range</h6></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Last 7 days</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Last 30 days</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">This month</a></li>
                        <li><a class="dropdown-item filter-dropdown-item" href="#">Custom range</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item filter-dropdown-item text-danger" href="#"><i class="fas fa-times-circle me-2"></i>Clear all filters</a></li>
                    </ul>
                </div>
            </div>

            <!-- Applications List -->
            <div id="listView" class="applications-list">
                <div class="list-header">Applications List</div>
                <div class="list-header text-muted">Showing 8 applications</div>
                
                @php
                    $listCandidates = [
                        ['name' => 'Sarah Johnson', 'position' => 'Senior Software Engineer', 'initials' => 'SJ', 'color' => '#8b5cf6', 'applied' => '2026-02-15', 'updated' => '2026-02-20', 'recruiter' => 'Jane Doe', 'status' => 'interview', 'status_label' => 'Interview Scheduled', 'priority' => 'high'],
                        ['name' => 'Michael Chen', 'position' => 'Product Manager', 'initials' => 'MC', 'color' => '#3b82f6', 'applied' => '2026-02-14', 'updated' => '2026-02-21', 'recruiter' => 'Jane Smith', 'status' => 'offer-prepared', 'status_label' => 'Offer Prepared', 'priority' => 'high'],
                        ['name' => 'Emma Wilson', 'position' => 'UX Designer', 'initials' => 'EW', 'color' => '#10b981', 'applied' => '2026-02-18', 'updated' => '2026-02-19', 'recruiter' => 'John Doe', 'status' => 'under-review', 'status_label' => 'Under Review', 'priority' => 'medium'],
                        ['name' => 'David Brown', 'position' => 'DevOps Engineer', 'initials' => 'DB', 'color' => '#f59e0b', 'applied' => '2026-02-17', 'updated' => '2026-02-20', 'recruiter' => 'John Lee', 'status' => 'shortlisted', 'status_label' => 'Shortlisted', 'priority' => 'high'],
                        ['name' => 'Lisa Anderson', 'position' => 'Data Scientist', 'initials' => 'LA', 'color' => '#ef4444', 'applied' => '2026-02-20', 'updated' => '2026-02-20', 'recruiter' => 'Unassigned', 'status' => 'submitted', 'status_label' => 'Submitted', 'priority' => 'low'],
                    ];
                @endphp

                @foreach($listCandidates as $candidate)
                <div class="list-item">
                    <div class="candidate-avatar" style="background: {{ $candidate['color'] }};">
                        {{ $candidate['initials'] }}
                    </div>
                    <div class="candidate-info-list flex-grow-1">
                        <h6>{{ $candidate['name'] }}</h6>
                        <p>{{ $candidate['position'] }}</p>
                    </div>
                    <div class="list-meta d-none d-md-block">
                        Applied: {{ $candidate['applied'] }}
                        <small>Updated: {{ $candidate['updated'] }}</small>
                    </div>
                    <div class="d-none d-md-block">
                        {{ $candidate['recruiter'] }}
                    </div>
                    <span class="status-badge-stage status-{{ $candidate['status'] }}">{{ $candidate['status_label'] }}</span>
                    <span class="priority-badge priority-{{ $candidate['priority'] }}">{{ $candidate['priority'] }}</span>
                    <button class="manage-btn" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-candidate-name="{{ $candidate['name'] }}" data-candidate-position="{{ $candidate['position'] }}" data-candidate-status="{{ $candidate['status'] }}">Manage</button>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <!-- Update Application Status Modal -->
    <div class="modal fade status-modal" id="updateStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="modal-icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <div>
                        <h5 class="modal-title">Update Application Status</h5>
                        <p class="modal-subtitle" id="modalCandidateInfo">Candidate Name - Position</p>
                    </div>
                    <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="updateStatusForm">
                        <div class="form-group">
                            <label class="form-label">Change Stage</label>
                            <div class="custom-select-wrapper">
                                <select class="custom-select" id="stageSelect">
                                    <option value="submitted">Submitted</option>
                                    <option value="under-review">Under Review</option>
                                    <option value="shortlisted">Shortlisted</option>
                                    <option value="interview">Interview Scheduled</option>
                                    <option value="offer-prepared">Offer Prepared</option>
                                    <option value="offer-accepted">Offer Accepted</option>
                                    <option value="verification">Verification Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <i class="fas fa-chevron-down select-arrow"></i>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Add Comment</label>
                            <textarea class="custom-textarea" id="commentText" rows="3" placeholder="Add notes about this status change..."></textarea>
                            <small class="helper-text">This comment will be visible to the candidate and HR team</small>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn-update" id="updateStatusBtn">Update Status</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Handle manage button clicks
        document.querySelectorAll('.manage-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const name = this.dataset.candidateName;
                const position = this.dataset.candidatePosition;
                const status = this.dataset.candidateStatus;
                
                // Update modal content with null checks
                const modalInfo = document.getElementById('modalCandidateInfo');
                const stageSelect = document.getElementById('stageSelect');
                const commentText = document.getElementById('commentText');
                
                if (modalInfo) modalInfo.textContent = name + ' - ' + position;
                if (stageSelect) stageSelect.value = status;
                if (commentText) commentText.value = '';
            });
        });
        
        // Handle update status button
        const updateStatusBtn = document.getElementById('updateStatusBtn');
        if (updateStatusBtn) {
            updateStatusBtn.addEventListener('click', function() {
                const stageSelect = document.getElementById('stageSelect');
                const commentText = document.getElementById('commentText');
                
                const stage = stageSelect ? stageSelect.value : '';
                const comment = commentText ? commentText.value : '';
                
                // Here you would typically send an AJAX request to update the status
                console.log('Updating status to:', stage, 'Comment:', comment);
                
                // Close the modal
                const updateStatusModal = document.getElementById('updateStatusModal');
                if (updateStatusModal && typeof bootstrap !== 'undefined') {
                    const modal = bootstrap.Modal.getInstance(updateStatusModal);
                    if (modal) modal.hide();
                }
                
                // Show success message (optional)
                alert('Status updated successfully!');
            });
        }
    </script>
</body>
</html>
