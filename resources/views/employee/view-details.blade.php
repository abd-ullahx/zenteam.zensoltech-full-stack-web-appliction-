@extends('layouts.employee')

@section('title', 'User Details')

@section('content')
@php
// Calculate profile completion percentage based on visible fields in the form
$profileFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'current_address', 'permanent_address', 
           'emergency_contact_name', 'emergency_contact_phone', 'phone'];
$totalProfileFields = count($profileFields);
$filledProfileFields = 0;
if ($profile) {
    foreach ($profileFields as $field) {
        if (!empty($profile->$field)) $filledProfileFields++;
    }
    // Also check user's phone (stored in users table, not profile)
    if (!empty(Auth::user()->phone)) $filledProfileFields++;
}
$profileCompletionPercent = $totalProfileFields > 0 ? round(($filledProfileFields / $totalProfileFields) * 100) : 0;
@endphp
<main class="main-content flex-grow-1 p-3 p-lg-4">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <h1 class="h3 fw-semibold mb-2 mb-md-0">User Details</h1>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show mb-0" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
        
        <!-- Profile Completion Alert -->
        @php
            $requiredFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address'];
            $incompleteFields = [];
            foreach ($requiredFields as $field) {
                if (empty($profile->$field)) {
                    $incompleteFields[] = $field;
                }
            }
        @endphp
        
        @if(count($incompleteFields) > 0)
            <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Profile Incomplete!</strong> Please fill in required fields to continue.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <!-- Profile Card -->
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-lg-5">
                <!-- Profile Header -->
                <div class="d-flex align-items-center gap-4 mb-4">
                    <div class="profile-progress-container" style="position: relative; width: 80px; height: 80px;" title="Profile {{ $profileCompletionPercent }}% Complete">
                        <svg width="80" height="80" viewBox="0 0 80 80" style="transform: rotate(-90deg);">
                            <!-- Background circle -->
                            <circle cx="40" cy="40" r="36" fill="none" stroke="#e9ecef" stroke-width="6"/>
                            <!-- Progress circle -->
                            <circle cx="40" cy="40" r="36" fill="none" stroke="{{ $profileCompletionPercent >= 80 ? '#10B981' : ($profileCompletionPercent >= 50 ? '#F59E0B' : '#EF4444') }}" stroke-width="6"
                                stroke-dasharray="226.2" 
                                stroke-dashoffset="{{ 226.2 - (226.2 * $profileCompletionPercent / 100) }}"
                                stroke-linecap="round"
                                style="transition: stroke-dashoffset 0.5s ease;"/>
                        </svg>
                        <!-- Center content -->
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                            <span style="font-size: 18px; font-weight: 700; color: #333;">{{ $profileCompletionPercent }}%</span>
                        </div>
                    </div>
                    <div>
                        <h2 class="h4 fw-semibold mb-1">{{ Auth::user()->name }}</h2>
                        <p class="text-muted mb-0">Profile {{ $profileCompletionPercent }}% Complete</p>
                    </div>
                </div>
                
                <!-- View Mode (Default) -->
                <div id="viewMode">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Full Name</label>
                                <span class="fw-medium">{{ Auth::user()->name }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Email Address</label>
                                <span class="fw-medium">{{ Auth::user()->email }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Contact Number</label>
                                <span class="fw-medium">{{ Auth::user()->phone ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">CNIC</label>
                                <span class="fw-medium">{{ $profile->cnic ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Date of Birth</label>
                                <span class="fw-medium">{{ $profile->date_of_birth ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Gender</label>
                                <span class="fw-medium">{{ $profile->gender ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Nationality</label>
                                <span class="fw-medium">{{ $profile->nationality ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Name</label>
                                <span class="fw-medium">{{ $profile->emergency_contact_name ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Phone</label>
                                <span class="fw-medium">{{ $profile->emergency_contact_phone ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Current Address</label>
                                <span class="fw-medium">{{ $profile->current_address ?? '' }}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="detail-card p-3">
                                <label class="text-uppercase text-secondary small d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Permanent Address</label>
                                <span class="fw-medium">{{ $profile->permanent_address ?? '' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Update Button -->
                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                        <button type="button" class="btn btn-primary px-4" onclick="toggleEditMode()">
                            <i class="fas fa-edit me-2"></i>Update
                        </button>
                    </div>
                </div>
                
                <!-- Edit Mode (Hidden by default) -->
                <div id="editMode" style="display: none;">
                    <form method="POST" action="{{ route('employee.profile.update-candidate') }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <!-- Full Name - Read only -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Full Name</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly style="background: #f8f9fa;">
                            </div>
                            
                            <!-- Email - Read only -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Email Address</label>
                                <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly style="background: #f8f9fa;">
                            </div>
                            
                            <!-- Phone - Editable -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Contact Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', Auth::user()->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- CNIC -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">CNIC <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('cnic') is-invalid @enderror" name="cnic" value="{{ old('cnic', $profile->cnic ?? '') }}" required>
                                @error('cnic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Date of Birth -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" name="date_of_birth" value="{{ old('date_of_birth', $profile->date_of_birth ?? '') }}" required>
                                @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Gender -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Gender <span class="text-danger">*</span></label>
                                <select class="form-select @error('gender') is-invalid @enderror" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $profile->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Nationality -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Nationality <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nationality') is-invalid @enderror" name="nationality" value="{{ old('nationality', $profile->nationality ?? '') }}" required>
                                @error('nationality')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Current Address -->
                            <div class="col-12">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Current Address <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('current_address') is-invalid @enderror" name="current_address" rows="2" required>{{ old('current_address', $profile->current_address ?? '') }}</textarea>
                                @error('current_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Permanent Address -->
                            <div class="col-12">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Permanent Address <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('permanent_address') is-invalid @enderror" name="permanent_address" rows="2" required>{{ old('permanent_address', $profile->permanent_address ?? '') }}</textarea>
                                @error('permanent_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Emergency Contact Name -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('emergency_contact_name') is-invalid @enderror" name="emergency_contact_name" value="{{ old('emergency_contact_name', $profile->emergency_contact_name ?? '') }}" required>
                                @error('emergency_contact_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Emergency Contact Phone -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('emergency_contact_phone') is-invalid @enderror" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone ?? '') }}" required>
                                @error('emergency_contact_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Save and Cancel Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-secondary px-4" onclick="toggleEditMode()">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i>Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function toggleEditMode() {
    const viewMode = document.getElementById('viewMode');
    const editMode = document.getElementById('editMode');
    
    if (viewMode.style.display === 'none') {
        viewMode.style.display = 'block';
        editMode.style.display = 'none';
    } else {
        viewMode.style.display = 'none';
        editMode.style.display = 'block';
    }
}

// Show edit mode if there are validation errors
@if($errors->any())
    toggleEditMode();
@endif
</script>
@endsection
