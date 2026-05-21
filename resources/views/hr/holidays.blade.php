@extends('layouts.hr')

@section('title', 'Schedule Company Holidays — ZenTeams')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3 animate__animated animate__fadeInDown">
        <div class="page-header mb-0">
            <h2 class="page-title">Schedule Company Holidays</h2>
            <p class="page-subtitle">Define, manage, and notify company-wide events and holidays</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 animate__animated animate__fadeIn">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 animate__animated animate__fadeIn">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-3 fs-4"></i>
                <div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Holiday Content Layout -->
    <div class="row g-4 animate__animated animate__fadeInUp">
        <!-- Upcoming Holidays List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center">
                            <div class="p-2.5 bg-warning bg-opacity-10 rounded-3 me-3 text-warning">
                                <i class="fas fa-calendar-alt fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="card-title mb-0 fw-bold text-dark" style="font-size: 1.15rem;">Scheduled Holidays</h5>
                                <small class="text-secondary">All defined holidays for the current period</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-secondary border border-secondary-subtle px-3 py-2 rounded-pill fw-semibold">
                            Total: {{ count($holidays) }}
                        </span>
                    </div>

                    <!-- List container -->
                    <div class="pe-1" style="max-height: 500px; overflow-y: auto;">
                        @forelse($holidays as $holiday)
                            <div class="d-flex align-items-center justify-content-between py-3 border-bottom hover-card-soft">
                                <div class="d-flex align-items-center">
                                    <!-- Date Display -->
                                    <div class="text-center rounded-3 bg-light p-2.5 me-4 d-flex flex-column align-items-center justify-content-center" style="min-width: 80px; border: 1px solid #f1f5f9;">
                                        <span class="text-uppercase text-primary fw-bold small d-block" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                            {{ $holiday->start_date->format('M') }}
                                        </span>
                                        <span class="fw-bold text-dark fs-4 lh-1 mt-1">
                                            @if($holiday->start_date->format('d') == $holiday->end_date->format('d'))
                                                {{ $holiday->start_date->format('d') }}
                                            @else
                                                {{ $holiday->start_date->format('d') }}-{{ $holiday->end_date->format('d') }}
                                            @endif
                                        </span>
                                    </div>
                                    <!-- Event Description -->
                                    <div class="ps-1">
                                        <span class="fw-bold text-dark d-block fs-6" style="font-family: 'Outfit', sans-serif;">{{ $holiday->event_name }}</span>
                                        <span class="text-muted small d-block mt-0.5" style="font-size: 0.85rem;">
                                            <i class="far fa-calendar-alt me-1 text-secondary"></i>
                                            @if($holiday->start_date->format('Y-m-d') == $holiday->end_date->format('Y-m-d'))
                                                {{ $holiday->start_date->format('l, F d, Y') }}
                                            @else
                                                {{ $holiday->start_date->format('M d') }} to {{ $holiday->end_date->format('M d, Y') }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <form action="{{ route('hr.holidays.destroy', $holiday->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this holiday?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm border-0 rounded-circle p-2" title="Delete Holiday" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <div class="text-center py-5 text-secondary">
                                <div class="mb-3 text-muted">
                                    <i class="far fa-calendar-times fa-4x"></i>
                                </div>
                                <h6 class="fw-semibold">No holidays scheduled yet</h6>
                                <p class="text-secondary small mb-0">Use the form on the right to add and broadcast a new holiday.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Add Holiday Form -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="p-2.5 bg-info bg-opacity-10 rounded-3 me-3 text-info">
                            <i class="fas fa-plus fa-lg"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-0 fw-bold text-dark" style="font-size: 1.15rem;">Add New Holiday</h5>
                            <small class="text-secondary">Will instantly notify all staff</small>
                        </div>
                    </div>

                    <form action="{{ route('hr.holidays.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Event Name</label>
                            <input type="text" name="event_name" placeholder="e.g. Labour Day, Eid" class="form-control rounded-3" style="border: 1px solid #cbd5e1;" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Start Date</label>
                            <input type="date" name="start_date" class="form-control rounded-3" style="border: 1px solid #cbd5e1;" required />
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">End Date</label>
                            <input type="date" name="end_date" class="form-control rounded-3" style="border: 1px solid #cbd5e1;" required />
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold rounded-pill py-2.5 mt-3 shadow-sm btn-primary-gradient">
                            <i class="fas fa-bullhorn me-2"></i>Add & Notify Staff
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .hover-card-soft {
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    .hover-card-soft:hover {
        background-color: #f8fafc;
    }
    .btn-primary-gradient {
        background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
        border: none;
    }
    .btn-primary-gradient:hover {
        background: linear-gradient(135deg, #4338ca 0%, #2563eb 100%);
        opacity: 0.95;
    }
</style>
@endsection
