@extends('employee.header')

@section('content')
<main class="main-content flex-grow-1 p-3 p-lg-4">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <div class="error-container py-5">
                    <div class="error-code display-1 fw-bold text-danger mb-3">403</div>
                    <h2 class="h3 mb-3">Access Denied</h2>
                    <p class="text-secondary mb-4">You don't have permission to access this resource.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('employee.dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Go Home
                        </a>
                        <button onclick="history.back()" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Go Back
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
