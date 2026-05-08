<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Details | ZenTeams HR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')
@php
// Calculate profile completion percentage based on visible fields in the form
$profileFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address', 
           'emergency_contact_name', 'emergency_contact_phone'];
$totalProfileFields = count($profileFields) + 2; // +2 for phone (users table) and current_address
$filledProfileFields = 0;
if ($profile) {
    foreach ($profileFields as $field) {
        if (!empty($profile->$field)) $filledProfileFields++;
    }
    // Check current_address (for candidates) or address (for employees)
    if (!empty($profile->current_address) || !empty($profile->address)) $filledProfileFields++;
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
            <a href="{{ route('hr.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
            </a>
        </div>
        
        <!-- Flash Messages -->
        @include('hr.partials.flash-messages')
        
        <!-- Profile Completion Alert -->
        @php
            $requiredFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address'];
            $incompleteFields = [];
            if ($profile) {
                foreach ($requiredFields as $field) {
                    if (empty($profile->$field)) {
                        $incompleteFields[] = $field;
                    }
                }
                // Check current_address (for candidates) or address (for employees)
                if (empty($profile->current_address) && empty($profile->address)) {
                    $incompleteFields[] = 'current_address';
                }
            } else {
                // If no profile, all fields are incomplete
                $incompleteFields = array_merge($requiredFields, ['current_address']);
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
                        <h2 class="h4 fw-semibold mb-1">{{ $user->name }}</h2>
                        <p class="text-muted mb-0">Employee ID: {{ $profile->employee_id ?? 'N/A' }} • Profile {{ $profileCompletionPercent }}% Complete</p>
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
                                <span class="fw-medium">{{ $profile->current_address ?? $profile->address ?? '' }}</span>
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
                    <!-- Success Message -->
                    <div id="ajaxSuccessMessage" class="alert alert-success alert-dismissible fade show mb-3" style="display: none;">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18" class="me-2 flex-shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span id="ajaxSuccessText">Profile updated successfully!</span>
                        </div>
                        <button type="button" class="btn-close" onclick="hideSuccessMessage()"></button>
                    </div>
                    
                    <!-- Error Message -->
                    <div id="ajaxErrorMessage" class="alert alert-danger mb-3" style="display: none;">
                        <div class="d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18" class="me-2 flex-shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                            <span id="ajaxErrorText">Please correct the errors below to proceed.</span>
                        </div>
                    </div>
                    <form id="profileForm" method="POST" action="{{ route('hr.profile.update') }}" class="mt-4" novalidate>
                        @csrf
                        @method('PUT')
                        
                        <!-- Validation Summary -->
                        @if($errors->any())
                            <div class="alert alert-danger mb-3">
                                <div class="d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18" class="me-2 flex-shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                    </svg>
                                    <span>Please correct the errors below to proceed.</span>
                                </div>
                            </div>
                        @endif
                        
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
                                <input 
                                    type="tel" 
                                    class="form-control @error('phone') is-invalid @enderror" 
                                    name="phone" 
                                    value="{{ old('phone', Auth::user()->phone) }}" 
                                    required
                                    minlength="11"
                                    maxlength="13"
                                    pattern="^[0-9+]{11,13}$"
                                    title="Phone number must be 11-13 digits (e.g., 03001234567 or +923001234567)"
                                    placeholder="03001234567"
                                >
                                <div class="form-text text-muted small">Format: 03001234567 or +923001234567</div>
                                @error('phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- CNIC -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">CNIC <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('cnic') is-invalid @enderror" 
                                    name="cnic" 
                                    value="{{ old('cnic', isset($profile->cnic) ? substr($profile->cnic, 0, 5) . (strlen($profile->cnic) > 5 ? '-' . substr($profile->cnic, 5, 7) : '') . (strlen($profile->cnic) > 12 ? '-' . substr($profile->cnic, 12, 1) : '') : '') }}" 
                                    required
                                    maxlength="15"
                                    placeholder="34502-8520385-4"
                                    oninput="formatCNIC(this)"
                                    onkeyup="formatCNIC(this)"
                                >
                                <div class="form-text text-muted small">Format: 34502-8520385-4 (5-7-1 digits with dashes)</div>
                                @error('cnic')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Date of Birth -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Date of Birth <span class="text-danger">*</span></label>
                                <input 
                                    type="date" 
                                    class="form-control @error('date_of_birth') is-invalid @enderror" 
                                    name="date_of_birth" 
                                    value="{{ old('date_of_birth', $profile->date_of_birth ?? '') }}" 
                                    required
                                    min="{{ date('Y-m-d', strtotime('-100 years')) }}"
                                    max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                                    title="You must be between 18 and 100 years old"
                                >
                                <div class="form-text text-muted small">Must be 18+ years old (max 100 years)</div>
                                @error('date_of_birth')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Gender -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Gender <span class="text-danger">*</span></label>
                                <select class="form-select @error('gender') is-invalid @enderror" name="gender" required>
                                    <option value="" disabled {{ old('gender', $profile->gender ?? '') == '' ? 'selected' : '' }}>Select Gender</option>
                                    <option value="male" {{ old('gender', $profile->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $profile->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $profile->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('gender')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Nationality -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Nationality <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('nationality') is-invalid @enderror" 
                                    name="nationality" 
                                    value="{{ old('nationality', $profile->nationality ?? '') }}" 
                                    required
                                    minlength="2"
                                    maxlength="50"
                                    pattern="^[a-zA-Z\s]+$"
                                    title="Nationality must contain only letters (e.g., Pakistani)"
                                    placeholder="e.g., Pakistani"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                                >
                                @error('nationality')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Current Address -->
                            <div class="col-12">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Current Address <span class="text-danger">*</span></label>
                                <textarea 
                                    class="form-control @error('current_address') is-invalid @enderror" 
                                    name="current_address" 
                                    rows="2" 
                                    required
                                    minlength="10"
                                    maxlength="200"
                                    placeholder="Enter your complete current address (minimum 10 characters)"
                                >{{ old('current_address', $profile->current_address ?? $profile->address ?? '') }}</textarea>
                                <div class="form-text text-muted small">Minimum 10 characters</div>
                                @error('current_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Permanent Address -->
                            <div class="col-12">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Permanent Address <span class="text-danger">*</span></label>
                                <textarea 
                                    class="form-control @error('permanent_address') is-invalid @enderror" 
                                    name="permanent_address" 
                                    rows="2" 
                                    required
                                    minlength="10"
                                    maxlength="200"
                                    placeholder="Enter your complete permanent address (minimum 10 characters)"
                                >{{ old('permanent_address', $profile->permanent_address ?? '') }}</textarea>
                                <div class="form-text text-muted small">Minimum 10 characters</div>
                                @error('permanent_address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Emergency Contact Name -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Name <span class="text-danger">*</span></label>
                                <input 
                                    type="text" 
                                    class="form-control @error('emergency_contact_name') is-invalid @enderror" 
                                    name="emergency_contact_name" 
                                    value="{{ old('emergency_contact_name', $profile->emergency_contact_name ?? '') }}" 
                                    required
                                    minlength="2"
                                    maxlength="50"
                                    pattern="^[a-zA-Z\s]+$"
                                    title="Name must contain only letters and spaces"
                                    placeholder="e.g., Ali Khan"
                                    oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')"
                                >
                                @error('emergency_contact_name')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- Emergency Contact Phone -->
                            <div class="col-md-6">
                                <label class="form-label text-uppercase text-secondary small" style="font-size: 0.75rem; letter-spacing: 0.5px;">Emergency Contact Phone <span class="text-danger">*</span></label>
                                <input 
                                    type="tel" 
                                    class="form-control @error('emergency_contact_phone') is-invalid @enderror" 
                                    name="emergency_contact_phone" 
                                    value="{{ old('emergency_contact_phone', $profile->emergency_contact_phone ?? '') }}" 
                                    required
                                    minlength="11"
                                    maxlength="13"
                                    pattern="^[0-9+]{11,13}$"
                                    title="Phone number must be 11-13 digits"
                                    placeholder="03001234567"
                                >
                                <div class="form-text text-muted small">Format: 03001234567</div>
                                @error('emergency_contact_phone')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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

// CNIC formatting function
function formatCNIC(input) {
    // Remove all non-digit characters
    let value = input.value.replace(/\D/g, '');
    
    // Limit to 13 digits
    value = value.substring(0, 13);
    
    // Add dashes in format 5-7-1
    if (value.length >= 12) {
        value = value.replace(/(\d{5})(\d{7})(\d{1})/, '$1-$2-$3');
    } else if (value.length > 5) {
        value = value.replace(/(\d{5})(\d{0,7})/, '$1-$2');
    }
    
    input.value = value;
}

// Real-time validation functions
function validateNumeric(input, fieldName) {
    const value = input.value;
    const regex = /^[0-9+]*$/;
    if (value && !regex.test(value)) {
        input.value = value.replace(/[^0-9+]/g, '');
        showFieldError(input, fieldName + ' should only contain numbers');
    } else {
        clearFieldError(input);
    }
}

function validateString(input, fieldName) {
    const value = input.value;
    const regex = /^[a-zA-Z\s]*$/;
    if (value && !regex.test(value)) {
        input.value = value.replace(/[^a-zA-Z\s]/g, '');
        showFieldError(input, fieldName + ' should only contain letters and spaces');
    } else {
        clearFieldError(input);
    }
}

function validateAddress(input) {
    const value = input.value;
    const regex = /^[a-zA-Z0-9\s,.-]*$/;
    if (value && !regex.test(value)) {
        input.value = value.replace(/[^a-zA-Z0-9\s,.-]/g, '');
        showFieldError(input, 'Address should only contain letters, numbers, spaces, and punctuation');
    } else {
        clearFieldError(input);
    }
}

function showFieldError(input, message) {
    input.classList.add('is-invalid');
    let feedback = input.parentNode.querySelector('.invalid-feedback');
    if (!feedback) {
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback d-block';
        input.parentNode.appendChild(feedback);
    }
    feedback.textContent = message;
}

function clearFieldError(input) {
    input.classList.remove('is-invalid');
    const feedback = input.parentNode.querySelector('.invalid-feedback');
    if (feedback) feedback.remove();
}

function hideSuccessMessage() {
    document.getElementById('ajaxSuccessMessage').style.display = 'none';
}

// Add real-time validation to inputs
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    
    // Numeric fields (phone numbers only - CNIC handled separately with formatCNIC)
    form.querySelectorAll('[name="phone"], [name="emergency_contact_phone"]').forEach(input => {
        input.addEventListener('input', function() {
            validateNumeric(this, 'Phone number');
        });
    });
    
    // String fields (letters only)
    form.querySelectorAll('[name="nationality"], [name="emergency_contact_name"]').forEach(input => {
        input.addEventListener('input', function() {
            const fieldName = this.name === 'nationality' ? 'Nationality' : 'Emergency contact name';
            validateString(this, fieldName);
        });
    });
    
    // Address fields
    form.querySelectorAll('[name="current_address"], [name="permanent_address"]').forEach(input => {
        input.addEventListener('input', function() {
            validateAddress(this);
        });
    });
});

// Handle form submission via AJAX
document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const errorDiv = document.getElementById('ajaxErrorMessage');
    const errorText = document.getElementById('ajaxErrorText');
    const successDiv = document.getElementById('ajaxSuccessMessage');
    const successText = document.getElementById('ajaxSuccessText');
    
    // Clear previous states
    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';
    form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
    
    // Validate all required fields before submission
    let hasErrors = false;
    const requiredFields = ['phone', 'cnic', 'date_of_birth', 'gender', 'nationality', 'current_address', 'permanent_address', 'emergency_contact_name', 'emergency_contact_phone'];
    
    for (const fieldName of requiredFields) {
        const input = form.querySelector(`[name="${fieldName}"]`);
        if (input && !input.value.trim()) {
            input.classList.add('is-invalid');
            const feedback = document.createElement('div');
            feedback.className = 'invalid-feedback d-block';
            feedback.textContent = 'This field is required';
            input.parentNode.appendChild(feedback);
            hasErrors = true;
        }
    }
    
    if (hasErrors) {
        errorText.textContent = 'Please fill in all required fields';
        errorDiv.style.display = 'block';
        return;
    }
    
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        const data = await response.json();
        
        if (response.ok && data.success) {
            // Show success message (no alert, no page reload)
            successText.textContent = data.message || 'Profile updated successfully!';
            successDiv.style.display = 'block';
            // Scroll to top of form
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
            
            // Reload page after 2 seconds to show updated data in view mode
            setTimeout(() => {
                window.location.reload();
            }, 2000);
        } else {
            // Show validation errors
            if (data.errors) {
                let errorHtml = '<ul class="mb-0 ps-3">';
                for (const [field, messages] of Object.entries(data.errors)) {
                    const input = form.querySelector(`[name="${field}"]`);
                    if (input) {
                        input.classList.add('is-invalid');
                        const feedback = document.createElement('div');
                        feedback.className = 'invalid-feedback d-block';
                        feedback.textContent = messages[0];
                        input.parentNode.appendChild(feedback);
                    }
                    errorHtml += `<li>${messages[0]}</li>`;
                }
                errorHtml += '</ul>';
                errorText.innerHTML = errorHtml;
            } else {
                errorText.textContent = data.message || 'An error occurred while updating your profile.';
            }
            errorDiv.style.display = 'block';
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (error) {
        console.error('Error:', error);
        errorText.textContent = 'Network error. Please check your connection and try again.';
        errorDiv.style.display = 'block';
    }
});
</script>
</body>
</html>
