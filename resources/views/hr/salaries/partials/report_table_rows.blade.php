@forelse($salaries as $salary)
<tr>

    <td>
        <div class="d-flex align-items-center gap-3">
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
    <td>{{ $salary->user->employeeProfile->position ?? 'N/A' }}</td>
    <td>{{ $salary->formatted_base_salary }}</td>
    <td class="text-danger fw-semibold">{{ $salary->formatted_deductions }}</td>
    <td class="fw-bold text-primary">{{ $salary->formatted_net_salary }}</td>
    <td>
        @if($salary->status === 'paid')
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2.5 py-1 rounded-pill fw-semibold">Paid</span>
        @elseif($salary->status === 'approved')
            <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-2.5 py-1 rounded-pill fw-semibold">Approved</span>
        @else
            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2.5 py-1 rounded-pill fw-semibold">Draft</span>
        @endif
    </td>
    <td>
        <span class="text-secondary small fw-semibold">
            {{ $salary->paid_at ? $salary->paid_at->format('Y-m-d h:i A') : 'N/A' }}
        </span>
    </td>
    <td>
        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold hover-lift" onclick="viewBreakdown({{ $salary->id }})">
            <i class="fas fa-search me-1"></i> Breakdown
        </button>
    </td>
</tr>
@empty
<tr>
    <td colspan="10" class="text-center py-5 text-muted">
        <div class="mb-2"><i class="fas fa-receipt fa-2x text-opacity-25 text-secondary"></i></div>
        No matching salary payouts found for this month under the selected criteria.
    </td>
</tr>
@endforelse
