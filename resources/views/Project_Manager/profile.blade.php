<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Profile | ZenTeams Manager</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/manager.css') }}">
    
    <style>
        .extra-small { font-size: 0.7rem; }
        .tracking-wider { letter-spacing: 0.05em; }
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
        
        .main-content {
            margin-left: 280px;
            padding-top: 84px;
        }
        @media (max-width: 991px) {
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body class="bg-light">
    @include('Project_Manager.header')

    @php
    $profileFields = ['cnic', 'date_of_birth', 'gender', 'nationality', 'permanent_address', 'emergency_contact_name', 'emergency_contact_phone'];
    $totalProfileFields = count($profileFields) + 2; 
    $filledProfileFields = 0;
    if ($profile) {
        foreach ($profileFields as $field) {
            if (!empty($profile->$field)) $filledProfileFields++;
        }
        if (!empty($profile->current_address) || !empty($profile->address)) $filledProfileFields++;
        if (!empty($user->phone)) $filledProfileFields++;
    }
    $profileCompletionPercent = $totalProfileFields > 0 ? round(($filledProfileFields / $totalProfileFields) * 100) : 0;
    @endphp

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid animate__animated animate__fadeIn">
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3">
                <div>
                    <h1 class="h3 fw-bold text-dark mb-1">Personal Profile</h1>
                    <p class="text-secondary small mb-0">Manage your identity and professional information</p>
                </div>
                <div>
                    <a href="{{ route('manager.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                        <i class="fas fa-arrow-left me-2"></i> Dashboard
                    </a>
                </div>
            </div>

            <!-- Profile Summary Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
                <div class="card-body p-4 p-xl-5">
                    <div class="row align-items-center g-4">
                        <div class="col-auto">
                            <div class="position-relative">
                                <form id="avatarUploadForm" action="{{ route('manager.profile.upload-photo') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="profile-avatar-wrapper shadow-sm rounded-circle p-1 bg-white border border-primary border-opacity-10" style="cursor: pointer; width: 108px; height: 108px; display: flex; align-items: center; justify-content: center; overflow: hidden;" onclick="document.getElementById('profilePhotoInput').click();">
                                        <img id="profileAvatarImg" src="{{ $user->profile_photo_url }}" class="rounded-circle object-fit-cover" style="width: 100px; height: 100px;" alt="{{ $user->name }}">
                                    </div>
                                    <div class="position-absolute bottom-0 end-0 mb-0 me-0 animate__animated animate__zoomIn" style="cursor: pointer; transition: all 0.2s;" onclick="document.getElementById('profilePhotoInput').click();">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm hover-lift" style="width: 30px; height: 30px; border: 2px solid white;">
                                            <i class="fas fa-camera extra-small" id="cameraIcon"></i>
                                        </div>
                                    </div>
                                    <input type="file" id="profilePhotoInput" name="profile_photo" accept="image/jpeg,image/png,image/jpg" style="display: none;" onchange="submitAvatarForm()">
                                </form>
                            </div>
                        </div>
                        <div class="col">
                            <h2 class="fw-bold text-dark mb-1">{{ $user->name }}</h2>
                            <p class="text-secondary mb-3"><i class="far fa-envelope me-2"></i>{{ $user->email }}</p>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-bold">
                                    <i class="fas fa-id-badge me-2"></i>Manager ID: {{ $profile->employee_id ?? 'ZEN-'.$user->id }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-auto text-md-end">
                            <div class="p-3 rounded-4 bg-light border text-center">
                                <h6 class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-2">Profile Completion</h6>
                                <div class="progress rounded-pill mb-2" style="height: 10px; width: 120px;">
                                    <div class="progress-bar {{ $profileCompletionPercent >= 80 ? 'bg-success' : 'bg-warning' }}" role="progressbar" style="width: {{ $profileCompletionPercent }}%"></div>
                                </div>
                                <span class="fw-bold text-dark">{{ $profileCompletionPercent }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4 p-xl-5">
                    @include('Project_Manager.partials.flash-messages')

                    <div id="viewMode">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark mb-0">General Information</h5>
                            <button onclick="toggleEditMode()" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm hover-lift">
                                <i class="fas fa-edit me-2"></i> Edit Details
                            </button>
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Phone Number</label>
                                    <p class="fw-bold text-dark mb-0">{{ $user->phone ?: 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">CNIC Number</label>
                                    <p class="fw-bold text-dark mb-0">{{ $profile->cnic ?: 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Date of Birth</label>
                                    <p class="fw-bold text-dark mb-0">
                                        @if($profile && $profile->date_of_birth)
                                            {{ is_string($profile->date_of_birth) ? $profile->date_of_birth : $profile->date_of_birth->format('Y-m-d') }}
                                        @else
                                            Not provided
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Gender</label>
                                    <p class="fw-bold text-dark mb-0 text-capitalize">{{ $profile->gender ?: 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Nationality</label>
                                    <p class="fw-bold text-dark mb-0">{{ $profile->nationality ?: 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Emergency Contact</label>
                                    <p class="fw-bold text-dark mb-0">{{ $profile->emergency_contact_name ?: 'Not provided' }}</p>
                                    @if($profile && $profile->emergency_contact_phone)
                                        <small class="text-secondary">{{ $profile->emergency_contact_phone }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Living Address</label>
                                    <p class="fw-bold text-dark mb-0">{{ $profile->address ?: 'Not provided' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 bg-light border h-100">
                                    <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Permanent Residence</label>
                                    <p class="fw-bold text-dark mb-0">{{ $profile->permanent_address ?: 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="editMode" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold text-dark mb-0">Update Profile</h5>
                            <button onclick="toggleEditMode()" class="btn btn-light rounded-pill px-4 border fw-bold">Cancel</button>
                        </div>

                        <form id="profileForm" method="POST" action="{{ route('manager.profile.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone</label>
                                    <input type="tel" name="phone" class="form-control rounded-3" value="{{ $user->phone }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">CNIC</label>
                                    <input type="text" name="cnic" id="cnic_input" class="form-control rounded-3" value="{{ $profile->cnic ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Date of Birth</label>
                                    <input type="date" name="date_of_birth" class="form-control rounded-3" value="{{ ($profile && $profile->date_of_birth) ? (is_string($profile->date_of_birth) ? $profile->date_of_birth : $profile->date_of_birth->format('Y-m-d')) : '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Gender</label>
                                    <select name="gender" class="form-select rounded-3" required>
                                        <option value="male" {{ ($profile->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ ($profile->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ ($profile->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Nationality</label>
                                    <input type="text" name="nationality" class="form-control rounded-3" value="{{ $profile->nationality ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Emergency Contact Name</label>
                                    <input type="text" name="emergency_contact_name" class="form-control rounded-3" value="{{ $profile->emergency_contact_name ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Emergency Contact Phone</label>
                                    <input type="tel" name="emergency_contact_phone" class="form-control rounded-3" value="{{ $profile->emergency_contact_phone ?? '' }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Living Address</label>
                                    <textarea name="address" class="form-control rounded-3" rows="2" required>{{ $profile->address ?? '' }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Permanent Residence</label>
                                    <textarea name="permanent_address" class="form-control rounded-3" rows="2" required>{{ $profile->permanent_address ?? '' }}</textarea>
                                </div>
                            </div>
                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold" id="saveProfileBtn">Save Changes</button>
                            </div>
                        </form>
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

        const cnicInput = document.getElementById('cnic_input');
        if (cnicInput) {
            cnicInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 13) value = value.substring(0, 13);
                let formatted = '';
                if (value.length > 0) {
                    formatted = value.substring(0, 5);
                    if (value.length > 5) {
                        formatted += '-' + value.substring(5, 12);
                        if (value.length > 12) formatted += '-' + value.substring(12, 13);
                    }
                }
                e.target.value = formatted;
            });
        }

        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = this;
            const submitBtn = document.getElementById('saveProfileBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Saving...';
            
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                if (data.success) window.location.reload();
                else {
                    let msg = 'Validation failed: ';
                    if (data.errors) {
                        msg = '<ul>';
                        for (const [field, errors] of Object.entries(data.errors)) {
                            msg += `<li>${errors[0]}</li>`;
                            const input = form.querySelector(`[name="${field}"]`);
                            if (input) input.classList.add('is-invalid');
                        }
                        msg += '</ul>';
                    } else if (data.message) {
                        msg = data.message;
                    }
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'alert alert-danger border-0 rounded-4 mt-3';
                    errorDiv.innerHTML = msg;
                    form.prepend(errorDiv);
                    
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = 'Save Changes';
                }
            } catch (error) {
                alert('Network error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = 'Save Changes';
            }
        });

        function submitAvatarForm() {
            const input = document.getElementById('profilePhotoInput');
            if (input.files && input.files[0]) {
                const file = input.files[0];
                if (file.size > 2 * 1024 * 1024) {
                    alert('Profile photo size must be less than 2MB.');
                    input.value = '';
                    return;
                }
                document.getElementById('cameraIcon').className = 'fas fa-spinner fa-spin extra-small';
                document.getElementById('profileAvatarImg').style.opacity = '0.6';
                document.getElementById('avatarUploadForm').submit();
            }
        }
    </script>
</body>
</html>
