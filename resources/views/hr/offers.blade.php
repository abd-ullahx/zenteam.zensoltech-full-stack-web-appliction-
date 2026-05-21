@extends('layouts.hr')

@section('title', 'Offer Letters — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Offer Management</h2>
            <p class="page-subtitle">Create, track and manage candidate offer letters</p>
        </div>
        <button class="btn btn-primary shadow-sm px-4" data-bs-toggle="modal" data-bs-target="#createOfferModal">
            <i class="fas fa-plus me-2"></i> Create Offer
        </button>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn">
        <div class="card-body p-3">
            <form action="{{ route('hr.offers') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-12 col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by candidate name, position or department..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Offers</option>
                        <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Drafts</option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    </select>
                </div>
                <div class="col-12 col-md-1">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4 animate__animated animate__fadeInUp">
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-blue"><i class="fas fa-file-signature"></i></div>
                <div class="stat-value-hr">{{ $stats['total'] }}</div>
                <div class="stat-label-hr">Total Offers</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-purple"><i class="fas fa-paper-plane"></i></div>
                <div class="stat-value-hr">{{ $stats['sent'] }}</div>
                <div class="stat-label-hr">Sent</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-green"><i class="fas fa-check-double"></i></div>
                <div class="stat-value-hr">{{ $stats['accepted'] }}</div>
                <div class="stat-label-hr">Accepted</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card-hr">
                <div class="stat-icon-hr stat-icon-orange"><i class="fas fa-edit"></i></div>
                <div class="stat-value-hr">{{ $stats['drafts'] }}</div>
                <div class="stat-label-hr">Drafts</div>
            </div>
        </div>
    </div>

    <!-- Offers List -->
    <div class="offers-container">
        @forelse($offers as $index => $offer)
            @php
                $nameParts = explode(' ', $offer->candidate->name ?? 'N A');
                $initials = strtoupper(substr($nameParts[0], 0, 1) . (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : ''));
                $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444'];
                $color = $colors[$index % count($colors)];
                $statusClass = match($offer->status) {
                    'accepted' => 'success',
                    'rejected' => 'danger',
                    'sent' => 'primary',
                    'draft' => 'secondary',
                    default => 'info'
                };
            @endphp
            <div class="card border-0 shadow-sm mb-3 animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.05 }}s">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white" style="width: 48px; height: 48px; background: {{ $color }}; font-weight: 600;">
                                    {{ $initials }}
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $offer->candidate->name ?? 'N/A' }}</h6>
                                    <small class="text-muted">{{ $offer->position }} • {{ $offer->department }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1">Salary (Monthly)</div>
                            <div class="fw-bold text-primary">{{ $offer->formatted_salary }}</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1">Join Date</div>
                            <div class="fw-semibold">{{ $offer->join_date->format('M d, Y') }}</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0 text-center text-md-start">
                            <div class="text-muted small mb-1">Status</div>
                            <span class="badge rounded-pill bg-{{ $statusClass }} px-3">
                                {{ ucfirst($offer->status) }}
                            </span>
                        </div>
                        <div class="col-lg-3 col-md-12 text-end">
                            <div class="btn-group">
                                @if($offer->offer_letter_path)
                                    <a href="{{ route('hr.offers.download', $offer->id) }}" class="btn btn-sm btn-outline-primary" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @endif
                                
                                @if($offer->status === 'draft')
                                    <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#sendModal{{ $offer->id }}" title="Send to Candidate">
                                        <i class="far fa-paper-plane"></i>
                                    </button>
                                @endif
                                
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $offer->id }}" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
                <div class="card-body text-center py-5">
                    <i class="fas fa-file-invoice text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No offers found</h5>
                    <p class="text-secondary">Try adjusting your filters or create a new offer letter.</p>
                </div>
            </div>
        @endforelse

        @if($offers->hasPages())
            <div class="mt-4">
                {{ $offers->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection

@section('modals')
    @foreach($offers as $offer)
        <!-- Send Modal -->
        @if($offer->status === 'draft')
            <div class="modal fade" id="sendModal{{ $offer->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                    <div class="modal-content border-0 shadow">
                        <div class="modal-body text-center p-4">
                            <div class="mb-3">
                                <i class="fas fa-paper-plane fa-3x text-primary"></i>
                            </div>
                            <h5 class="fw-bold">Send Offer Letter?</h5>
                            <p class="text-muted small">Are you sure you want to send this offer letter to <strong>{{ $offer->candidate->name }}</strong>? This action cannot be undone.</p>
                            <div class="d-flex gap-2 justify-content-center mt-4">
                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('hr.offers.send', $offer->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary px-4">Confirm Send</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal{{ $offer->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
                <div class="modal-content border-0 shadow">
                    <div class="modal-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-trash-alt fa-3x text-danger"></i>
                        </div>
                        <h5 class="fw-bold">Delete Offer?</h5>
                        <p class="text-muted small">Are you sure you want to delete the offer for <strong>{{ $offer->candidate->name ?? 'this candidate' }}</strong>? This cannot be undone.</p>
                        <div class="d-flex gap-2 justify-content-center mt-4">
                            <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                            <form action="{{ route('hr.offers.destroy', $offer->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger px-4">Delete Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Create Offer Modal -->
    <div class="modal fade" id="createOfferModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <form action="{{ route('hr.offers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header border-bottom-0 pt-4 px-4">
                        <h5 class="modal-title fw-bold">Create New Offer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body px-4 pb-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Select Candidate <span class="text-danger">*</span></label>
                                <select name="job_application_id" class="form-select" required id="candidateSelect">
                                    <option selected disabled value="">Choose candidate</option>
                                    @foreach($candidates as $candidate)
                                        <option value="{{ $candidate['id'] }}" 
                                                data-name="{{ $candidate['name'] }}"
                                                data-position="{{ $candidate['position'] }}"
                                                data-department="{{ $candidate['department'] }}">
                                            {{ $candidate['name'] }} - {{ $candidate['position'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Position</label>
                                <input type="text" name="position" id="positionInput" class="form-control" required placeholder="e.g., Software Engineer">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Department</label>
                                <input type="text" name="department" id="departmentInput" class="form-control" required placeholder="e.g., Development">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Monthly Salary (PKR)</label>
                                <input type="number" name="salary" class="form-control" required placeholder="200000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Joining Date</label>
                                <input type="date" name="join_date" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Offer Valid Until</label>
                                <input type="date" name="valid_until" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Offer Letter (PDF)</label>
                                <input type="file" name="offer_letter" class="form-control" accept=".pdf">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Additional Notes</label>
                                <textarea name="additional_notes" class="form-control" rows="3" placeholder="Enter any special terms..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 px-4 pb-4">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4">Save as Draft</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const candidateSelect = document.getElementById('candidateSelect');
            if (candidateSelect) {
                candidateSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        document.getElementById('positionInput').value = selectedOption.getAttribute('data-position') || '';
                        document.getElementById('departmentInput').value = selectedOption.getAttribute('data-department') || '';
                    }
                });
            }
        });
    </script>
@endpush
