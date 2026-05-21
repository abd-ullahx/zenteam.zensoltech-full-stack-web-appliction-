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
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <title>Zen Teams | Admin Settings</title>
</head>
<body class="bg-dashboard">
    @include('Admin.header')
    @include('Admin.partials.flash-messages')
    
    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Settings</h1>
                    <p class="text-secondary small mb-0">Configure system-wide settings and preferences</p>
                </div>
            </div>

            <form action="{{ route('admin.setting.update') }}" method="POST">
                @csrf
                @php
                    $workingDays = explode(',', $settings['working_days'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat');
                @endphp

            <!-- Organization Details -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-2 bg-primary bg-opacity-10 rounded-3 me-3">
                            <i class="fas fa-building text-primary"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-semibold">Organization Details</h5>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold small text-uppercase">Organization Name</label>
                            <input type="text" name="org_name" value="{{ $settings['org_name'] ?? 'ZenTeams' }}" class="form-control" required />
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-uppercase">Address</label>
                            <input type="text" name="address" value="{{ $settings['address'] ?? 'City Square, R-7 Office Khadim Ali Rd, Sialkot' }}" class="form-control" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Phone</label>
                            <input type="text" name="phone" value="{{ $settings['phone'] ?? '+92 300 0000000' }}" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Email</label>
                            <input type="email" name="email" value="{{ $settings['email'] ?? 'info@zenteams.com' }}" class="form-control" required />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Working Hours -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-2 bg-success bg-opacity-10 rounded-3 me-3">
                            <i class="fas fa-clock text-success"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-semibold">Working Hours</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Shift Start Time</label>
                            <input type="time" name="shift_start" value="{{ $settings['shift_start'] ?? '09:15' }}" class="form-control" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Shift End Time</label>
                            <input type="time" name="shift_end" value="{{ $settings['shift_end'] ?? '18:00' }}" class="form-control" required />
                        </div>
                    </div>

                    <div>
                        <label class="form-label fw-semibold small">Working Days</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="working_days[]" value="{{ $day }}" 
                                    {{ in_array($day, $workingDays) ? 'checked' : '' }} id="{{ strtolower($day) }}">
                                <label class="form-check-label" for="{{ strtolower($day) }}">{{ $day }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>





            <!-- Save Buttons -->
            <div class="d-flex justify-content-end gap-3 mb-5">
                <button type="submit" name="action" value="save" class="btn btn-outline-primary px-4 py-2.5 fw-bold rounded-pill">
                    <i class="fas fa-save me-2"></i>Apply Changes
                </button>
                <button type="submit" name="action" value="notify" class="btn btn-primary px-4 py-2.5 fw-bold rounded-pill shadow">
                    <i class="fas fa-bullhorn me-2"></i>Notify Staff
                </button>
            </div>
            </form>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
