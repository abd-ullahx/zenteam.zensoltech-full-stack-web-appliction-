@foreach($employees as $employee)
<tr>
    <td data-label="Employee">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $employee->profile_photo_url }}" alt="{{ $employee->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
            <div>
                <div class="employee-name">{{ $employee->name }}</div>
                <div class="employee-email">{{ $employee->email }}</div>
            </div>
        </div>
    </td>
    <td data-label="ID">
        <span class="employee-id">{{ $employee->employeeProfile->employee_id ?? 'N/A' }}</span>
    </td>
    <td data-label="Department">{{ $employee->employeeProfile->department ?? 'N/A' }}</td>
    <td data-label="Position">{{ $employee->employeeProfile->position ?? 'N/A' }}</td>
    <td data-label="Join Date">{{ $employee->employeeProfile->hire_date ? $employee->employeeProfile->hire_date->format('Y-m-d') : 'N/A' }}</td>
    <td data-label="Status">
        <span class="employee-status-badge status-{{ $employee->status }}">
            {{ ucfirst($employee->status) }}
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

@if($employees->isEmpty())
<tr>
    <td colspan="7" class="text-center py-4 text-muted">No employees found.</td>
</tr>
@endif
