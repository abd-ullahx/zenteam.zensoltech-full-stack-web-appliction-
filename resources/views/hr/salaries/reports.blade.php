@extends('layouts.hr')

@section('title', 'ZenTeams | Salary Reports')

@push('styles')
<style>
    .report-stats-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    .report-stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .report-stats-value {
        font-size: 26px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 4px;
    }
    .report-stats-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .custom-table-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
    }
    .hover-lift {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    @media print {
        body * {
            visibility: hidden;
        }
        #printableArea, #printableArea * {
            visibility: visible;
        }
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="animate__animated animate__fadeIn" id="printableArea">
    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3 no-print">
        <div class="page-header mb-0">
            <h2 class="page-title fw-bold text-dark" style="font-size: 26px;">Monthly Salary Reports</h2>
            <p class="page-subtitle text-secondary">Historical payroll audit reports and paid salary distributions.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold hover-lift bg-white" onclick="window.print()">
                <i class="fas fa-print me-2"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white no-print">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label text-secondary fw-bold small text-uppercase">Select Month</label>
                <input type="month" id="reportMonth" class="form-control rounded-3" value="{{ $selectedMonth }}">
            </div>
            <div class="col-md-3">
                <label class="form-label text-secondary fw-bold small text-uppercase">Search Employee</label>
                <div class="position-relative">
                    <input type="text" id="reportSearch" class="form-control rounded-3 ps-5" placeholder="Name, email, or ID...">
                    <i class="fas fa-search position-absolute text-muted" style="left: 16px; top: 13px;"></i>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label text-secondary fw-bold small text-uppercase">Department</label>
                <select id="reportDept" class="form-select rounded-3">
                    <option value="all">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}">{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-secondary fw-bold small text-uppercase">Status</label>
                <select id="reportStatus" class="form-select rounded-3">
                    <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Paid Payouts Only</option>
                    <option value="approved" {{ $status == 'approved' ? 'selected' : '' }}>Approved (Unpaid)</option>
                    <option value="draft" {{ $status == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="all" {{ $status == 'all' ? 'selected' : '' }}>All Records</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="report-stats-card">
                <div class="report-stats-label">Total Payout</div>
                <div class="report-stats-value text-success" id="statPaid">PKR {{ number_format($stats['total_paid'], 0) }}</div>
                <span class="text-secondary small">Paid net salaries sum</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="report-stats-card">
                <div class="report-stats-label">Total Deductions</div>
                <div class="report-stats-value text-danger" id="statDeductions">PKR {{ number_format($stats['total_deductions'], 0) }}</div>
                <span class="text-secondary small">Leave penalty cuts</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="report-stats-card">
                <div class="report-stats-label">Total Paid Staff</div>
                <div class="report-stats-value text-primary" id="statEmployees">{{ $stats['total_employees'] }}</div>
                <span class="text-secondary small">Staff in target group</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="report-stats-card">
                <div class="report-stats-label">Average Net Payout</div>
                <div class="report-stats-value text-info" id="statAvg">PKR {{ number_format($stats['avg_net_salary'], 0) }}</div>
                <span class="text-secondary small">Per-employee payout</span>
            </div>
        </div>
    </div>

    <!-- Report Title for Print -->
    <div class="d-none d-print-block mb-4">
        <div class="text-center">
            <h2 class="fw-bold mb-1">Monthly Salary Payouts Report</h2>
            <h5 class="text-secondary" id="printMonthName">Month: {{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('F Y') }}</h5>
            <small class="text-muted">Generated by ZenTeams HR System on {{ now()->format('Y-m-d h:i A') }}</small>
        </div>
        <hr>
    </div>

    <!-- Report Table -->
    <div class="custom-table-card">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size: 14px;">
                <thead class="table-light text-secondary">
                    <tr>
                        <th class="ps-4">Employee</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Base Salary</th>
                        <th>Deductions</th>
                        <th>Net Paid</th>
                        <th>Status</th>
                        <th>Paid Date</th>
                        <th class="no-print">Action</th>
                    </tr>
                </thead>
                <tbody id="reportTableBody">
                    @include('hr.salaries.partials.report_table_rows', ['salaries' => $salaries])
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- PAYROLL RECORD DETAILS / BREAKDOWN MODAL -->
<div class="modal fade" id="breakdownModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-light p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-1" style="color: #0F172A;">Salary Breakdown & Attendance</h5>
                    <p class="text-secondary small mb-0">Detailed view of calculations and leave overlaps</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <label class="text-secondary extra-small fw-bold text-uppercase mb-1" style="font-size: 11px;">Employee Information</label>
                            <div class="fw-bold text-dark" id="bdEmployeeName">John Doe</div>
                            <div class="text-secondary small" id="bdEmployeeId">EMP001</div>
                            <div class="text-secondary small mt-1"><i class="fas fa-briefcase me-1"></i> <span id="bdEmployeeDept">Engineering</span> | <span id="bdEmployeePos">Software Engineer</span></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 h-100 border">
                            <label class="text-secondary extra-small fw-bold text-uppercase mb-1" style="font-size: 11px;">Payroll Month</label>
                            <div class="fw-bold text-dark text-uppercase" id="bdMonth">June 2026</div>
                            <div class="text-secondary small" id="bdDaysInMonth">30 Days in Month</div>
                            <div class="text-secondary small mt-1"><i class="fas fa-user-check me-1"></i> Processed By: <span id="bdProcessedBy">N/A</span></div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-calendar-alt me-2 text-primary"></i> Approved Leaves This Month</h6>
                <div class="table-responsive mb-4 border rounded-3 overflow-hidden">
                    <table class="table table-sm align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-secondary">
                            <tr>
                                <th class="ps-3">Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Total Days</th>
                                <th>Days Overlapping Month</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody id="bdLeavesTableBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-bold text-dark mb-3"><i class="fas fa-file-invoice-dollar me-2 text-primary"></i> Calculation Breakdown</h6>
                <div class="bg-light rounded-3 p-4 border">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <label class="text-secondary small d-block">Base Salary</label>
                            <span class="fw-bold text-dark fs-5" id="bdBaseSalary">PKR 0</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="text-secondary small d-block">Leaves Allowed</label>
                            <span class="fw-bold text-success fs-5">2 Days</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="text-secondary small d-block">Leaves Taken (Overlap)</label>
                            <span class="fw-bold text-dark fs-5" id="bdLeavesTaken">0 Days</span>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="text-secondary small d-block">Deducted Leaves</label>
                            <span class="fw-bold text-danger fs-5" id="bdUnpaidLeaves">0 Days</span>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="text-secondary small d-block">Daily Rate (Base Salary / Days)</label>
                            <span class="fw-semibold text-dark" id="bdDailyRate">PKR 0 / Day</span>
                        </div>
                        <div class="col-6 text-end">
                            <label class="text-secondary small d-block">Total Calculated Deduction</label>
                            <span class="fw-bold text-danger fs-6" id="bdDeductionAmount">-PKR 0</span>
                        </div>
                    </div>
                    <hr class="my-3 bg-primary" style="height: 2px; opacity: 0.15;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark fs-5">Net Payable Salary:</span>
                        <span class="fw-extrabold text-primary fs-4" id="bdNetSalary" style="font-weight: 800;">PKR 0</span>
                    </div>
                </div>

                <div class="mt-4" id="bdNotesSection" style="display: none;">
                    <label class="text-secondary fw-bold small text-uppercase">Payroll Notes / Adjustments Reason</label>
                    <div class="p-3 bg-light rounded-3 border italic" id="bdNotesContent" style="font-style: italic;"></div>
                </div>
            </div>
            <div class="modal-footer border-top border-light p-4">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const monthSelector = document.getElementById('reportMonth');
        const searchInput = document.getElementById('reportSearch');
        const deptSelector = document.getElementById('reportDept');
        const statusSelector = document.getElementById('reportStatus');

        function fetchReportData() {
            const month = monthSelector.value;
            const search = searchInput.value;
            const dept = deptSelector.value;
            const status = statusSelector.value;

            const url = new URL('{{ route('hr.salaries.reports') }}');
            url.searchParams.append('month', month);
            url.searchParams.append('search', search);
            url.searchParams.append('department', dept);
            url.searchParams.append('status', status);

            const tbody = document.getElementById('reportTableBody');
            tbody.style.opacity = '0.5';

            fetch(url, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(res => {
                tbody.style.opacity = '1';
                if (res.success) {
                    tbody.innerHTML = res.html;

                    // Update Stats
                    document.getElementById('statPaid').textContent = 'PKR ' + numberFormat(res.stats.total_paid);
                    document.getElementById('statDeductions').textContent = 'PKR ' + numberFormat(res.stats.total_deductions);
                    document.getElementById('statEmployees').textContent = res.stats.total_employees;
                    document.getElementById('statAvg').textContent = 'PKR ' + numberFormat(res.stats.avg_net_salary);

                    // Update Print Title Month
                    const parsedDate = new Date(month + '-02');
                    const monthText = parsedDate.toLocaleString('en-US', { month: 'long', year: 'numeric' });
                    document.getElementById('printMonthName').textContent = 'Month: ' + monthText;
                }
            })
            .catch(error => {
                console.error('Error fetching salary report:', error);
                tbody.style.opacity = '1';
            });
        }

        // Bind filter event handlers
        monthSelector.addEventListener('change', fetchReportData);
        deptSelector.addEventListener('change', fetchReportData);
        statusSelector.addEventListener('change', fetchReportData);

        let searchTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(fetchReportData, 500);
        });
    });

    function numberFormat(val) {
        return parseFloat(val).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    // Reuse breakdown modal function
    function viewBreakdown(salaryId) {
        fetch('{{ url('hr/salaries') }}/' + salaryId + '/details')
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    const sal = res.salary;
                    
                    document.getElementById('bdEmployeeName').textContent = res.employee.name;
                    document.getElementById('bdEmployeeId').textContent = 'ID: ' + res.employee.employee_id;
                    document.getElementById('bdEmployeeDept').textContent = res.employee.department;
                    document.getElementById('bdEmployeePos').textContent = res.employee.position;
                    
                    const mDate = new Date(sal.month + '-02');
                    const mName = mDate.toLocaleString('en-US', { month: 'long', year: 'numeric' });
                    document.getElementById('bdMonth').textContent = mName;
                    document.getElementById('bdDaysInMonth').textContent = res.days_in_month + ' Days in Month';
                    document.getElementById('bdProcessedBy').textContent = res.processed_by_name || 'N/A';

                    const tbody = document.getElementById('bdLeavesTableBody');
                    tbody.innerHTML = '';
                    
                    if (res.leaves.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">No leaves taken this month.</td></tr>';
                    } else {
                        res.leaves.forEach(l => {
                            tbody.innerHTML += `
                                <tr>
                                    <td class="ps-3 fw-bold">${l.type}</td>
                                    <td>${l.start_date}</td>
                                    <td>${l.end_date}</td>
                                    <td>${l.total_days}</td>
                                    <td class="text-primary fw-bold">${l.overlap_days}</td>
                                    <td>${l.reason || '-'}</td>
                                </tr>
                            `;
                        });
                    }

                    document.getElementById('bdBaseSalary').textContent = 'PKR ' + numberFormat(sal.base_salary);
                    document.getElementById('bdLeavesTaken').textContent = sal.taken_leaves + ' Days';
                    document.getElementById('bdUnpaidLeaves').textContent = sal.unpaid_leaves + ' Days';
                    
                    const dailyRate = sal.base_salary / res.days_in_month;
                    document.getElementById('bdDailyRate').textContent = 'PKR ' + numberFormat(dailyRate) + ' / Day';
                    document.getElementById('bdDeductionAmount').textContent = '-PKR ' + numberFormat(sal.deductions);
                    document.getElementById('bdNetSalary').textContent = 'PKR ' + numberFormat(sal.net_salary);

                    const notesSec = document.getElementById('bdNotesSection');
                    if (sal.notes) {
                        notesSec.style.display = 'block';
                        document.getElementById('bdNotesContent').textContent = sal.notes;
                    } else {
                        notesSec.style.display = 'none';
                    }

                    const myModal = new bootstrap.Modal(document.getElementById('breakdownModal'));
                    myModal.show();
                }
            });
    }
</script>
@endpush
