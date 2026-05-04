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
    <title>Apply for {{ $job->title }} - Zenteam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/employee-dashboard.css') }}" rel="stylesheet">
    <style>
        .job-header {
            background: linear-gradient(135deg, #7B1F5E 0%, #A62D7F 100%);
            color: white;
            padding: 2rem;
            border-radius: 16px;
            margin-bottom: 2rem;
        }
        .job-icon {
            width: 64px;
            height: 64px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }
        .upload-box {
            border: 2px dashed #E2E8F0;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .upload-box:hover {
            border-color: #7B1F5E;
            background: #FAF5F8;
        }
        .upload-box i {
            font-size: 2rem;
            color: #7B1F5E;
            margin-bottom: 0.5rem;
        }
        .job-detail-card {
            background: #F8F9FA;
            border-radius: 12px;
            padding: 1.5rem;
            height: 100%;
        }
        .job-detail-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6C757D;
            margin-bottom: 0.25rem;
        }
        .job-detail-value {
            font-weight: 600;
            color: #212529;
        }
        .submit-btn {
            background: #0D6EFD;
            border: none;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }
        .submit-btn:hover {
            background: #0B5ED7;
        }
        .note-box {
            background: #E7F3FF;
            border-left: 4px solid #0D6EFD;
            padding: 1rem;
            border-radius: 8px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="bg-dashboard">
    <div class="d-flex flex-column min-vh-100">
        @include('employee.header')

        <main class="main-content flex-grow-1 p-4">
            <div class="container-fluid">
                <!-- Flash Messages -->
                @include('employee.partials.flash-messages')

                <!-- Job Header -->
                <div class="job-header">
                    <div class="d-flex align-items-center gap-4">
                        <div class="job-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1">{{ $job->title }}</h2>
                            <p class="mb-0 opacity-75">{{ $job->department }} Department</p>
                            <small class="opacity-50">Posted: {{ $job->created_at->format('F d, Y') }}</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left Column - Job Details -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Job Description</h5>
                                <div class="text-secondary mb-4">
                                    {!! nl2br(e($job->description)) !!}
                                </div>

                                <h5 class="fw-bold mb-3">Requirements</h5>
                                <div class="text-secondary mb-4">
                                    {!! nl2br(e($job->requirements)) !!}
                                </div>

                                <h5 class="fw-bold mb-3">Job Details</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Location</div>
                                            <div class="job-detail-value">{{ $job->location }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Employment Type</div>
                                            <div class="job-detail-value">{{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Salary</div>
                                            <div class="job-detail-value">
                                                @if($job->salary)
                                                    PKR {{ number_format($job->salary) }}
                                                @else
                                                    Negotiable
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Application Form -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4">Submit Application</h5>
                                
                                <form action="{{ route('employee.apply-jobs.submit', $job->id) }}" method="POST" enctype="multipart/form-data" id="applicationForm">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Upload Resume <span class="text-danger">*</span></label>
                                        <div class="upload-box" id="resumeBox" onclick="document.getElementById('resume').click()">
                                            <i class="fas fa-cloud-upload-alt" id="resumeIcon"></i>
                                            <p class="mb-1 text-primary fw-medium" id="resumeText">Choose File</p>
                                            <small class="text-secondary" id="resumeSubtext">PDF, DOC, or DOCX (Max 5MB)</small>
                                            <input type="file" id="resume" name="resume" class="d-none" accept=".pdf,.doc,.docx" required>
                                        </div>
                                        <div id="resumeError" class="text-danger small mt-2 d-none"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Upload Degree / Transcript <span class="text-danger">*</span></label>
                                        <div class="upload-box" id="degreeBox" onclick="document.getElementById('additional_documents').click()">
                                            <i class="fas fa-cloud-upload-alt" id="degreeIcon"></i>
                                            <p class="mb-1 text-primary fw-medium" id="degreeText">Choose File</p>
                                            <small class="text-secondary" id="degreeSubtext">PDF, JPG, JPEG, or PNG (Max 5MB)</small>
                                            <input type="file" id="additional_documents" name="additional_documents" class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>
                                        </div>
                                        <div id="degreeError" class="text-danger small mt-2 d-none"></div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Cover Letter (Optional)</label>
                                        <textarea name="cover_letter" id="cover_letter" class="form-control" rows="4" placeholder="Write a brief cover letter explaining why you're suitable for this position..."></textarea>
                                        <small class="text-muted mt-1 d-block"><span id="charCount">0</span>/2000 characters</small>
                                    </div>

                                    <div class="note-box mb-4">
                                        <p class="mb-0">
                                            <strong>Note:</strong> By submitting this application, you agree to our terms and conditions. 
                                            Your information will be reviewed by the HR department.
                                        </p>
                                    </div>

                                    <button type="submit" class="btn btn-primary submit-btn w-100">
                                        <i class="fas fa-paper-plane me-2"></i> Submit Application
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File upload feedback - Resume
        document.getElementById('resume').addEventListener('change', function() {
            if (this.files.length > 0) {
                const box = document.getElementById('resumeBox');
                const icon = document.getElementById('resumeIcon');
                const text = document.getElementById('resumeText');
                const subtext = document.getElementById('resumeSubtext');
                
                box.style.borderColor = '#27AE60';
                box.style.background = '#F0FFF4';
                icon.className = 'fas fa-check-circle text-success';
                icon.style.fontSize = '2rem';
                text.textContent = this.files[0].name;
                text.className = 'mb-1 text-success fw-medium';
                subtext.textContent = 'Click to change file';
            }
        });

        // File upload feedback - Degree/Additional Documents
        document.getElementById('additional_documents').addEventListener('change', function() {
            if (this.files.length > 0) {
                const box = document.getElementById('degreeBox');
                const icon = document.getElementById('degreeIcon');
                const text = document.getElementById('degreeText');
                const subtext = document.getElementById('degreeSubtext');
                
                box.style.borderColor = '#27AE60';
                box.style.background = '#F0FFF4';
                icon.className = 'fas fa-check-circle text-success';
                icon.style.fontSize = '2rem';
                text.textContent = this.files[0].name;
                text.className = 'mb-1 text-success fw-medium';
                subtext.textContent = 'Click to change file';
            }
        });

        // Character counter for cover letter
        document.getElementById('cover_letter').addEventListener('input', function() {
            const count = this.value.length;
            document.getElementById('charCount').textContent = count;
            
            if (count > 2000) {
                document.getElementById('charCount').classList.add('text-danger');
                document.getElementById('charCount').classList.remove('text-muted');
            } else {
                document.getElementById('charCount').classList.remove('text-danger');
                document.getElementById('charCount').classList.add('text-muted');
            }
        });

        // Form validation
        document.getElementById('applicationForm').addEventListener('submit', function(e) {
            let isValid = true;
            
            // Check resume
            const resume = document.getElementById('resume');
            const resumeError = document.getElementById('resumeError');
            if (!resume.files.length) {
                e.preventDefault();
                resumeError.textContent = 'Please upload your resume.';
                resumeError.classList.remove('d-none');
                isValid = false;
            } else {
                resumeError.classList.add('d-none');
            }
            
            // Check additional documents
            const degree = document.getElementById('additional_documents');
            const degreeError = document.getElementById('degreeError');
            if (!degree.files.length) {
                e.preventDefault();
                degreeError.textContent = 'Please upload your degree/transcript.';
                degreeError.classList.remove('d-none');
                isValid = false;
            } else {
                degreeError.classList.add('d-none');
            }
            
            return isValid;
        });
    </script>
    @stack('scripts')
</body>
</html>
