@extends('layouts.employee')

@section('title', 'Apply for ' . $job->title)

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="animate__animated animate__fadeInLeft">
            <h1 class="h3 fw-bold mb-1 text-dark">Job Application</h1>
            <p class="text-secondary small mb-0">Join our growing team and shape the future of technology.</p>
        </div>
        <div class="animate__animated animate__fadeInRight">
            <a href="{{ route('employee.available-jobs') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm hover-lift bg-white fw-bold">
                <i class="fas fa-arrow-left me-2"></i> Back to Openings
            </a>
        </div>
    </div>

    <!-- Job Hero Section -->
    <div class="card border-0 shadow-sm rounded-5 overflow-hidden mb-4 bg-white animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
        <div class="card-body p-4 p-xl-5 bg-primary bg-opacity-10">
            <div class="row align-items-center g-4">
                <div class="col-auto">
                    <div class="stat-icon bg-primary text-white shadow-sm" style="width: 70px; height: 70px;">
                        <i class="fas fa-briefcase fs-3"></i>
                    </div>
                </div>
                <div class="col">
                    <h2 class="fw-bold text-dark mb-1">{{ $job->title }}</h2>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <span class="text-secondary small fw-bold"><i class="fas fa-building me-1"></i> {{ $job->department }} Department</span>
                        <span class="text-secondary small fw-bold"><i class="fas fa-map-marker-alt me-1"></i> {{ $job->location }}</span>
                        <span class="badge rounded-pill bg-white text-primary border px-3 py-1 extra-small fw-bold">Posted {{ $job->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Job Details -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-5 bg-white mb-4 animate__animated animate__fadeInLeft" style="animation-delay: 0.2s">
                <div class="card-body p-4 p-xl-5">
                    <section class="mb-5">
                        <h5 class="fw-bold text-dark mb-3 border-start border-4 border-primary ps-3">Role Description</h5>
                        <div class="text-secondary small line-height-relaxed">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </section>

                    <section class="mb-5">
                        <h5 class="fw-bold text-dark mb-3 border-start border-4 border-primary ps-3">Core Requirements</h5>
                        <div class="text-secondary small line-height-relaxed">
                            {!! nl2br(e($job->requirements)) !!}
                        </div>
                    </section>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light border h-100">
                                <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Employment</label>
                                <p class="fw-bold text-dark mb-0 small">{{ ucfirst(str_replace('_', ' ', $job->employment_type)) }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light border h-100">
                                <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Offered Salary</label>
                                <p class="fw-bold text-primary mb-0 small">{{ $job->salary ? 'PKR ' . number_format($job->salary) : 'Market Competitive' }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light border h-100">
                                <label class="text-secondary extra-small fw-bold text-uppercase tracking-wider mb-1">Experience</label>
                                <p class="fw-bold text-dark mb-0 small">Mid-Senior Level</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Application Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-5 bg-white sticky-top animate__animated animate__fadeInRight" style="top: 2rem; animation-delay: 0.3s">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-dark mb-4">Apply Now</h5>
                    
                    <form action="{{ route('employee.apply-jobs.submit', $job->id) }}" method="POST" enctype="multipart/form-data" id="applicationForm">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Updated Resume <span class="text-danger">*</span></label>
                            <div class="upload-dropzone" id="resumeDropzone" onclick="document.getElementById('resume').click()">
                                <i class="fas fa-cloud-upload-alt text-primary mb-2" id="resumeIcon"></i>
                                <p class="mb-1 small fw-bold text-dark" id="resumeText">Click to upload CV</p>
                                <p class="extra-small text-secondary mb-0" id="resumeSubtext">PDF, DOC (Max 5MB)</p>
                                <input type="file" id="resume" name="resume" class="d-none" accept=".pdf,.doc,.docx" required>
                            </div>
                            <div id="resumeError" class="text-danger extra-small mt-2 d-none"></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Academic Credentials <span class="text-danger">*</span></label>
                            <div class="upload-dropzone" id="degreeDropzone" onclick="document.getElementById('additional_documents').click()">
                                <i class="fas fa-file-invoice text-primary mb-2" id="degreeIcon"></i>
                                <p class="mb-1 small fw-bold text-dark" id="degreeText">Degree/Transcript</p>
                                <p class="extra-small text-secondary mb-0" id="degreeSubtext">Scan Copy (Max 5MB)</p>
                                <input type="file" id="additional_documents" name="additional_documents" class="d-none" accept=".pdf,.jpg,.jpeg,.png" required>
                            </div>
                            <div id="degreeError" class="text-danger extra-small mt-2 d-none"></div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Cover Letter (Optional)</label>
                            <textarea name="cover_letter" id="cover_letter" class="form-control rounded-4 shadow-none border-light-subtle small" rows="5" placeholder="Share why you're a great fit..."></textarea>
                            <div class="d-flex justify-content-end mt-1">
                                <small class="text-secondary extra-small"><span id="charCount">0</span>/2000</small>
                            </div>
                        </div>

                        <div class="p-3 rounded-4 bg-primary bg-opacity-05 border border-primary border-opacity-10 mb-4">
                            <p class="extra-small text-secondary mb-0">
                                <i class="fas fa-info-circle text-primary me-1"></i> By applying, you confirm that the provided data is accurate and you agree to our recruitment policy.
                            </p>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm hover-lift">
                            <i class="fas fa-paper-plane me-2"></i> Send Application
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // File upload feedback
    function handleFileUpload(inputId, zoneId, iconId, textId, subtextId) {
        document.getElementById(inputId).addEventListener('change', function() {
            if (this.files.length > 0) {
                const zone = document.getElementById(zoneId);
                const icon = document.getElementById(iconId);
                const text = document.getElementById(textId);
                const subtext = document.getElementById(subtextId);
                
                zone.classList.add('border-success', 'bg-success-subtle');
                icon.className = 'fas fa-check-circle text-success mb-2';
                text.textContent = this.files[0].name;
                text.classList.add('text-success');
                subtext.textContent = 'File selected successfully';
            }
        });
    }

    handleFileUpload('resume', 'resumeDropzone', 'resumeIcon', 'resumeText', 'resumeSubtext');
    handleFileUpload('additional_documents', 'degreeDropzone', 'degreeIcon', 'degreeText', 'degreeSubtext');

    // Char counter
    document.getElementById('cover_letter').addEventListener('input', function() {
        document.getElementById('charCount').textContent = this.value.length;
    });

    // Form validation
    document.getElementById('applicationForm').addEventListener('submit', function(e) {
        let valid = true;
        const resume = document.getElementById('resume');
        const degree = document.getElementById('additional_documents');
        
        if (!resume.files.length) {
            document.getElementById('resumeError').classList.remove('d-none');
            document.getElementById('resumeError').textContent = 'Please upload your resume';
            valid = false;
        }
        
        if (!degree.files.length) {
            document.getElementById('degreeError').classList.remove('d-none');
            document.getElementById('degreeError').textContent = 'Please upload academic documents';
            valid = false;
        }

        if (!valid) e.preventDefault();
        return valid;
    });
</script>
@endpush

<style>
    .line-height-relaxed { line-height: 1.8; }
    .extra-small { font-size: 0.7rem; }
    .tracking-wider { letter-spacing: 0.05em; }
    .bg-primary-opacity-05 { background-color: rgba(79, 70, 229, 0.05); }
    .stat-icon { width: 48px; height: 48px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .upload-dropzone { border: 2px dashed #e2e8f0; border-radius: 1.25rem; padding: 1.5rem; text-align: center; cursor: pointer; transition: all 0.3s ease; }
    .upload-dropzone:hover { border-color: #4f46e5; background: rgba(79, 70, 229, 0.03); }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; }
</style>
