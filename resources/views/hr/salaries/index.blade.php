@extends('layouts.hr')

@section('title', 'ZenTeams | Salary Management')

@push('styles')
<style>
    /* Premium accents */
    .salary-stats-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        border: 1px solid #f1f5f9;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .salary-stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .salary-stats-value {
        font-size: 28px;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    .salary-stats-label {
        font-size: 13px;
        font-weight: 500;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .tab-nav-link {
        font-weight: 600;
        color: #64748B;
        border: none;
        background: none;
        padding: 12px 24px;
        border-radius: 30px;
        transition: all 0.2s ease;
        font-size: 14px;
    }
    .tab-nav-link.active {
        background: #1e3a8a;
        color: #ffffff !important;
        box-shadow: 0 4px 6px -1px rgba(30, 58, 138, 0.2);
    }
    .tab-nav-link:hover:not(.active) {
        color: #0F172A;
        background: #f1f5f9;
    }
    .custom-table-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .hover-lift {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
</style>
@endpush

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
        <div class="page-header mb-0">
            <h2 class="page-title fw-bold text-dark" style="font-size: 26px;">Salary Management</h2>
            <p class="page-subtitle text-secondary">Configure base salaries, process monthly payroll, and manage employee deductions.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <input type="month" id="monthSelector" class="form-control rounded-pill px-3 shadow-sm" value="{{ $selectedMonth }}" style="max-width: 180px; font-weight: 600;">
            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift" id="btnRecalculate">
                <i class="fas fa-sync-alt me-2"></i> Generate Salaries
            </button>
        </div>
    </div>

    <!-- Tabbed Navigation -->
    <div class="d-flex gap-2 mb-4 bg-light p-1.5 rounded-pill shadow-sm bg-opacity-70 border" style="width: fit-content;">
        <button class="tab-nav-link active" id="payrollTabBtn" onclick="switchTab('payroll')">
            <i class="fas fa-calculator me-2"></i> Process Payroll
        </button>
        <button class="tab-nav-link" id="baseSalariesTabBtn" onclick="switchTab('base-salaries')">
            <i class="fas fa-wallet me-2"></i> Base Salary Settings
        </button>
    </div>

    <!-- SEARCH & FILTERS -->
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="search-bar flex-grow-1">
                <i class="fas fa-search" style="color: #9ca3af;"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Search employees by name, email, ID or position..." value="">
            </div>
            <div class="dropdown">
                <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="deptFilterBtn">
                    All Departments
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="deptFilterMenu">
                    <li><a class="dropdown-item active" href="#" data-value="all">All Departments</a></li>
                    @foreach($departments as $dept)
                        <li><a class="dropdown-item" href="#" data-value="{{ $dept }}">{{ $dept }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- TAB 1: PAYROLL PROCESSING -->
    <div id="payrollTab">
        <!-- Stats Cards -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-3">
                <div class="salary-stats-card">
                    <div>
                        <div class="salary-stats-label">Total Monthly Payroll</div>
                        <div class="salary-stats-value text-primary" id="statTotalPayroll">PKR 0</div>
                    </div>
                    <div class="text-secondary small mt-2">Sum of all net payouts</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="salary-stats-card">
                    <div>
                        <div class="salary-stats-label">Paid Payrolls</div>
                        <div class="salary-stats-value text-success" id="statPaidCount">0</div>
                    </div>
                    <div class="text-secondary small mt-2"><span id="statPaidPercent">0</span>% processed & notified</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="salary-stats-card">
                    <div>
                        <div class="salary-stats-label">Approved</div>
                        <div class="salary-stats-value text-info" id="statApprovedCount">0</div>
                    </div>
                    <div class="text-secondary small mt-2">Ready for dispatch</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="salary-stats-card">
                    <div>
                        <div class="salary-stats-label">Draft / Pending</div>
                        <div class="salary-stats-value text-warning" id="statDraftCount">0</div>
                    </div>
                    <div class="text-secondary small mt-2">Requires verification</div>
                </div>
            </div>
        </div>

        <!-- Bulk Action Controls -->
        <div class="d-flex align-items-center justify-content-between mb-3 bg-light p-3 rounded-4 border">
            <div class="d-flex align-items-center gap-2">
                <input type="checkbox" id="selectAllCheckbox" class="form-check-input" style="cursor: pointer;">
                <span class="fw-semibold text-secondary small" id="selectedCountLabel">0 rows selected</span>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-info rounded-pill px-3 py-1.5 btn-sm fw-bold hover-lift bulk-action-btn" disabled onclick="bulkStatusUpdate('approved')">
                    <i class="fas fa-check-circle me-1"></i> Approve Selected
                </button>
                <button type="button" class="btn btn-outline-success rounded-pill px-3 py-1.5 btn-sm fw-bold hover-lift bulk-action-btn" disabled onclick="bulkStatusUpdate('paid')">
                    <i class="fas fa-paper-plane me-1"></i> Mark as Paid
                </button>
            </div>
        </div>

        <!-- Payroll Table -->
        <div class="custom-table-card animate__animated animate__fadeInUp">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size: 14px;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Base Salary</th>
                            <th>Taken Leaves</th>
                            <th>Unpaid Leaves</th>
                            <th>Deductions</th>
                            <th>Net Pay</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="payrollTableBody">
                        <!-- Loaded via AJAX -->
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2 text-secondary">Loading payroll details...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: BASE SALARY SETTINGS -->
    <div id="baseSalariesTab" style="display: none;">
        <div class="custom-table-card animate__animated animate__fadeInUp">
            <div class="table-responsive">
                <table class="table align-middle mb-0" style="font-size: 14px;">
                    <thead class="table-light text-secondary">
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Base Salary (PKR)</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="baseSalariesTableBody">
                        <!-- Loaded via AJAX -->
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="spinner-border text-primary" role="status"></div>
                                <div class="mt-2 text-secondary">Loading employees...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- SET BASE SALARY MODAL -->
<div class="modal fade" id="baseSalaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 450px;">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-light p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-1" style="color: #0F172A;">Set Base Salary</h5>
                    <p class="text-secondary small mb-0">Define standard monthly salary for this employee</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="baseSalaryForm">
                    @csrf
                    <input type="hidden" name="user_id" id="baseSalaryUserId">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">Employee</label>
                        <input type="text" class="form-control rounded-3 border-light bg-light fw-semibold text-dark" id="baseSalaryEmployeeName" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">Base Salary (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text border-light bg-light text-secondary font-weight-bold">PKR</span>
                            <input type="number" name="base_salary" id="baseSalaryInput" class="form-control rounded-e-3 border-light py-2.5" placeholder="e.g. 150000" min="0" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top border-light p-4 d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1" id="btnSaveBaseSalary">Save Salary</button>
            </div>
        </div>
    </div>
</div>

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

<!-- PAYROLL EDIT ADJUSTMENTS MODAL -->
<div class="modal fade" id="adjustSalaryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-bottom border-light p-4">
                <div>
                    <h5 class="modal-title fw-bold mb-1" style="color: #0F172A;">Adjust Monthly Salary</h5>
                    <p class="text-secondary small mb-0">Override deductions, update status, and add notes</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="adjustSalaryForm">
                    @csrf
                    <input type="hidden" id="adjustSalaryId">
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">Employee</label>
                        <input type="text" class="form-control rounded-3 border-light bg-light fw-semibold text-dark" id="adjustEmployeeName" readonly>
                    </div>

                    <div class="row mb-3 g-2">
                        <div class="col-6">
                            <label class="form-label text-secondary fw-bold small text-uppercase">Base Salary (PKR)</label>
                            <input type="number" id="adjustBaseSalary" class="form-control rounded-3 border-light py-2" required min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label text-secondary fw-bold small text-uppercase">Deductions (PKR)</label>
                            <input type="number" id="adjustDeductions" class="form-control rounded-3 border-light py-2" required min="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">Net Salary (PKR)</label>
                        <input type="number" id="adjustNetSalary" class="form-control rounded-3 border-light py-2.5 fw-bold text-primary" required min="0">
                        <small class="text-secondary">Click "Re-Calculate" or change manually</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">Status</label>
                        <select id="adjustStatus" class="form-select rounded-3 border-light py-2">
                            <option value="draft">Draft</option>
                            <option value="approved">Approved</option>
                            <option value="paid">Paid</option>
                        </select>
                        <small class="text-info mt-1 d-block"><i class="fas fa-bell me-1"></i> Changing status to <strong>Paid</strong> notifies the employee.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-bold small text-uppercase">HR Notes / Adjustment Reason</label>
                        <textarea id="adjustNotes" class="form-control rounded-3 border-light py-2" rows="3" placeholder="Enter reason for manual overrides or comments..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-top border-light p-4 d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-outline-primary rounded-pill px-3" onclick="recalculateAdjustForm()">Re-Calculate</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold flex-grow-1" id="btnSaveAdjustment">Save Adjustments</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentTab = 'payroll';
    let currentSearch = '';
    let currentDept = 'all';

    document.addEventListener('DOMContentLoaded', function() {
        const monthSelector = document.getElementById('monthSelector');
        const btnRecalculate = document.getElementById('btnRecalculate');
        const searchInput = document.getElementById('searchInput');
        const deptFilterMenu = document.getElementById('deptFilterMenu');
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');

        // Initial fetch
        fetchData();

        // Month selector change handler
        if (monthSelector) {
            monthSelector.addEventListener('change', function() {
                fetchData();
            });
        }

        // Generate salaries request
        if (btnRecalculate) {
            btnRecalculate.addEventListener('click', function() {
                const month = monthSelector.value;
                if (!month) return;

                btnRecalculate.disabled = true;
                btnRecalculate.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Generating...';

                fetch('{{ route('hr.salaries.generate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ month: month })
                })
                .then(response => response.json())
                .then(data => {
                    btnRecalculate.disabled = false;
                    btnRecalculate.innerHTML = '<i class="fas fa-sync-alt me-2"></i> Generate Salaries';
                    
                    if (data.success) {
                        alert(data.message);
                        fetchData();
                    } else {
                        alert(data.message || 'Error occurred while generating.');
                    }
                })
                .catch(error => {
                    console.error('Error generating payroll:', error);
                    btnRecalculate.disabled = false;
                    btnRecalculate.innerHTML = '<i class="fas fa-sync-alt me-2"></i> Generate Salaries';
                });
            });
        }

        // Search inputs
        let searchTimer;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    currentSearch = this.value;
                    fetchData();
                }, 500);
            });
        }

        // Department filter
        if (deptFilterMenu) {
            deptFilterMenu.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    deptFilterMenu.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    currentDept = this.dataset.value;
                    document.getElementById('deptFilterBtn').textContent = this.textContent;
                    fetchData();
                });
            });
        }

        // Select All checkboxes
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.payroll-checkbox');
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateSelectedCount();
            });
        }

        // Save Base Salary setting
        document.getElementById('btnSaveBaseSalary').addEventListener('click', function() {
            const form = document.getElementById('baseSalaryForm');
            const data = {
                user_id: document.getElementById('baseSalaryUserId').value,
                base_salary: document.getElementById('baseSalaryInput').value,
                _token: '{{ csrf_token() }}'
            };

            fetch('{{ route('hr.salaries.update-base') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('baseSalaryModal')).hide();
                    fetchData();
                } else {
                    alert(res.message);
                }
            });
        });

        // Save individual Override Adjustments
        document.getElementById('btnSaveAdjustment').addEventListener('click', function() {
            const id = document.getElementById('adjustSalaryId').value;
            const data = {
                base_salary: document.getElementById('adjustBaseSalary').value,
                deductions: document.getElementById('adjustDeductions').value,
                net_salary: document.getElementById('adjustNetSalary').value,
                status: document.getElementById('adjustStatus').value,
                notes: document.getElementById('adjustNotes').value,
                _token: '{{ csrf_token() }}'
            };

            fetch('{{ url('hr/salaries') }}/' + id, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    bootstrap.Modal.getInstance(document.getElementById('adjustSalaryModal')).hide();
                    fetchData();
                } else {
                    alert(res.message);
                }
            });
        });
    });

    function switchTab(tab) {
        currentTab = tab;
        document.getElementById('payrollTabBtn').classList.toggle('active', tab === 'payroll');
        document.getElementById('baseSalariesTabBtn').classList.toggle('active', tab === 'base-salaries');
        document.getElementById('payrollTab').style.display = tab === 'payroll' ? 'block' : 'none';
        document.getElementById('baseSalariesTab').style.display = tab === 'base-salaries' ? 'block' : 'none';
        
        // Hide select all box for base salaries tab
        if (tab === 'base-salaries') {
            document.getElementById('selectAllCheckbox').checked = false;
            updateSelectedCount();
        }
    }

    function fetchData() {
        const month = document.getElementById('monthSelector').value;
        const url = new URL('{{ route('hr.salaries.data') }}');
        url.searchParams.append('month', month);
        url.searchParams.append('search', currentSearch);
        url.searchParams.append('department', currentDept);

        const payrollBody = document.getElementById('payrollTableBody');
        const baseBody = document.getElementById('baseSalariesTableBody');

        payrollBody.style.opacity = '0.5';
        baseBody.style.opacity = '0.5';

        fetch(url)
            .then(response => response.json())
            .then(data => {
                payrollBody.style.opacity = '1';
                baseBody.style.opacity = '1';

                if (data.success) {
                    payrollBody.innerHTML = data.salariesHtml;
                    baseBody.innerHTML = data.employeesHtml;

                    // Bind checkbox change handlers
                    document.querySelectorAll('.payroll-checkbox').forEach(cb => {
                        cb.addEventListener('change', updateSelectedCount);
                    });

                    // Update stats
                    document.getElementById('statTotalPayroll').textContent = 'PKR ' + numberFormat(data.stats.total_payroll);
                    document.getElementById('statPaidCount').textContent = data.stats.paid_count;
                    document.getElementById('statApprovedCount').textContent = data.stats.approved_count;
                    document.getElementById('statDraftCount').textContent = data.stats.draft_count;

                    const percent = data.stats.total_count > 0 ? Math.round((data.stats.paid_count / data.stats.total_count) * 100) : 0;
                    document.getElementById('statPaidPercent').textContent = percent;

                    // Reset selected
                    document.getElementById('selectAllCheckbox').checked = false;
                    updateSelectedCount();
                }
            })
            .catch(error => {
                console.error('Error fetching salary data:', error);
                payrollBody.style.opacity = '1';
                baseBody.style.opacity = '1';
            });
    }

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.payroll-checkbox:checked');
        const count = checked.length;
        document.getElementById('selectedCountLabel').textContent = count + ' rows selected';

        const bulkBtns = document.querySelectorAll('.bulk-action-btn');
        bulkBtns.forEach(btn => {
            btn.disabled = count === 0;
        });
    }

    function numberFormat(val) {
        return parseFloat(val).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    // BASE SALARY MODAL TRIGGER
    function openBaseSalaryModal(userId, name, currentSalary) {
        document.getElementById('baseSalaryUserId').value = userId;
        document.getElementById('baseSalaryEmployeeName').value = name;
        document.getElementById('baseSalaryInput').value = Math.round(currentSalary);
        
        const myModal = new bootstrap.Modal(document.getElementById('baseSalaryModal'));
        myModal.show();
    }

    // DETAIL BREAKDOWN MODAL TRIGGER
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
                    
                    const mDate = new Date(sal.month + '-02'); // Add buffer day to parse correctly in timezone
                    const mName = mDate.toLocaleString('en-US', { month: 'long', year: 'numeric' });
                    document.getElementById('bdMonth').textContent = mName;
                    document.getElementById('bdDaysInMonth').textContent = res.days_in_month + ' Days in Month';
                    document.getElementById('bdProcessedBy').textContent = res.processed_by_name || 'N/A';

                    // Populate leaves table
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

                    // Populate calculations
                    document.getElementById('bdBaseSalary').textContent = 'PKR ' + numberFormat(sal.base_salary);
                    document.getElementById('bdLeavesTaken').textContent = sal.taken_leaves + ' Days';
                    document.getElementById('bdUnpaidLeaves').textContent = sal.unpaid_leaves + ' Days';
                    
                    const dailyRate = sal.base_salary / res.days_in_month;
                    document.getElementById('bdDailyRate').textContent = 'PKR ' + numberFormat(dailyRate) + ' / Day';
                    document.getElementById('bdDeductionAmount').textContent = '-PKR ' + numberFormat(sal.deductions);
                    document.getElementById('bdNetSalary').textContent = 'PKR ' + numberFormat(sal.net_salary);

                    // Notes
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

    // ADJUSTMENTS MODAL TRIGGER
    function editSalary(salaryId) {
        fetch('{{ url('hr/salaries') }}/' + salaryId + '/details')
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    const sal = res.salary;
                    document.getElementById('adjustSalaryId').value = sal.id;
                    document.getElementById('adjustEmployeeName').value = res.employee.name;
                    document.getElementById('adjustBaseSalary').value = Math.round(sal.base_salary);
                    document.getElementById('adjustDeductions').value = Math.round(sal.deductions);
                    document.getElementById('adjustNetSalary').value = Math.round(sal.net_salary);
                    document.getElementById('adjustStatus').value = sal.status;
                    document.getElementById('adjustNotes').value = sal.notes || '';
                    
                    const myModal = new bootstrap.Modal(document.getElementById('adjustSalaryModal'));
                    myModal.show();
                }
            });
    }

    function recalculateAdjustForm() {
        const base = parseFloat(document.getElementById('adjustBaseSalary').value) || 0;
        const ded = parseFloat(document.getElementById('adjustDeductions').value) || 0;
        document.getElementById('adjustNetSalary').value = Math.round(Math.max(0, base - ded));
    }

    // BULK STATUS UPDATE
    function bulkStatusUpdate(status) {
        const checked = document.querySelectorAll('.payroll-checkbox:checked');
        const ids = Array.from(checked).map(cb => cb.value);

        if (ids.length === 0) return;

        const actionText = status === 'paid' ? 'Mark as Paid (notifies employees)' : 'Approve';
        if (!confirm(`Are you sure you want to ${actionText} the ${ids.length} selected payroll records?`)) {
            return;
        }

        fetch('{{ route('hr.salaries.bulk-status') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ ids: ids, status: status })
        })
        .then(response => response.json())
        .then(res => {
            if (res.success) {
                alert(res.message);
                fetchData();
            } else {
                alert(res.message);
            }
        });
    }
</script>
@endpush
