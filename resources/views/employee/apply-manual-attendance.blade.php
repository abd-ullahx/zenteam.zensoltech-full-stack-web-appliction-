<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply Manual Attendance | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">Apply Manual Attendance</h1>
            </div>

            <!-- Important Instructions Alert -->
            <div class="alert rounded-4 p-3 mb-4" style="background: #FEFCE8; border: 1px solid #FDE68A; color: #92400E;">
                <div class="d-flex align-items-start gap-2">
                    <i class="fas fa-exclamation-circle mt-1"></i>
                    <div>
                        <strong class="d-block mb-1">Important Instructions</strong>
                        <small style="color: #A16207;">Manual attendance can only be applied for missed check-ins/check-outs due to system errors or technical issues. You must provide a valid reason and supporting evidence. Applications will be verified by your department head.</small>
                    </div>
                </div>
            </div>

            <!-- Main Content Card -->
            <div class="card border-0 rounded-4 p-4 p-lg-5 text-center" style="background: white;">
                <!-- Circular Image -->
                <div class="mx-auto mb-4" style="width: 160px; height: 160px; border-radius: 50%; overflow: hidden; background: #E0E7FF; display: flex; align-items: center; justify-content: center;">
                    <img src="https://images.unsplash.com/photo-1506784983877-45594efa4cbe?w=400&h=400&fit=crop" alt="Manual Attendance" style="width: 100%; height: 100%; object-fit: cover;">
                </div>

                <!-- Title and Description -->
                <h5 class="fw-semibold mb-2">Submit Manual Attendance Request</h5>
                <p class="text-secondary mb-4" style="font-size: 0.9rem;">Fill out the manual attendance form with date, time, and<br>reason for the request</p>

                <!-- Apply Button -->
                <div class="text-center">
                    <button class="btn btn-primary px-4 py-2" data-bs-toggle="modal" data-bs-target="#manualAttendanceModal" style="width: 220px;">
                        <i class="fas fa-calendar-check me-2"></i>Apply Manual Attendance
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Manual Attendance Modal -->
    <div class="modal fade" id="manualAttendanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4" style="background: white;">
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title fw-semibold">Apply Manual Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-0">
                    <form>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Date</label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Check-in Time</label>
                            <input type="time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Check-out Time</label>
                            <input type="time" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary small">Reason</label>
                            <textarea class="form-control" rows="3" placeholder="Enter reason for manual attendance request..." required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-secondary small">Supporting Evidence (Optional)</label>
                            <input type="file" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
