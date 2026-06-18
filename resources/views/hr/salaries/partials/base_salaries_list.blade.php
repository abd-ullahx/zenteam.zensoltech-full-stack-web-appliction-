@forelse($employees as $employee)
<tr>
    <td>
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
            <div>
                <div class="fw-bold text-dark">{{ $employee->name }}</div>
                <div class="text-secondary small">{{ $employee->email }}</div>
            </div>
        </div>
    </td>
    <td>
        <span class="badge bg-light text-secondary border px-2 py-1">{{ $employee->employeeProfile->employee_id ?? 'N/A' }}</span>
    </td>
    <td>{{ $employee->employeeProfile->department ?? 'N/A' }}</td>
    <td>{{ $employee->employeeProfile->position ?? 'N/A' }}</td>
    <td class="fw-bold text-dark">
        @if($employee->employeeProfile && $employee->employeeProfile->base_salary !== null)
            PKR {{ number_format($employee->employeeProfile->base_salary, 0) }}
        @else
            <span class="text-warning small"><i class="fas fa-exclamation-circle me-1"></i>Not Set</span>
        @endif
    </td>
    <td>
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold hover-lift" 
                onclick="openBaseSalaryModal({{ $employee->id }}, '{{ addslashes($employee->name) }}', '{{ $employee->employeeProfile->base_salary ?? 0 }}')">
            <i class="fas fa-wallet me-1"></i> Set Salary
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center py-5 text-muted">
        <div class="mb-2"><i class="fas fa-users fa-2x text-opacity-25 text-secondary"></i></div>
        No employees found matching the search criteria.
    </td>
</tr>
@endforelse
