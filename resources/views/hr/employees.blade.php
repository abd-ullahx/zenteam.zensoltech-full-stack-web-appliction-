@extends('layouts.hr')

@section('title', 'ZenTeams | Employee Management')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
        <div class="page-header mb-0 animate__animated animate__fadeInLeft">
            <h2 class="page-title">Employee Management</h2>
            <p class="page-subtitle">Manage your workforce and employee data</p>
        </div>
        <div class="d-flex align-items-center gap-2 animate__animated animate__fadeInRight">
            <button class="top-action-btn primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="fas fa-plus"></i> Add Employee
            </button>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="mb-4 animate__animated animate__fadeInUp">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="search-bar flex-grow-1">
                <i class="fas fa-search" style="color: #9ca3af;"></i>
                <input type="text" id="searchInput" class="search-input" placeholder="Search employees by name, email, ID or position..." value="{{ request('search') }}">
            </div>
            <div class="dropdown">
                <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="deptFilterBtn">
                    {{ request('department') && request('department') !== 'all' ? request('department') : 'All Departments' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="deptFilterMenu">
                    <li><a class="dropdown-item {{ !request('department') || request('department') == 'all' ? 'active' : '' }}" href="#" data-value="all">All Departments</a></li>
                    @foreach($departments as $dept)
                        <li><a class="dropdown-item {{ request('department') == $dept ? 'active' : '' }}" href="#" data-value="{{ $dept }}">{{ $dept }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="dropdown">
                <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" id="statusFilterBtn">
                    {{ request('status') && request('status') !== 'all' ? ucfirst(request('status')) : 'All Status' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="statusFilterMenu">
                    <li><a class="dropdown-item {{ !request('status') || request('status') == 'all' ? 'active' : '' }}" href="#" data-value="all">All Status</a></li>
                    <li><a class="dropdown-item {{ request('status') == 'active' ? 'active' : '' }}" href="#" data-value="active">Active</a></li>
                    <li><a class="dropdown-item {{ request('status') == 'on-leave' ? 'active' : '' }}" href="#" data-value="on-leave">On Leave</a></li>
                    <li><a class="dropdown-item {{ request('status') == 'inactive' ? 'active' : '' }}" href="#" data-value="inactive">Inactive</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="employee-stats-card">
                <div class="employee-stats-value">{{ $stats['total'] }}</div>
                <div class="employee-stats-label">Total Employees</div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
            <div class="employee-stats-card">
                <div class="employee-stats-value active">{{ $stats['active'] }}</div>
                <div class="employee-stats-label">Active</div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
            <div class="employee-stats-card">
                <div class="employee-stats-value on-leave">{{ $stats['on_leave'] }}</div>
                <div class="employee-stats-label">On Leave</div>
            </div>
        </div>
        <div class="col-6 col-md-3 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
            <div class="employee-stats-card">
                <div class="employee-stats-value inactive">{{ $stats['inactive'] }}</div>
                <div class="employee-stats-label">Inactive</div>
            </div>
        </div>
    </div>

    <!-- Employees Table -->
    <div class="employees-table-card animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
        <div class="table-header-section">
            <h5 class="table-title">Employees List</h5>
            <p class="table-subtitle" id="tableSubtitle">Showing {{ $employees->firstItem() ?? 0 }} to {{ $employees->lastItem() ?? 0 }} of {{ $employees->total() }} employees</p>
        </div>
        <div class="table-responsive">
            <table class="table employees-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Join Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="employeeTableBody">
                    @include('hr.partials.employee_list')
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-top" id="paginationContainer">
            {{ $employees->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
        <div class="modal-content" style="border: none; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);">
            <!-- Modal Header -->
            <div class="modal-header" style="border: none; padding: 24px 24px 0 24px;">
                <div>
                    <h5 class="modal-title fw-bold mb-1" style="font-size: 18px; color: #1a1a2e;">Add New Employee</h5>
                    <p class="text-muted mb-0" style="font-size: 13px;">Create a new employee record</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Body -->
            <div class="modal-body" style="padding: 24px;">
                <form id="addEmployeeForm">
                    <!-- Name & Email -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Full Name</label>
                            <input type="text" class="form-control" placeholder="John Doe" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Email</label>
                            <input type="email" class="form-control" placeholder="john@company.com" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                    </div>
                    
                    <!-- Department & Position -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Department</label>
                            <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option selected disabled>Select department</option>
                                @foreach($departments as $dept)
                                    <option>{{ $dept }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Position</label>
                            <input type="text" class="form-control" placeholder="Software Engineer" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                    </div>
                    
                    <!-- Join Date & Status -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Join Date</label>
                            <input type="date" class="form-control" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Status</label>
                            <select class="form-select" style="border: 2px solid #e5e7eb; border-radius: 8px; padding: 12px 16px; font-size: 14px;">
                                <option value="active" selected>Active</option>
                                <option value="on-leave">On Leave</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Salary -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Salary (PKR)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border: 2px solid #e5e7eb; border-right: none; background: white; border-radius: 8px 0 0 8px; color: #6b7280; font-size: 14px; padding: 12px 16px;">PKR</span>
                            <input type="number" class="form-control" placeholder="200000" style="border: 2px solid #e5e7eb; border-left: none; border-radius: 0 8px 8px 0; padding: 12px 16px; font-size: 14px;">
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Modal Footer -->
            <div class="modal-footer" style="border: none; padding: 0 24px 24px 24px; gap: 12px;">
                <button type="button" class="btn" data-bs-dismiss="modal" style="padding: 10px 20px; border-radius: 8px; border: 1px solid #e5e7eb; background: white; color: #374151; font-size: 14px; font-weight: 500;">Cancel</button>
                <button type="button" class="btn" style="padding: 10px 24px; border-radius: 8px; border: none; background: #1a1a2e; color: white; font-size: 14px; font-weight: 500; flex: 1;">Add Employee</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const deptFilterMenu = document.getElementById('deptFilterMenu');
        const statusFilterMenu = document.getElementById('statusFilterMenu');
        const deptFilterBtn = document.getElementById('deptFilterBtn');
        const statusFilterBtn = document.getElementById('statusFilterBtn');
        const employeeTableBody = document.getElementById('employeeTableBody');
        const paginationContainer = document.getElementById('paginationContainer');
        const tableSubtitle = document.getElementById('tableSubtitle');

        let currentSearch = '{{ request('search', '') }}';
        let currentDept = '{{ request('department', 'all') }}';
        let currentStatus = '{{ request('status', 'all') }}';
        let currentPage = 1;

        function fetchEmployees() {
            const url = new URL('{{ route('hr.employees.data') }}');
            url.searchParams.append('search', currentSearch);
            url.searchParams.append('department', currentDept);
            url.searchParams.append('status', currentStatus);
            url.searchParams.append('page', currentPage);

            // Add loading state
            employeeTableBody.style.opacity = '0.5';

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    employeeTableBody.innerHTML = data.html;
                    paginationContainer.innerHTML = data.pagination;
                    employeeTableBody.style.opacity = '1';
                    
                    // Re-bind pagination links
                    bindPagination();
                })
                .catch(error => {
                    console.error('Error fetching employees:', error);
                    employeeTableBody.style.opacity = '1';
                });
        }

        function bindPagination() {
            const links = paginationContainer.querySelectorAll('.page-link');
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const url = new URL(this.href);
                    currentPage = url.searchParams.get('page');
                    fetchEmployees();
                    // Scroll to table top
                    document.querySelector('.employees-table-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });
        }

        // Search input handler
        let searchTimer;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => {
                    currentSearch = this.value;
                    currentPage = 1;
                    fetchEmployees();
                }, 500);
            });
        }

        // Department filter handler
        if (deptFilterMenu) {
            deptFilterMenu.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    deptFilterMenu.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    currentDept = this.dataset.value;
                    deptFilterBtn.textContent = this.textContent;
                    currentPage = 1;
                    fetchEmployees();
                });
            });
        }

        // Status filter handler
        if (statusFilterMenu) {
            statusFilterMenu.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();
                    statusFilterMenu.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('active'));
                    this.classList.add('active');
                    currentStatus = this.dataset.value;
                    statusFilterBtn.textContent = this.textContent;
                    currentPage = 1;
                    fetchEmployees();
                });
            });
        }

        // Initial bind
        bindPagination();
    });
</script>
@endpush
