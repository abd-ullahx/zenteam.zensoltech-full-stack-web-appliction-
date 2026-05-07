<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Employee Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Employee Management</h2>
                    <p class="text-secondary mb-0">Manage your workforce and employee data</p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button class="top-action-btn primary" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                        <i class="fas fa-plus"></i> Add Employee
                    </button>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="mb-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="search-bar flex-grow-1">
                        <i class="fas fa-search" style="color: #9ca3af;"></i>
                        <input type="text" class="search-input" placeholder="Search employees...">
                    </div>
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            All Departments
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item active" href="#">All Departments</a></li>
                            <li><a class="dropdown-item" href="#">Engineering</a></li>
                            <li><a class="dropdown-item" href="#">Marketing</a></li>
                            <li><a class="dropdown-item" href="#">Sales</a></li>
                            <li><a class="dropdown-item" href="#">HR</a></li>
                            <li><a class="dropdown-item" href="#">Finance</a></li>
                        </ul>
                    </div>
                    <div class="dropdown">
                        <button class="filter-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            All Status
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item active" href="#">All Status</a></li>
                            <li><a class="dropdown-item" href="#">Active</a></li>
                            <li><a class="dropdown-item" href="#">On Leave</a></li>
                            <li><a class="dropdown-item" href="#">Inactive</a></li>
                        </ul>
                    </div>
                    <button class="filter-btn">
                        <i class="fas fa-filter"></i> More
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="employee-stats-card">
                        <div class="employee-stats-value">6</div>
                        <div class="employee-stats-label">Total Employees</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="employee-stats-card">
                        <div class="employee-stats-value active">4</div>
                        <div class="employee-stats-label">Active</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="employee-stats-card">
                        <div class="employee-stats-value on-leave">1</div>
                        <div class="employee-stats-label">On Leave</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="employee-stats-card">
                        <div class="employee-stats-value inactive">1</div>
                        <div class="employee-stats-label">Inactive</div>
                    </div>
                </div>
            </div>

            <!-- Employees Table -->
            <div class="employees-table-card">
                <div class="table-header-section">
                    <h5 class="table-title">Employees List</h5>
                    <p class="table-subtitle">Showing 6 of 6 employees</p>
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
                        <tbody>
                            @php
                                $employees = [
                                    ['name' => 'Alice Johnson', 'email' => 'alice.j@company.com', 'initials' => 'AJ', 'color' => '#8b5cf6', 'id' => 'EMP001', 'department' => 'Software Development', 'position' => 'Senior Software Engineer', 'join_date' => '2024-03-15', 'status' => 'active'],
                                    ['name' => 'Bob Smith', 'email' => 'bob.s@company.com', 'initials' => 'BS', 'color' => '#3b82f6', 'id' => 'EMP002', 'department' => 'Marketing', 'position' => 'Marketing Manager', 'join_date' => '2023-08-20', 'status' => 'active'],
                                    ['name' => 'Carol Williams', 'email' => 'carol.w@company.com', 'initials' => 'CW', 'color' => '#10b981', 'id' => 'EMP003', 'department' => 'HR', 'position' => 'HR Executive', 'join_date' => '2025-01-10', 'status' => 'active'],
                                    ['name' => 'David Brown', 'email' => 'david.b@company.com', 'initials' => 'DB', 'color' => '#f59e0b', 'id' => 'EMP004', 'department' => 'Software Development', 'position' => 'DevOps Engineer', 'join_date' => '2024-06-01', 'status' => 'active'],
                                    ['name' => 'Emma Davis', 'email' => 'emma.d@company.com', 'initials' => 'ED', 'color' => '#6366f1', 'id' => 'EMP005', 'department' => 'HR', 'position' => 'HR Specialist', 'join_date' => '2023-11-15', 'status' => 'on-leave'],
                                    ['name' => 'Frank Miller', 'email' => 'frank.m@company.com', 'initials' => 'FM', 'color' => '#ef4444', 'id' => 'EMP006', 'department' => 'Artificial Intelligence', 'position' => 'AI Engineer', 'join_date' => '2024-02-01', 'status' => 'inactive'],
                                ];
                            @endphp

                            @foreach($employees as $employee)
                            <tr>
                                <td data-label="Employee">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="employee-avatar" style="background: {{ $employee['color'] }};">
                                            {{ $employee['initials'] }}
                                        </div>
                                        <div>
                                            <div class="employee-name">{{ $employee['name'] }}</div>
                                            <div class="employee-email">{{ $employee['email'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="ID">
                                    <span class="employee-id">{{ $employee['id'] }}</span>
                                </td>
                                <td data-label="Department">{{ $employee['department'] }}</td>
                                <td data-label="Position">{{ $employee['position'] }}</td>
                                <td data-label="Join Date">{{ $employee['join_date'] }}</td>
                                <td data-label="Status">
                                    <span class="employee-status-badge status-{{ $employee['status'] }}">
                                        {{ $employee['status'] }}
                                    </span>
                                </td>
                                <td data-label="Actions">
                                    <div class="employee-actions">
                                        <button class="action-icon-btn" title="View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="action-icon-btn" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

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
                                    <option>Engineering</option>
                                    <option>Marketing</option>
                                    <option>Sales</option>
                                    <option>HR</option>
                                    <option>Finance</option>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality - submit on Enter key
        document.querySelector('.search-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    // You can implement actual search logic here
                    console.log('Searching for:', searchTerm);
                    // For now, just show an alert or implement AJAX search
                    // window.location.href = '{{ route('hr.employees') }}?search=' + encodeURIComponent(searchTerm);
                }
            }
        });
    </script>
</body>
</html>
