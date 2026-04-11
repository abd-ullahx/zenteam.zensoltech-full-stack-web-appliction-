{{-- Flash Messages Partial with Auto-Dismissal --}}
<div id="flash-messages-container">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert" data-auto-dismiss="5000">
        <div class="d-flex align-items-center">
            <div class="alert-icon me-3">
                <i class="fas fa-check-circle fa-lg"></i>
            </div>
            <div class="flex-grow-1">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        <div class="progress mt-2" style="height: 3px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" style="width: 100%;"></div>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <div class="d-flex align-items-center">
            <div class="alert-icon me-3">
                <i class="fas fa-exclamation-circle fa-lg"></i>
            </div>
            <div class="flex-grow-1">
                <strong>Error!</strong> {{ session('error') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert" data-auto-dismiss="8000">
        <div class="d-flex align-items-center">
            <div class="alert-icon me-3">
                <i class="fas fa-exclamation-triangle fa-lg"></i>
            </div>
            <div class="flex-grow-1">
                <strong>Warning!</strong> {{ session('warning') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('info'))
    <div class="alert alert-info alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert" data-auto-dismiss="6000">
        <div class="d-flex align-items-center">
            <div class="alert-icon me-3">
                <i class="fas fa-info-circle fa-lg"></i>
            </div>
            <div class="flex-grow-1">
                <strong>Info!</strong> {{ session('info') }}
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm mb-3" role="alert">
        <div class="d-flex align-items-start">
            <div class="alert-icon me-3 mt-1">
                <i class="fas fa-times-circle fa-lg"></i>
            </div>
            <div class="flex-grow-1">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2 ps-3">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
</div>

<style>
.alert {
    border: none;
    position: relative;
    overflow: hidden;
}
.alert-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
}
.alert-success {
    background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
    color: #065F46;
}
.alert-danger {
    background: linear-gradient(135deg, #FEE2E2 0%, #FECACA 100%);
    color: #991B1B;
}
.alert-warning {
    background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
    color: #92400E;
}
.alert-info {
    background: linear-gradient(135deg, #DBEAFE 0%, #BFDBFE 100%);
    color: #1E40AF;
}
.alert .btn-close {
    filter: none;
    opacity: 0.5;
}
.alert .btn-close:hover {
    opacity: 1;
}
.alert .progress {
    background: rgba(255,255,255,0.5);
    border-radius: 0;
    margin-left: -1rem;
    margin-right: -1rem;
    margin-bottom: -0.75rem;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts with progress bar animation
    document.querySelectorAll('[data-auto-dismiss]').forEach(function(alert) {
        var duration = parseInt(alert.getAttribute('data-auto-dismiss'));
        var progressBar = alert.querySelector('.progress-bar');
        
        if (progressBar) {
            progressBar.style.transition = 'width ' + (duration / 1000) + 's linear';
            setTimeout(function() {
                progressBar.style.width = '0%';
            }, 100);
        }
        
        setTimeout(function() {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, duration);
    });
});
</script>
