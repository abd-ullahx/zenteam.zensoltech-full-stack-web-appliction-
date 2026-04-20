<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Manual Attendance | ZenTeams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <style>
        /* Mobile Responsive Fixes */
        @media (max-width: 768px) {
            .alert-box {
                flex-direction: column !important;
                gap: 10px !important;
                padding: 15px !important;
            }
            .alert-icon {
                width: 36px !important;
                height: 36px !important;
            }
            .alert-content strong {
                font-size: 14px !important;
            }
            .alert-content p {
                font-size: 12px !important;
            }
            .main-card {
                padding: 20px !important;
                margin: 0 !important;
            }
            .image-wrapper {
                width: 100px !important;
                height: 100px !important;
            }
            .card-title {
                font-size: 16px !important;
            }
            .card-description {
                font-size: 13px !important;
            }
            .card-description br {
                display: none !important;
            }
            .btn-apply {
                width: 100% !important;
                font-size: 14px !important;
                padding: 12px 20px !important;
            }
        }
        @media (max-width: 576px) {
            .main-content {
                padding: 15px !important;
            }
            .h3 {
                font-size: 18px !important;
            }
        }
    </style>
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">Apply Manual Attendance</h1>
            </div>

            <!-- Important Instructions Alert -->
            <div class="alert-box">
                <div class="alert-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div class="alert-content">
                    <strong>Important Instructions</strong>
                    <p>Manual attendance can only be applied for missed check-ins/check-outs due to system errors or technical issues. You must provide a valid reason and supporting evidence. Applications will be verified by your department head.</p>
                </div>
            </div>

            <!-- Main Content Card -->
            <div class="main-card">
                <!-- Circular Image -->
                <div class="image-wrapper">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=400&h=400&fit=crop" alt="Manual Attendance">
                </div>

                <!-- Title and Description -->
                <h5 class="card-title">Submit Manual Attendance Request</h5>
                <p class="card-description">Fill out the manual attendance form with date, time,<br>and reason for the request</p>

                <!-- Apply Button -->
                <button class="btn-apply" data-bs-toggle="modal" data-bs-target="#manualAttendanceModal">
                    <i class="far fa-calendar-check"></i>Apply Manual Attendance
                </button>
            </div>
        </div>
    </main>

    <!-- Manual Attendance Modal -->
    <div class="modal fade" id="manualAttendanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Manual Attendance Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('employee.apply-manual-attendance.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Date -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" placeholder="mm/dd/yyyy" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Attendance Type -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Attendance Type <span class="text-danger">*</span></label>
                            <select name="attendance_type" class="form-select @error('attendance_type') is-invalid @enderror" required>
                                <option value="" disabled selected>Select attendance type</option>
                                <option value="missed_check_in">Missed Check-in</option>
                                <option value="missed_check_out">Missed Check-out</option>
                                <option value="missed_both">Missed Both</option>
                            </select>
                            @error('attendance_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Check-In and Check-Out Time -->
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-semibold small">Check-In Time <span class="text-danger">*</span></label>
                                <input type="time" name="check_in_time" class="form-control @error('check_in_time') is-invalid @enderror" required>
                                @error('check_in_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-semibold small">Check-Out Time <span class="text-danger">*</span></label>
                                <input type="time" name="check_out_time" class="form-control @error('check_out_time') is-invalid @enderror" required>
                                @error('check_out_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Reason -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Reason for Manual Entry <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="3" placeholder="Please explain why manual attendance is required..." required></textarea>
                            @error('reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Warning Note -->
                        <div class="alert alert-warning py-2 px-3 mb-4 small">
                            <strong>Note:</strong> False or fraudulent requests may result in disciplinary action. Please ensure all information is accurate.
                        </div>
                        
                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary w-50">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Page Styling */
        body {
            background: #f5f5f5;
        }
        
        .main-content {
            background: #f5f5f5;
            min-height: calc(100vh - 60px);
        }

        /* Alert Box - Yellow/Cream */
        .alert-box {
            background: #fffbeb;
            border: 1px solid #fcd34d;
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 40px;
        }
        .alert-icon {
            color: #f59e0b;
            font-size: 18px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        .alert-content strong {
            display: block;
            color: #92400e;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .alert-content p {
            color: #a16207;
            font-size: 13px;
            margin: 0;
            line-height: 1.5;
        }

        /* Main Card */
        .main-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            padding: 60px 40px;
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Circular Image */
        .image-wrapper {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto 30px;
            border: 4px solid #e0e7ff;
            background: #eef2ff;
        }
        .image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Card Title */
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .card-description {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        /* Apply Button - Blue */
        .btn-apply {
            background: #1e40af;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-apply:hover {
            background: #1e3a8a;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.3);
        }
        .btn-apply i {
            font-size: 16px;
        }
    </style>
    @stack('scripts')
</body>
</html>
