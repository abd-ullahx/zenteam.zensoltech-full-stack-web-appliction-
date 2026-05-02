<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>Zen Teams | Mark Attendance</title>
</head>
<body class="bg-dashboard">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')
    <main class="main-content">
        <div class="container-fluid py-4">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 64px; height: 64px;">
                                    <i class="far fa-calendar-check fa-2x text-info"></i>
                                </div>
                                <h4 class="fw-bold text-dark">Manual Attendance Entry</h4>
                                <p class="text-muted small mb-0">For missed check-ins or corrections</p>
                            </div>

                            <form>
                                <div class="mb-3">
                                    <label class="form-label small text-uppercase fw-bold">Date</label>
                                    <input type="date" class="form-control" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-uppercase fw-bold">Check In Time</label>
                                    <input type="time" class="form-control" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-uppercase fw-bold">Check Out Time</label>
                                    <input type="time" class="form-control" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small text-uppercase fw-bold">Reason</label>
                                    <textarea rows="3" placeholder="Enter reason for manual entry" class="form-control"></textarea>
                                </div>

                                <button type="submit" class="btn btn-info w-100 text-white fw-semibold mb-3">
                                    Submit Manual Entry
                                </button>

                                <div class="alert alert-warning py-2 text-center mb-0">
                                    <small class="fst-italic">
                                        Manual entries require manager approval
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attendance Table -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="fw-bold mb-0">Recent Attendance</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="bg-light text-muted text-uppercase small">
                                        <tr>
                                            <th class="py-3 px-4">Date</th>
                                            <th class="py-3 px-4">Check In</th>
                                            <th class="py-3 px-4">Check Out</th>
                                            <th class="py-3 px-4">Total Hours</th>
                                            <th class="py-3 px-4 text-end">Type</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="py-3 px-4 fw-medium">Today</td>
                                            <td class="py-3 px-4 text-muted">--</td>
                                            <td class="py-3 px-4 text-muted">--</td>
                                            <td class="py-3 px-4 text-muted">--</td>
                                            <td class="py-3 px-4 text-end">
                                                <span class="badge bg-info-subtle text-info rounded-pill">Auto</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 px-4">
                                                <div class="fw-medium">Mon</div>
                                                <small class="text-muted">Mar 24</small>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div>09:00</div>
                                                <small class="text-primary fw-bold">AM</small>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div>06:00</div>
                                                <small class="text-primary fw-bold">PM</small>
                                            </td>
                                            <td class="py-3 px-4 text-warning fw-medium">9.0 hrs</td>
                                            <td class="py-3 px-4 text-end">
                                                <span class="badge bg-info-subtle text-info rounded-pill">Auto</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-3 px-4">
                                                <div class="fw-medium">Fri</div>
                                                <small class="text-muted">Mar 21</small>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div>09:30</div>
                                                <small class="text-primary fw-bold">AM</small>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div>06:15</div>
                                                <small class="text-primary fw-bold">PM</small>
                                            </td>
                                            <td class="py-3 px-4 text-warning fw-medium">8.8 hrs</td>
                                            <td class="py-3 px-4 text-end">
                                                <span class="badge bg-info-subtle text-info rounded-pill">Manual</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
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