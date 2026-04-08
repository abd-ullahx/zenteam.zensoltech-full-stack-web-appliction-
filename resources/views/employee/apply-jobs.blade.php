<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Job - Zenteam</title>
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
                <!-- Job Header -->
                <div class="job-header">
                    <div class="d-flex align-items-center gap-4">
                        <div class="job-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-1">Senior Software Engineer</h2>
                            <p class="mb-0 opacity-75">Information Technology Department</p>
                            <small class="opacity-50">Posted: February 10, 2025</small>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left Column - Job Details -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3">Job Description</h5>
                                <p class="text-secondary mb-4">
                                    We are seeking a highly skilled Senior Software Engineer to join our Information Technology Department. 
                                    The ideal candidate will be responsible for developing and maintaining government portal systems, 
                                    ensuring security, scalability, and reliability of applications.
                                </p>

                                <h5 class="fw-bold mb-3">Key Responsibilities</h5>
                                <ul class="text-secondary mb-4">
                                    <li>Design and develop web applications using modern technologies</li>
                                    <li>Collaborate with cross-functional teams to define system requirements</li>
                                    <li>Implement security best practices and data protection measures</li>
                                    <li>Maintain and optimize existing government portal systems</li>
                                    <li>Provide technical guidance to junior developers</li>
                                </ul>

                                <h5 class="fw-bold mb-3">Requirements</h5>
                                <ul class="text-secondary mb-4">
                                    <li>Bachelor's degree in Computer Science or related field</li>
                                    <li>5+ years of experience in software development</li>
                                    <li>Strong knowledge of React, TypeScript, and Node.js</li>
                                    <li>Experience with database management systems</li>
                                    <li>Excellent problem-solving and communication skills</li>
                                </ul>

                                <h5 class="fw-bold mb-3">Job Details</h5>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Location</div>
                                            <div class="job-detail-value">Islamabad, Pakistan</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Job Type</div>
                                            <div class="job-detail-value">Full-time</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Experience Level</div>
                                            <div class="job-detail-value">Senior Level</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="job-detail-card">
                                            <div class="job-detail-label">Salary Range</div>
                                            <div class="job-detail-value">PKR 150,000 - 250,000</div>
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
                                
                                <form action="{{ route('employee.job.apply.store') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Upload Resume <span class="text-danger">*</span></label>
                                        <div class="upload-box" onclick="document.getElementById('resume').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p class="mb-1 text-primary fw-medium">Choose File</p>
                                            <small class="text-secondary">PDF, DOC, or DOCX (Max 5MB)</small>
                                            <input type="file" id="resume" name="resume" class="d-none" accept=".pdf,.doc,.docx" required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Upload Degree / Transcript <span class="text-danger">*</span></label>
                                        <div class="upload-box" onclick="document.getElementById('degree').click()">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <p class="mb-1 text-primary fw-medium">Choose File</p>
                                            <small class="text-secondary">PDF, JPG, JPEG, or PNG (Max 5MB)</small>
                                            <input type="file" id="degree" name="degree" class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-medium">Cover Letter (Optional)</label>
                                        <textarea name="cover_letter" class="form-control" rows="4" placeholder="Write a brief cover letter..."></textarea>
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
        // File upload feedback
        document.getElementById('resume').addEventListener('change', function() {
            if (this.files.length > 0) {
                const box = this.closest('.upload-box');
                box.style.borderColor = '#27AE60';
                box.innerHTML = '<i class="fas fa-check-circle text-success"></i><p class="mb-1 text-success fw-medium">' + this.files[0].name + '</p><small class="text-secondary">Click to change file</small><input type="file" id="resume" name="resume" class="d-none" accept=".pdf,.doc,.docx" required>';
            }
        });

        document.getElementById('degree').addEventListener('change', function() {
            if (this.files.length > 0) {
                const box = this.closest('.upload-box');
                box.style.borderColor = '#27AE60';
                box.innerHTML = '<i class="fas fa-check-circle text-success"></i><p class="mb-1 text-success fw-medium">' + this.files[0].name + '</p><small class="text-secondary">Click to change file</small><input type="file" id="degree" name="degree" class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>';
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
