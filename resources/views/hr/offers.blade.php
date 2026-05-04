<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Prevent browser caching for authenticated pages -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>ZenTeams | Offer Letter Management</title>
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
                    <h2 class="h4 fw-bold mb-1">Offer Letter Management</h2>
                    <p class="text-secondary mb-0">Create and track offer letters</p>
                </div>
                <div>
                    <button class="top-action-btn primary" onclick="toggleCreateModal()">
                        <i class="fas fa-plus"></i> Create Offer
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value total">{{ $stats['total'] }}</div>
                        <div class="offer-stats-label">Total Offers</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value sent">{{ $stats['sent'] }}</div>
                        <div class="offer-stats-label">Sent</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value accepted">{{ $stats['accepted'] }}</div>
                        <div class="offer-stats-label">Accepted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value drafts">{{ $stats['drafts'] }}</div>
                        <div class="offer-stats-label">Drafts</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="offer-tabs">
                    <button class="offer-tab-btn active" data-filter="all">All Offers</button>
                    <button class="offer-tab-btn" data-filter="sent">Sent</button>
                    <button class="offer-tab-btn" data-filter="accepted">Accepted</button>
                    <button class="offer-tab-btn" data-filter="draft">Drafts</button>
                </div>
            </div>

            <!-- Create Offer Modal (Custom) -->
            <div class="custom-modal-overlay" id="createOverlay" style="opacity: 0; visibility: hidden; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; transition: opacity 0.15s linear;">
                <div class="custom-modal" style="background: white; border-radius: 16px; max-width: 500px; width: 90%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: translate(0, -50px); transition: transform 0.3s ease-out, opacity 0.3s ease-out; opacity: 0; overflow: hidden;">
                    <!-- Modal Header -->
                    <div class="text-white" style="background: linear-gradient(135deg, #1a1a2e 0%, #3730a3 100%); border: none; padding: 20px 24px;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="fw-bold mb-0" style="font-size: 18px;">Create Offer Letter</h5>
                                <small style="opacity: 0.8; font-size: 13px;">Generate an offer letter for a candidate</small>
                            </div>
                            <button type="button" onclick="toggleCreateModal()" style="background: none; border: none; color: white; opacity: 0.8; font-size: 24px; cursor: pointer;">&times;</button>
                        </div>
                    </div>
                    
                    <!-- Modal Body -->
                    <div style="background: #f8f9fa; padding: 24px;">
                        <form id="createOfferForm" action="{{ route('hr.offers.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <!-- Select Candidate -->
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Select Candidate *</label>
                                <select name="job_application_id" class="form-select @error('job_application_id') is-invalid @enderror" required style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px; color: #6b7280;" id="candidateSelect">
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
                                @error('job_application_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Position & Department -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Position *</label>
                                    <input type="text" name="position" id="positionInput" class="form-control @error('position') is-invalid @enderror" placeholder="Software Engineer" required style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Department *</label>
                                    <input type="text" name="department" id="departmentInput" class="form-control @error('department') is-invalid @enderror" placeholder="Engineering" required style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    @error('department')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Salary & Join Date -->
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Salary (PKR) *</label>
                                    <div class="input-group">
                                        <span class="input-group-text" style="border: none; background: #f3f4f6; border-radius: 10px 0 0 10px; color: #6b7280; font-size: 14px;">PKR</span>
                                        <input type="number" name="salary" class="form-control @error('salary') is-invalid @enderror" placeholder="200000" required style="border: none; background: #f3f4f6; border-radius: 0 10px 10px 0; padding: 12px 16px; font-size: 14px;">
                                    </div>
                                    @error('salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Join Date *</label>
                                    <input type="date" name="join_date" class="form-control @error('join_date') is-invalid @enderror" required style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    @error('join_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Valid Until -->
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Valid Until *</label>
                                <input type="date" name="valid_until" class="form-control @error('valid_until') is-invalid @enderror" required style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                @error('valid_until')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Upload Offer Letter -->
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Upload Offer Letter</label>
                                <input type="file" name="offer_letter" class="form-control @error('offer_letter') is-invalid @enderror" accept=".pdf,.doc,.docx" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                <small class="text-muted" style="font-size: 11px; margin-top: 4px; display: block;">Accepted formats: PDF, DOC, DOCX (Max: 5MB)</small>
                                @error('offer_letter')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Additional Notes -->
                            <div class="mb-3">
                                <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Additional Notes</label>
                                <textarea name="additional_notes" class="form-control" rows="2" placeholder="Any special terms or conditions..." style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px; resize: none;"></textarea>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Modal Footer -->
                    <div style="background: #f8f9fa; border: none; padding: 20px 24px; gap: 12px; display: flex; justify-content: flex-end;">
                        <button type="button" onclick="toggleCreateModal()" style="background: #e5e7eb; border: none; border-radius: 10px; padding: 10px 20px; font-size: 14px; font-weight: 500; color: #374151;">Cancel</button>
                        <button type="submit" form="createOfferForm" style="background: #1a1a2e; border: none; border-radius: 10px; padding: 10px 24px; font-size: 14px; font-weight: 500; color: white;">
                            <i class="fas fa-save" style="margin-right: 8px;"></i>Save as Draft
                        </button>
                    </div>
                </div>
            </div>

            <!-- Offer Cards -->
            <div class="offers-list" id="offersList">
                @forelse($offers as $offer)
                <div class="offer-card" data-status="{{ $offer->status }}">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                @php
                                    $initials = collect(explode(' ', $offer->candidate->name ?? 'NA'))
                                        ->map(fn($n) => strtoupper(substr($n, 0, 1)))
                                        ->take(2)
                                        ->implode('');
                                @endphp
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">{{ $initials }}</div>
                                <div>
                                    <div class="candidate-name">{{ $offer->candidate->name ?? 'N/A' }}</div>
                                    <div class="candidate-position">{{ $offer->position }}</div>
                                    {!! $offer->status_badge !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="detail-row">
                                <span class="detail-label">Salary (Monthly)</span>
                                <span class="detail-value highlight">{{ $offer->formatted_salary }}</span>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Join Date</div>
                            <div class="offer-detail-value">{{ $offer->join_date->format('Y-m-d') }}</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            @if($offer->status === 'accepted')
                                <div class="offer-detail-label">Accepted On</div>
                                <div class="offer-detail-value accepted-on">{{ $offer->accepted_at ? $offer->accepted_at->format('Y-m-d') : 'N/A' }}</div>
                            @elseif($offer->status === 'draft')
                                <div class="offer-detail-label">Valid Until</div>
                                <div class="offer-detail-value">{{ $offer->valid_until->format('Y-m-d') }}</div>
                            @else
                                <div class="offer-detail-label">Valid Until</div>
                                <div class="offer-detail-value valid-until @if($offer->is_expired) text-danger @endif">{{ $offer->valid_until->format('Y-m-d') }}</div>
                            @endif
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="action-buttons">
                                @if($offer->offer_letter_path)
                                    <a href="{{ route('hr.offers.download', $offer->id) }}" class="btn-action">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                @endif
                                
                                @if($offer->status === 'draft')
                                    <button type="button" class="btn-action send" onclick="toggleSendModal({{ $offer->id }})">
                                        <i class="far fa-paper-plane"></i> Send
                                    </button>
                                @endif
                                
                                <button type="button" class="btn-action" style="background: #fee; color: #c33;" onclick="toggleDeleteModal('{{ $offer->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Delete Modal Overlay - Outside card -->
                <div class="custom-modal-overlay" id="deleteOverlay{{ $offer->id }}" style="opacity: 0; visibility: hidden; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; transition: opacity 0.15s linear;">
                    <div class="custom-modal" style="background: white; border-radius: 16px; padding: 24px; max-width: 400px; width: 90%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: translate(0, -50px); transition: transform 0.3s ease-out, opacity 0.3s ease-out; opacity: 0;">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #FEE2E2;">
                                    <i class="fas fa-trash text-danger fs-3"></i>
                                </div>
                            </div>
                            <h5 class="fw-semibold mb-2">Delete Offer Letter?</h5>
                            <p class="text-secondary small mb-4">
                                Are you sure you want to delete the offer letter for <strong>{{ $offer->candidate_name ?? 'the candidate' }}</strong> for the position of <strong>{{ $offer->position ?? 'Position' }}</strong>?
                                <br><br>
                                <span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> This action cannot be undone.</span>
                            </p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-light" onclick="toggleDeleteModal('{{ $offer->id }}')">Cancel</button>
                                <form action="{{ route('hr.offers.destroy', $offer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Confirm Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Send Modal Overlay - Outside card -->
                <div class="custom-modal-overlay" id="sendOverlay{{ $offer->id }}" style="opacity: 0; visibility: hidden; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center; transition: opacity 0.15s linear;">
                    <div class="custom-modal" style="background: white; border-radius: 16px; padding: 24px; max-width: 400px; width: 90%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: translate(0, -50px); transition: transform 0.3s ease-out, opacity 0.3s ease-out; opacity: 0;">
                        <div class="text-center">
                            <div class="mb-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 60px; height: 60px; background: #DBEAFE;">
                                    <i class="fas fa-paper-plane text-primary fs-3"></i>
                                </div>
                            </div>
                            <h5 class="fw-semibold mb-2">Send Offer Letter?</h5>
                            <p class="text-secondary small mb-4">
                                Are you sure you want to send this offer letter to <strong>{{ $offer->candidate_name ?? 'the candidate' }}</strong> for the position of <strong>{{ $offer->position ?? 'Position' }}</strong>?
                                <br><br>
                                <span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i> This action cannot be undone.</span>
                            </p>
                            <div class="d-flex gap-2 justify-content-center">
                                <button type="button" class="btn btn-light" onclick="toggleSendModal({{ $offer->id }})">Cancel</button>
                                <form action="{{ route('hr.offers.send', $offer->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane me-2"></i>Confirm Send
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>No offers found. Create your first offer!</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <style>
        body.modal-open .main-content {
            pointer-events: none;
        }
        body.modal-open .custom-modal-overlay {
            pointer-events: auto;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/shared/ui-utils.js') }}"></script>
    <script>
        // Tab switching functionality
        document.querySelectorAll('.offer-tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.offer-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                filterOffers(filter);
            });
        });
        
        // Filter offers
        function filterOffers(status) {
            const offers = document.querySelectorAll('.offer-card');
            offers.forEach(offer => {
                if (status === 'all' || offer.getAttribute('data-status') === status) {
                    offer.style.display = 'block';
                } else {
                    offer.style.display = 'none';
                }
            });
        }
        
        // Auto-fill position and department when candidate is selected
        document.getElementById('candidateSelect').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                document.getElementById('positionInput').value = selectedOption.getAttribute('data-position') || '';
                document.getElementById('departmentInput').value = selectedOption.getAttribute('data-department') || '';
            }
        });

        // Toggle create modal with slide-down animation
        function toggleCreateModal() {
            const overlay = document.getElementById('createOverlay');
            if (overlay) {
                const modal = overlay.querySelector('.custom-modal');
                if (overlay.classList.contains('active')) {
                    // Close modal - slide up and fade out
                    if (modal) {
                        modal.style.opacity = '0';
                        modal.style.transform = 'translate(0, -50px)';
                    }
                    overlay.style.opacity = '0';
                    setTimeout(() => {
                        overlay.classList.remove('active');
                        overlay.style.visibility = 'hidden';
                        overlay.style.display = 'none';
                        document.body.classList.remove('modal-open');
                    }, 300);
                } else {
                    // Open modal - slide down and fade in
                    document.body.classList.add('modal-open');
                    overlay.style.display = 'flex';
                    setTimeout(() => {
                        overlay.classList.add('active');
                        overlay.style.visibility = 'visible';
                        overlay.style.opacity = '1';
                        if (modal) {
                            modal.style.opacity = '1';
                            modal.style.transform = 'translate(0, 0)';
                        }
                    }, 10);
                }
            }
        }

        // Toggle send modal with slide-down animation
        function toggleSendModal(offerId) {
            const overlay = document.getElementById('sendOverlay' + offerId);
            if (overlay) {
                const modal = overlay.querySelector('.custom-modal');
                if (overlay.classList.contains('active')) {
                    // Close modal - slide up and fade out
                    if (modal) {
                        modal.style.opacity = '0';
                        modal.style.transform = 'translate(0, -50px)';
                    }
                    overlay.style.opacity = '0';
                    setTimeout(() => {
                        overlay.classList.remove('active');
                        overlay.style.visibility = 'hidden';
                        overlay.style.display = 'none';
                        document.body.classList.remove('modal-open');
                    }, 300);
                } else {
                    // Open modal - slide down and fade in
                    document.body.classList.add('modal-open');
                    overlay.style.display = 'flex';
                    setTimeout(() => {
                        overlay.classList.add('active');
                        overlay.style.visibility = 'visible';
                        overlay.style.opacity = '1';
                        if (modal) {
                            modal.style.opacity = '1';
                            modal.style.transform = 'translate(0, 0)';
                        }
                    }, 10);
                }
            }
        }

        // Bootstrap-style modal toggle with slide-down animation
        function toggleDeleteModal(offerId) {
            const overlay = document.getElementById('deleteOverlay' + offerId);
            if (overlay) {
                const modal = overlay.querySelector('.custom-modal');
                if (overlay.classList.contains('active')) {
                    // Close modal - slide up and fade out
                    if (modal) {
                        modal.style.opacity = '0';
                        modal.style.transform = 'translate(0, -50px)';
                    }
                    overlay.style.opacity = '0';
                    setTimeout(() => {
                        overlay.classList.remove('active');
                        overlay.style.visibility = 'hidden';
                        overlay.style.display = 'none';
                    }, 300);
                } else {
                    // Open modal - slide down and fade in
                    overlay.style.display = 'flex';
                    setTimeout(() => {
                        overlay.classList.add('active');
                        overlay.style.visibility = 'visible';
                        overlay.style.opacity = '1';
                        if (modal) {
                            modal.style.opacity = '1';
                            modal.style.transform = 'translate(0, 0)';
                        }
                    }, 10);
                }
            }
        }
        
        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('custom-modal-overlay') && e.target.classList.contains('active')) {
                const modal = e.target.querySelector('.custom-modal');
                if (modal) {
                    modal.style.opacity = '0';
                    modal.style.transform = 'translate(0, -50px)';
                }
                e.target.style.opacity = '0';
                setTimeout(() => {
                    e.target.classList.remove('active');
                    e.target.style.visibility = 'hidden';
                    e.target.style.display = 'none';
                }, 300);
            }
        });
    </script>
</body>
</html>
