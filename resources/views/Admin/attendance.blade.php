<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | Attendance Control</title>
</head>
<body>
    @include('Admin.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 animate__animated animate__fadeIn">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Attendance Control</h1>
                    <p class="text-secondary small mb-0">Monitor and manage employee attendance</p>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 animate__animated animate__fadeIn">
                <div class="card-body p-3">
                    <form action="{{ route('admin.attendance') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="input-group input-group-premium d-flex align-items-center bg-white rounded-pill overflow-hidden shadow-sm">
                                    <span class="input-group-text bg-transparent border-0 pe-1">
                                        <i class="fas fa-search text-muted"></i>
                                    </span>
                                    <input type="text" name="search" class="form-control border-0 ps-2 shadow-none" placeholder="Search employee..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-premium d-flex align-items-center bg-white rounded-pill overflow-hidden shadow-sm">
                                    <span class="input-group-text bg-transparent border-0 pe-1">
                                        <i class="fas fa-calendar-alt text-muted"></i>
                                    </span>
                                    <input type="date" name="date" class="form-control border-0 ps-2 shadow-none" value="{{ request('date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group input-group-premium d-flex align-items-center bg-white rounded-pill overflow-hidden shadow-sm">
                                    <span class="input-group-text bg-transparent border-0 pe-1">
                                        <i class="fas fa-info-circle text-muted"></i>
                                    </span>
                                    <select name="status" class="form-select border-0 ps-2 shadow-none">
                                        <option value="">All Status</option>
                                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold h-100 shadow-sm">
                                    <i class="fas fa-filter me-2"></i>Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Attendance Table -->
            <div class="card border-0 shadow-sm rounded-4 animate__animated animate__fadeInUp">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="fw-bold mb-0 text-dark">Attendance Records</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-premium mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Employee</th>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Location</th>
                                    <th class="pe-4 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $record)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px; font-weight: 600;">
                                                {{ substr($record->user->name ?? 'U', 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $record->user->name ?? 'Unknown' }}</div>
                                                <div class="small text-secondary">{{ $record->user->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-dark fw-semibold">{{ \Carbon\Carbon::parse($record->date)->format('M d, Y') }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium {{ $record->check_in ? 'text-primary' : 'text-muted' }}">
                                            <i class="fas fa-sign-in-alt me-1"></i>{{ $record->check_in ? \Carbon\Carbon::parse($record->check_in)->timezone('Asia/Karachi')->format('g:i A') : '--:--' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-medium {{ $record->check_out ? 'text-primary' : 'text-muted' }}">
                                            <i class="fas fa-sign-out-alt me-1"></i>{{ $record->check_out ? \Carbon\Carbon::parse($record->check_out)->timezone('Asia/Karachi')->format('g:i A') : '--:--' }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small text-secondary">
                                            <i class="fas fa-map-marker-alt me-1"></i>Office
                                        </div>
                                    </td>
                                    <td class="pe-4 text-end">
                                        @if($record->status === 'present')
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>Present
                                            </span>
                                        @elseif($record->status === 'absent')
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i>Absent
                                            </span>
                                        @elseif($record->status === 'late')
                                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2">
                                                <i class="fas fa-clock me-1"></i>Late
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2">
                                                {{ ucfirst($record->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="fas fa-clipboard-list fa-3x mb-3 opacity-50"></i>
                                        <p>No attendance records found.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="p-3 border-top bg-white rounded-bottom-4">
                    {{ $attendances->links('pagination::bootstrap-5') }}
                </div>
            </div>

            <!-- Geo-fence Configuration -->
            <div class="card border-0 shadow-sm rounded-4 mt-4 animate__animated animate__fadeInUp" style="animation-delay: 0.1s;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-dark">Geo-fence Configuration</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="card bg-light border-0 rounded-4">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center gap-2 text-primary fw-bold mb-2" style="font-size: 1.1rem;">
                                        <i class="fas fa-map-marker-alt fa-lg"></i> Main Office
                                    </div>
                                    <p class="text-secondary mb-1">City Square, R-7 Office Khadim Ali Rd, near Model Town, next to Dr. Saucy, Kotli Behram, Sialkot, 51310, Pakistan</p>
                                    <p class="text-muted small mb-0 fw-semibold"><i class="fas fa-draw-polygon me-1"></i>Radius: 50 meters</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
