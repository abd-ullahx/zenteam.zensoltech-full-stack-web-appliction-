@extends('layouts.employee')

@section('title', 'Company Holidays — ZenTeams')

@section('content')
<div class="animate__animated animate__fadeIn">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
        <div class="page-header mb-0">
            <h2 class="page-title fw-bold text-dark" style="font-size: 24px;">Company Holidays</h2>
            <p class="page-subtitle text-secondary">View scheduled company holidays and events.</p>
        </div>
    </div>

    <!-- Holidays Content -->
    <div class="row">
        <div class="col-12 col-xl-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex align-items-center mb-4">
                    <div class="p-2.5 bg-primary bg-opacity-10 rounded-3 text-primary me-3">
                        <i class="fas fa-calendar-alt fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Off Days & Public Holidays</h5>
                        <small class="text-secondary">Official calendar of scheduled holidays and office closures</small>
                    </div>
                </div>

                <div class="pe-1">
                    @forelse($holidays as $holiday)
                        @php
                            $isUpcoming = $holiday->start_date->isFuture() || $holiday->start_date->isToday();
                        @endphp
                        <div class="d-flex align-items-center justify-content-between py-3 border-bottom {{ $isUpcoming ? 'bg-light bg-opacity-30' : '' }}" style="transition: all 0.2s;">
                            <div class="d-flex align-items-center">
                                <!-- Calendar icon representation -->
                                <div class="text-center rounded-3 {{ $isUpcoming ? 'bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25' : 'bg-light text-secondary border' }} p-2.5 me-4 d-flex flex-column align-items-center justify-content-center" style="min-width: 80px; height: 80px;">
                                    <span class="text-uppercase fw-bold small d-block" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                        {{ $holiday->start_date->format('M') }}
                                    </span>
                                    <span class="fw-bold fs-4 lh-1 mt-1">
                                        @if($holiday->start_date->format('d') == $holiday->end_date->format('d'))
                                            {{ $holiday->start_date->format('d') }}
                                        @else
                                            {{ $holiday->start_date->format('d') }}-{{ $holiday->end_date->format('d') }}
                                        @endif
                                    </span>
                                </div>
                                <!-- Holiday Info -->
                                <div>
                                    <h6 class="fw-bold mb-1 {{ $isUpcoming ? 'text-dark' : 'text-secondary' }}">{{ $holiday->event_name }}</h6>
                                    <span class="small d-block text-secondary">
                                        <i class="far fa-clock me-1"></i>
                                        @if($holiday->start_date->format('Y-m-d') == $holiday->end_date->format('Y-m-d'))
                                            {{ $holiday->start_date->format('l, F d, Y') }}
                                        @else
                                            {{ $holiday->start_date->format('M d') }} to {{ $holiday->end_date->format('M d, Y') }}
                                        @endif
                                    </span>
                                    @php
                                        $days = $holiday->start_date->diffInDays($holiday->end_date) + 1;
                                    @endphp
                                    <span class="badge {{ $isUpcoming ? 'bg-primary bg-opacity-10 text-primary' : 'bg-secondary bg-opacity-10 text-secondary' }} mt-1 fw-semibold">
                                        {{ $days }} {{ $days == 1 ? 'day' : 'days' }}
                                    </span>
                                </div>
                            </div>

                            <div>
                                @if($isUpcoming)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-1.5 fw-bold">Upcoming</span>
                                @else
                                    <span class="badge bg-light text-secondary border px-3 py-1.5 rounded-pill fw-bold">Past</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 text-secondary">
                            <div class="mb-3 text-muted">
                                <i class="far fa-calendar-times fa-4x"></i>
                            </div>
                            <h6 class="fw-semibold">No company holidays scheduled</h6>
                            <p class="text-secondary small mb-0">Holidays scheduled by HR will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
