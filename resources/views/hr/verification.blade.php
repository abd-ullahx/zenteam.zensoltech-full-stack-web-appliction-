<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Document Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
</head>
<body class="bg-dashboard">
    @include('hr.header')

    <main class="main-content p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Flash Messages -->
            @include('employee.partials.flash-messages')

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4 gap-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Document Verification</h2>
                    <p class="text-secondary mb-0">Verify candidate and employee documents</p>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value total">{{ $stats['total'] ?? 0 }}</div>
                        <div class="verification-stats-label">Total Cases</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value in-progress">{{ $stats['in_progress'] ?? 0 }}</div>
                        <div class="verification-stats-label">In Progress</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="verification-stats-card">
                        <div class="verification-stats-value completed">{{ $stats['completed'] ?? 0 }}</div>
                        <div class="verification-stats-label">Completed</div>
                    </div>
                </div>
            </div>

            <!-- Verification Cards -->
            <div class="verification-list">
                @forelse($verifications as $candidateId => $verification)
                    @php
                        $candidate = $verification['candidate'];
                        $application = $verification['application'];
                        $documents = $verification['documents'];
                        $overallStatus = $verification['overall_status'];
                        $initials = strtoupper(substr($candidate->name, 0, 1) . substr(strrchr($candidate->name, ' ') ?: ' ' . $candidate->name, 1, 1));
                        $colors = ['#8b5cf6', '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1', '#ec4899', '#14b8a6'];
                        $avatarColor = $colors[$loop->index % count($colors)];
                    @endphp
                    <div class="verification-card">
                        <div class="candidate-header">
                            <div class="candidate-avatar" style="background: linear-gradient(135deg, {{ $avatarColor }} 0%, {{ $avatarColor }}80 100%);">{{ $initials }}</div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="candidate-name">{{ $candidate->name }}</span>
                                    <span class="candidate-id">APP{{ str_pad($application->id, 4, '0', STR_PAD_LEFT) }}</span>
                                    <span class="status-badge {{ $overallStatus }}">{{ $overallStatus }}</span>
                                </div>
                                <div class="candidate-position">{{ $application->jobPosition->title ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="document-status-label">Document Status:</div>

                        @forelse($documents as $doc)
                            @php
                                $iconClass = match($doc->document_type) {
                                    'degree_certificate' => 'fa-file-alt',
                                    'id_proof' => 'fa-id-card',
                                    'previous_employment' => 'fa-briefcase',
                                    'background_check' => 'fa-shield-alt',
                                    'resume' => 'fa-file-pdf',
                                    default => 'fa-file'
                                };
                                $docName = $doc->document_name ?? ucwords(str_replace('_', ' ', $doc->document_type));
                            @endphp
                            <div class="document-item">
                                <div class="document-info">
                                    <div class="document-icon">
                                        <i class="fas {{ $iconClass }}"></i>
                                    </div>
                                    <span class="document-name">{{ $docName }}</span>
                                </div>
                                <div class="document-verification">
                                    @if($doc->status === 'verified')
                                        <span class="verified-badge">
                                            <i class="fas fa-check-circle"></i> Verified
                                        </span>
                                    @elseif($doc->status === 'rejected')
                                        <span class="rejected-badge" style="color: #ef4444;">
                                            <i class="fas fa-times-circle"></i> Rejected
                                        </span>
                                    @else
                                        <span class="pending-badge">
                                            <i class="far fa-clock"></i> Pending
                                        </span>
                                        <a href="{{ route('hr.verification.download', $doc->id) }}" class="btn-review">Review</a>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="document-item">
                                <div class="document-info">
                                    <span class="text-muted">No documents submitted yet</span>
                                </div>
                            </div>
                        @endforelse
                    </div>
                @empty
                    <div class="verification-card text-center py-5">
                        <i class="fas fa-clipboard-check text-muted fa-3x mb-3"></i>
                        <h5 class="text-muted">No verifications pending</h5>
                        <p class="text-secondary">There are no active document verification cases at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
