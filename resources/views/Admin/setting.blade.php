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
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Organization Name</label>
                            <input type="text" value="ZenTeams" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Tax ID</label>
                            <input type="text" value="12-3456789" class="form-control" />
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-uppercase">Address</label>
                            <input type="text" value="123 Business Street, City, State 12345" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Phone</label>
                            <input type="text" value="+1 (555) 123-4567" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-uppercase">Email</label>
                            <input type="email" value="info@zenteams.com" class="form-control" />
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
                            <label class="form-label fw-semibold small">Start Time</label>
                            <input type="text" value="09:00 AM" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">End Time</label>
                            <input type="text" value="05:00 PM" class="form-control" />
                        </div>
                    </div>

                    <div>
                        <label class="form-label fw-semibold small">Working Days</label>
                        <div class="d-flex flex-wrap gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked id="mon">
                                <label class="form-check-label" for="mon">Mon</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked id="tue">
                                <label class="form-check-label" for="tue">Tue</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked id="wed">
                                <label class="form-check-label" for="wed">Wed</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked id="thu">
                                <label class="form-check-label" for="thu">Thu</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" checked id="fri">
                                <label class="form-check-label" for="fri">Fri</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sat">
                                <label class="form-check-label" for="sat">Sat</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="sun">
                                <label class="form-check-label" for="sun">Sun</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Office Locations -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-2 bg-info bg-opacity-10 rounded-3 me-3">
                            <i class="fas fa-map-marker-alt text-info"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-semibold">Office Locations</h5>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-bold mb-1">Main Office</h6>
                                            <p class="text-secondary small mb-1">123 Business Street, City</p>
                                            <p class="text-muted small mb-0">Radius: 100 meters</p>
                                        </div>
                                        <button class="btn btn-link btn-sm text-primary p-0">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-bold mb-1">Branch Office</h6>
                                            <p class="text-secondary small mb-1">456 Commerce Avenue, City</p>
                                            <p class="text-muted small mb-0">Radius: 100 meters</p>
                                        </div>
                                        <button class="btn btn-link btn-sm text-primary p-0">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-outline-primary w-100 border-dashed">
                        <i class="fas fa-plus me-2"></i>Add New Location
                    </button>
                </div>
            </div>

            <!-- Notification Settings -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-2 bg-warning bg-opacity-10 rounded-3 me-3">
                            <i class="fas fa-bell text-warning"></i>
                        </div>
                        <h5 class="card-title mb-0 fw-semibold">Notification Settings</h5>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">Email Notifications</h6>
                            <p class="text-secondary small mb-0">Receive email alerts for important events</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 mb-3">
                        <div>
                            <h6 class="fw-bold mb-1">Approval Notifications</h6>
                            <p class="text-secondary small mb-0">Get notified about pending approvals</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 border rounded-3">
                        <div>
                            <h6 class="fw-bold mb-1">System Alerts</h6>
                            <p class="text-secondary small mb-0">Receive critical system alerts</p>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" checked>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="d-flex justify-content-end">
                <button class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
