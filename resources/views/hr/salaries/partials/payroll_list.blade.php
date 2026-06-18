@forelse($salaries as $salary)
<tr data-id="{{ $salary->id }}">
    <td>
        <div class="d-flex align-items-center gap-3">
            <input type="checkbox" class="payroll-checkbox form-check-input" value="{{ $salary->id }}" style="cursor: pointer;">
            <img src="{{ $salary->user->profile_photo_url }}" alt="{{ $salary->user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
            <div>
                <div class="fw-bold text-dark">{{ $salary->user->name }}</div>
                <div class="text-secondary small">{{ $salary->user->email }}</div>
            </div>
        </div>
    </td>
    <td>
        <span class="badge bg-light text-secondary border px-2 py-1">{{ $salary->user->employeeProfile->employee_id ?? 'N/A' }}</span>
    </td>
    <td>{{ $salary->user->employeeProfile->department ?? 'N/A' }}</td>
    <td class="fw-semibold">{{ $salary->formatted_base_salary }}</td>
    <td>
        <span class="badge bg-secondary rounded-pill px-2 py-1">{{ $salary->taken_leaves }}</span>
    </td>
    <td>
        @if($salary->unpaid_leaves > 0)
            <span class="badge bg-danger rounded-pill px-2 py-1">{{ $salary->unpaid_leaves }} days</span>
        @else
            <span class="badge bg-success rounded-pill px-2 py-1">0 days</span>
        @endif
    </td>
    <td class="text-danger fw-semibold">{{ $salary->formatted_deductions }}</td>
    <td class="fw-bold text-primary">{{ $salary->formatted_net_salary }}</td>
    <td>
        @if($salary->status === 'draft')
            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-1.5 rounded-pill fw-bold">Draft</span>
        @elseif($salary->status === 'approved')
            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1.5 rounded-pill fw-bold">Approved</span>
        @else
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1.5 rounded-pill fw-bold">Paid</span>
        @endif
    </td>
    <td>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold hover-lift" onclick="viewBreakdown({{ $salary->id }})">
                <i class="fas fa-search me-1"></i> Breakdown
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold hover-lift" onclick="editSalary({{ $salary->id }})">
                <i class="fas fa-edit me-1"></i> Adjust
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="10" class="text-center py-5 text-muted">
        <div class="mb-2"><i class="fas fa-receipt fa-2x text-opacity-25 text-secondary"></i></div>
        No payroll records generated for this month. Click the "Generate Salaries" button to process payroll.
    </td>
</tr>
@endforelse
