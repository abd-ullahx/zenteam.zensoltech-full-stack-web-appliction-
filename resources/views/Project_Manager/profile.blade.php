<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    <title>ZenTeams | My Profile</title>
    <style>
        .profile-glass-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        .avatar-container {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto;
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0;
        }

        .profile-stat-box {
            padding: 1.25rem;
            border-radius: 20px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            transition: all 0.3s ease;
        }

        .profile-stat-box:hover {
            transform: translateY(-3px);
            background: #fff;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="bg-light">
    @include('Project_Manager.header')
    @include('Project_Manager.partials.flash-messages')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 animate__animated animate__fadeInDown">
                <div class="text-center text-md-start">
                    <h1 class="h2 fw-bold text-dark mb-1">My Profile</h1>
                    <p class="text-secondary mb-0">Manage your professional identity and personal settings</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('manager.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                        <i class="fas fa-arrow-left me-2"></i>Dashboard
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- Profile Summary Card -->
                <div class="col-lg-4">
                    <div class="profile-glass-card p-4 text-center animate__animated animate__fadeInLeft">
                        <div class="avatar-container mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3B82F6&color=fff&size=140" class="avatar-img" alt="{{ $user->name }}">
                            <div class="position-absolute bottom-0 end-0">
                                <button class="btn btn-primary btn-sm rounded-circle shadow-sm p-2" style="width: 36px; height: 36px;">
                                    <i class="fas fa-camera"></i>
                                </button>
                            </div>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">{{ $user->name }}</h4>
                        <p class="text-secondary mb-4 text-capitalize"><i class="fas fa-user-shield me-2 text-primary"></i>{{ $user->role }}</p>
                        
                        <div class="d-grid gap-2 mb-4">
                            <div class="profile-stat-box text-start">
                                <div class="info-label">Member Since</div>
                                <div class="info-value">{{ $user->created_at->format('M d, Y') }}</div>
                            </div>
                            <div class="profile-stat-box text-start">
                                <div class="info-label">Employee ID</div>
                                <div class="info-value">{{ $profile->employee_id ?? 'ZEN-'.str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</div>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger rounded-pill w-100 fw-bold">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout Session
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Detailed Info Card -->
                <div class="col-lg-8">
                        <!-- Mode Switcher -->
                        <div id="viewMode">
                            <div class="p-4 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Personal Information</h5>
                                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold hover-lift shadow-sm" onclick="toggleEditMode()">
                                    <i class="fas fa-edit me-2"></i> Update Details
                                </button>
                            </div>
                            <div class="p-4">
                                <div class="row g-4 mb-5">
                                    <div class="col-md-6">
                                        <div class="info-label">Email Address</div>
                                        <div class="info-value">{{ $user->email }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Phone Number</div>
                                        <div class="info-value">{{ $user->phone ?? 'Not Linked' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Current Designation</div>
                                        <div class="info-value text-capitalize">{{ $user->role }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Department</div>
                                        <div class="info-value">{{ $profile->department ?? 'Management' }}</div>
                                    </div>
                                </div>

                                <h5 class="fw-bold mb-4 pt-2 border-top">Extended Details</h5>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="info-label">CNIC / ID Number</div>
                                        <div class="info-value">{{ $profile->cnic ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Date of Birth</div>
                                        <div class="info-value">{{ $profile->date_of_birth ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Gender</div>
                                        <div class="info-value text-capitalize">{{ $profile->gender ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Nationality</div>
                                        <div class="info-value">{{ $profile->nationality ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="info-label">Residential Address</div>
                                        <div class="info-value">{{ $profile->address ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Emergency Contact</div>
                                        <div class="info-value">{{ $profile->emergency_contact_name ?? 'Not Provided' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-label">Emergency Phone</div>
                                        <div class="info-value">{{ $profile->emergency_contact_phone ?? 'Not Provided' }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Mode -->
                        <div id="editMode" style="display: none;">
                            <div class="p-4 border-bottom bg-light bg-opacity-50 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Update Personal Profile</h5>
                                <button type="button" class="btn btn-light rounded-pill px-4 border fw-bold" onclick="toggleEditMode()">
                                    <i class="fas fa-times me-2"></i> Cancel
                                </button>
                            </div>
                            <div class="p-4">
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

                                <form id="profileForm" method="POST" action="{{ route('manager.profile.update') }}" novalidate>
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-secondary">Phone Number <span class="text-danger">*</span></label>
                                            <input type="tel" name="phone" class="form-control rounded-3 shadow-none border-light-subtle" value="{{ old('phone', $user->phone) }}" required placeholder="03001234567">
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
                                            <label class="form-label fw-bold small text-secondary">Residential Address <span class="text-danger">*</span></label>
                                            <textarea name="address" class="form-control rounded-3 shadow-none border-light-subtle" rows="2" required>{{ old('address', $profile->address ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm hover-lift" id="saveProfileBtn">
                                            <i class="fas fa-save me-2"></i> Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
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
                    else if (data.message) msg = data.message;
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
    </script>
</body>
</html>
