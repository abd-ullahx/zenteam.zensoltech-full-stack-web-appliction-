@extends('layouts.employee')

@section('title', 'My Profile')

@section('content')
@php
// Calculate profile completion percentage
$profileFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address', 'emergency_contact_name', 'emergency_contact_phone'];
$totalProfileFields = count($profileFields) + 2; 
$filledProfileFields = 0;
if ($profile) {
    foreach ($profileFields as $field) {
        if (!empty($profile->$field)) $filledProfileFields++;
    }
    if (!empty($profile->current_address) || !empty($profile->address)) $filledProfileFields++;
    if (!empty(Auth::user()->phone)) $filledProfileFields++;
}
$profileCompletionPercent = $totalProfileFields > 0 ? round(($filledProfileFields / $totalProfileFields) * 100) : 0;
@endphp

<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Personal Profile</h1>
            <p class="text-secondary small mb-0">View and manage your personal professional identity and information.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>

    <!-- Profile Hero Section -->
    <div class="card border-0 shadow-sm rounded-5 overflow-hidden mb-4 bg-white animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="card-body p-4 p-xl-5">
            <div class="row align-items-center g-4">
                <div class="col-auto">
                    <div class="position-relative">
                        <form id="avatarUploadForm" action="{{ route('employee.profile.upload-photo') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="profile-avatar-wrapper shadow-sm rounded-circle p-1 bg-white border border-primary border-opacity-10" style="cursor: pointer; width: 128px; height: 128px; display: flex; align-items: center; justify-content: center; overflow: hidden;" onclick="document.getElementById('profilePhotoInput').click();">
                                <img id="profileAvatarImg" src="{{ Auth::user()->profile_photo_url }}" class="rounded-circle object-fit-cover" style="width: 120px; height: 120px;" alt="{{ Auth::user()->name }}">
                            </div>
                            <div class="position-absolute bottom-0 end-0 mb-1 me-1 animate__animated animate__zoomIn" style="cursor: pointer; transition: all 0.2s;" onclick="document.getElementById('profilePhotoInput').click();">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-lift" style="width: 34px; height: 34px; border: 3px solid white;">
                                    <i class="fas fa-camera extra-small" id="cameraIcon"></i>
                                </div>
                            </div>
                            <input type="file" id="profilePhotoInput" name="profile_photo" accept="image/jpeg,image/png,image/jpg" style="display: none;" onchange="submitAvatarForm()">
                        </form>
                    </div>
                </div>
                <div class="col">
                    <h2 class="fw-bold text-dark mb-1">{{ Auth::user()->name }}</h2>
                    <p class="text-secondary mb-3"><i class="far fa-envelope me-2"></i>{{ Auth::user()->email }}</p>
                    <div class="d-flex flex-wrap gap-2">
                        @if(in_array(Auth::user()->role, ['employee', 'manager', 'hr']))
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-bold">
                                <i class="fas fa-id-badge me-2"></i>Employee ID: {{ $profile->employee_id ?? Auth::user()->id }}
                            </span>
                        @endif
                        
                        @if($profileCompletionPercent == 100)
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1 fw-bold">
                                <i class="fas fa-check-circle me-2"></i>Verified Profile
                            </span>
                        @else
                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-1 fw-bold">
                                <i class="fas fa-exclamation-circle me-2"></i>Unverified Profile
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-md-auto text-md-end">
                    <div class="d-inline-block text-center p-3 rounded-4 bg-light bg-opacity-50 border">
                        <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-2">Profile Completion</h6>
                        <div class="progress rounded-pill mb-2" style="height: 12px; width: 140px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated {{ $profileCompletionPercent >= 80 ? 'bg-success' : ($profileCompletionPercent >= 50 ? 'bg-warning' : 'bg-danger') }}" 
                                role="progressbar" style="width: {{ $profileCompletionPercent }}%"></div>
                        </div>
                        <span class="h4 fw-bold text-dark mb-0">{{ $profileCompletionPercent }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($profileCompletionPercent < 100)
    <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3 mb-4 d-flex align-items-center gap-3 animate__animated animate__shakeX">
        <div class="stat-icon bg-warning bg-opacity-10 text-warning shadow-none">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div>
            <h6 class="alert-heading fw-bold small mb-1 text-warning">Complete Your Profile</h6>
            <p class="text-warning small mb-0 opacity-75">Some information is missing. Completing your profile helps us provide better service.</p>
        </div>
    </div>
    @endif

    <!-- Profile Details / Edit Form -->
    <div class="card border-0 shadow-sm rounded-5 bg-white animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
        <div class="card-body p-4 p-xl-5">
            <!-- Mode Switcher -->
            <div id="viewMode">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0">General Information</h5>
                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold hover-lift shadow-sm" onclick="toggleEditMode()">
                        <i class="fas fa-edit me-2"></i> Update Details
                    </button>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Full Name</label>
                            <p class="fw-bold text-dark mb-0">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Email Address</label>
                            <p class="fw-bold text-dark mb-0">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Phone Number</label>
                            <p class="fw-bold text-dark mb-0">{{ Auth::user()->phone ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">CNIC Number</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->cnic ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Date of Birth</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->date_of_birth ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Gender</label>
                            <p class="fw-bold text-dark mb-0 text-capitalize">{{ $profile->gender ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Emergency Contact</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->emergency_contact_name ?: 'Not provided' }}</p>
                            @if($profile->emergency_contact_phone)
                                <small class="text-secondary"><i class="fas fa-phone-alt me-1 mt-1"></i> {{ $profile->emergency_contact_phone }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Nationality</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->nationality ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Living Address</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->current_address ?: $profile->address ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-4 bg-light bg-opacity-50 border h-100">
                            <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Permanent Residence</label>
                            <p class="fw-bold text-dark mb-0">{{ $profile->permanent_address ?: 'Not provided' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Mode -->
            <div id="editMode" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-dark mb-0">Update Personal Profile</h5>
                    <button type="button" class="btn btn-light rounded-pill px-4 border fw-bold" onclick="toggleEditMode()">
                        <i class="fas fa-times me-2"></i> Cancel
                    </button>
                </div>

                <!-- AJAX Feedback -->
                <div id="ajaxSuccessMessage" class="alert alert-success border-0 rounded-4 shadow-sm mb-4" style="display: none;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-check-circle fs-4"></i>
                        <span id="ajaxSuccessText"></span>
                    </div>
                </div>
                <div id="ajaxErrorMessage" class="alert alert-danger border-0 rounded-4 shadow-sm mb-4" style="display: none;">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fas fa-exclamation-circle fs-4"></i>
                        <span id="ajaxErrorText"></span>
                    </div>
                </div>

                <form id="profileForm" method="POST" action="{{ route('employee.profile.update-candidate') }}" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" name="phone" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('phone', Auth::user()->phone) }}" required placeholder="03001234567">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">CNIC Number <span class="text-danger">*</span></label>
                            <input type="text" name="cnic" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('cnic', $profile->cnic ?? '') }}" required placeholder="34502-8520385-4" oninput="formatCNIC(this)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Date of Birth <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('date_of_birth', $profile->date_of_birth ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Gender <span class="text-danger">*</span></label>
                            <select name="gender" class="form-select rounded-3 shadow-none border-light-subtle" required>
                                <option value="" disabled {{ old('gender', $profile->gender ?? '') == '' ? 'selected' : '' }}>Select Gender</option>
                                <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ old('gender', $profile->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Nationality <span class="text-danger">*</span></label>
                            <input type="text" name="nationality" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('nationality', $profile->nationality ?? '') }}" required placeholder="Pakistani">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Emergency Contact Name <span class="text-danger">*</span></label>
                            <input type="text" name="emergency_contact_name" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('emergency_contact_name', $profile->emergency_contact_name ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">Emergency Contact Phone <span class="text-danger">*</span></label>
                            <input type="tel" name="emergency_contact_phone" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone ?? '') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">Current Address <span class="text-danger">*</span></label>
                            <textarea name="current_address" class="form-control rounded-3 shadow-none border-light-subtle" rows="2" required>{{ old('current_address', $profile->current_address ?? $profile->address ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">Permanent Address <span class="text-danger">*</span></label>
                            <textarea name="permanent_address" class="form-control rounded-3 shadow-none border-light-subtle" rows="2" required>{{ old('permanent_address', $profile->permanent_address ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-5 pt-4 border-top">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm hover-lift" id="saveProfileBtn">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleEditMode() {
        const view = document.getElementById('viewMode');
        const edit = document.getElementById('editMode');
        
        if (view.style.display === 'none') {
            view.style.display = 'block';
            edit.style.display = 'none';
        } else {
            view.style.display = 'none';
            edit.style.display = 'block';
            window.scrollTo({ top: 400, behavior: 'smooth' });
        }
    }

    // CNIC formatting function
    function formatCNIC(input) {
        let value = input.value.replace(/\D/g, '');
        value = value.substring(0, 13);
        if (value.length >= 12) {
            value = value.replace(/(\d{5})(\d{7})(\d{1})/, '$1-$2-$3');
        } else if (value.length > 5) {
            value = value.replace(/(\d{5})(\d{0,7})/, '$1-$2');
        }
        input.value = value;
    }

    // Handle AJAX submission
    document.getElementById('profileForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = this;
        const formData = new FormData(form);
        const submitBtn = document.getElementById('saveProfileBtn');
        const errorDiv = document.getElementById('ajaxErrorMessage');
        const errorText = document.getElementById('ajaxErrorText');
        const successDiv = document.getElementById('ajaxSuccessMessage');
        const successText = document.getElementById('ajaxSuccessText');
        
        // UI Reset
        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving...';
        
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            
            const data = await response.json();
            
            if (response.ok && data.success) {
                successText.textContent = data.message || 'Profile updated successfully!';
                successDiv.style.display = 'block';
                successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                
                setTimeout(() => window.location.reload(), 1500);
            } else {
                let msg = 'Validation failed. ';
                if (data.errors) msg += Object.values(data.errors).flat()[0];
                errorText.textContent = msg;
                errorDiv.style.display = 'block';
                errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i> Save Changes';
            }
        } catch (error) {
            errorText.textContent = 'A network error occurred. Please try again.';
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-save me-2"></i> Save Changes';
        }
    });

    function submitAvatarForm() {
        const input = document.getElementById('profilePhotoInput');
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validate size (2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Profile photo size must be less than 2MB.');
                input.value = '';
                return;
            }
            
            // Show loading spinner
            const cameraIcon = document.getElementById('cameraIcon');
            cameraIcon.className = 'fas fa-spinner fa-spin extra-small';
            document.getElementById('profileAvatarImg').style.opacity = '0.6';
            
            // Submit form
            document.getElementById('avatarUploadForm').submit();
        }
    }
</script>
@endpush

<style>
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
    .profile-avatar-wrapper { transition: all 0.3s ease; }
    .profile-avatar-wrapper:hover { transform: scale(1.05); border-color: #4f46e5 !important; }
    
    /* Highly identifiable placeholder color */
    .form-control::placeholder {
        color: #adb5bd !important;
        opacity: 1; /* For Firefox */
    }
</style>
