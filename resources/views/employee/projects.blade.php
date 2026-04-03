<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects | GovPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
</head>
<body>
    @include('employee.header')

    <main class="main-content flex-grow-1 p-3 p-lg-4">
        <div class="container-fluid">
            <!-- Page Header -->
            <div class="mb-4">
                <h1 class="h3 fw-semibold mb-1">Projects</h1>
                <p class="text-secondary">View and update your assigned projects</p>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #F3E8FF;">
                        <small class="text-purple d-block mb-1" style="color: #7C3AED;">Total Projects</small>
                        <h3 class="fw-bold mb-0" style="color: #7C3AED;">{{ $projectStats['total'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #DBEAFE;">
                        <small class="d-block mb-1" style="color: #2563EB;">Active</small>
                        <h3 class="fw-bold mb-0" style="color: #2563EB;">{{ $projectStats['active'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #D1FAE5;">
                        <small class="d-block mb-1" style="color: #059669;">Completed</small>
                        <h3 class="fw-bold mb-0" style="color: #059669;">{{ $projectStats['completed'] }}</h3>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 rounded-4 p-3" style="background: #FFEDD5;">
                        <small class="d-block mb-1" style="color: #EA580C;">Avg Progress</small>
                        <h3 class="fw-bold mb-0" style="color: #EA580C;">{{ $projectStats['avg_progress'] }}%</h3>
                    </div>
                </div>
            </div>

            <!-- Project Cards -->
            <div class="row g-3">
                @forelse($projects as $project)
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-3 project-card">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #EEF2FF;">
                                    <i class="fas fa-folder text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="fw-semibold mb-0">{{ $project->title }}</h5>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $project->status === 'completed' ? '#D1FAE5' : ($project->status === 'in_progress' || $project->status === 'active' ? '#DBEAFE' : '#FEF3C7') }}; color: {{ $project->status === 'completed' ? '#059669' : ($project->status === 'in_progress' || $project->status === 'active' ? '#2563EB' : '#D97706') }}; font-size: 0.7rem;">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span>
                                <span class="badge rounded-pill px-2 py-1" style="background: {{ $project->priority === 'high' ? '#FEE2E2' : ($project->priority === 'medium' ? '#FEF3C7' : '#DBEAFE') }}; color: {{ $project->priority === 'high' ? '#DC2626' : ($project->priority === 'medium' ? '#D97706' : '#2563EB') }}; font-size: 0.7rem;">{{ ucfirst($project->priority ?? 'Medium') }}</span>
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#projectUpdatesModal{{ $project->id }}">
                                <i class="far fa-comment-alt me-1"></i> View Updates
                            </button>
                        </div>
                        <p class="text-secondary small mb-2">{{ $project->description }}</p>
                        <div class="d-flex flex-wrap gap-3 text-secondary small mb-3">
                            <span><i class="fas fa-user me-1"></i> {{ $project->createdBy?->name ?? 'Unknown' }} - Project Manager</span>
                            <span><i class="far fa-calendar me-1"></i> End: {{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('M d, Y') : 'No deadline' }}</span>
                            <span><i class="fas fa-users me-1"></i> {{ $project->teamMembers->count() }} members</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar" role="progressbar" style="width: {{ $project->progress }}%; background: {{ $project->progress == 100 ? '#10B981' : '#2563EB' }};"></div>
                            </div>
                            <small class="fw-medium" style="color: {{ $project->progress == 100 ? '#10B981' : '#2563EB' }};">{{ $project->progress }}%</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="card border-0 rounded-4 p-4 text-center">
                        <i class="fas fa-folder-open text-secondary mb-3" style="font-size: 3rem;"></i>
                        <h5 class="text-secondary">No Projects Assigned</h5>
                        <p class="text-muted mb-0">You are not assigned to any projects yet. Check back later or contact your manager.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </main>

    <!-- Project Updates Modal -->
    <div class="modal fade" id="projectUpdatesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- Modal Header with Gradient -->
                <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #581845 0%, #900C3F 100%);">
                    <div>
                        <h5 class="modal-title fw-bold mb-1">Government Portal Redesign</h5>
                        <small class="opacity-75">Team Updates & Progress</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <!-- Project Stats -->
                <div class="px-4 py-3 border-bottom">
                    <div class="row g-3 text-center">
                        <div class="col-3">
                            <small class="text-secondary d-block">Status</small>
                            <span class="fw-medium">Active</span>
                        </div>
                        <div class="col-3">
                            <small class="text-secondary d-block">Progress</small>
                            <span class="fw-medium">65%</span>
                        </div>
                        <div class="col-3">
                            <small class="text-secondary d-block">Team Size</small>
                            <span class="fw-medium">4 members</span>
                        </div>
                        <div class="col-3">
                            <small class="text-secondary d-block">Deadline</small>
                            <span class="fw-medium">May 30, 2026</span>
                        </div>
                    </div>
                </div>
                
                <!-- Updates/Chat Section -->
                <div class="modal-body p-4" style="max-height: 400px; overflow-y: auto;">
                    <!-- Update 1 -->
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #1E40AF;">
                            <span class="text-white fw-semibold small">JA</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">John Anderson</span>
                                    <small class="text-secondary">Mar 27, 2026 at 2:45 PM</small>
                                </div>
                                <p class="text-secondary small mb-0">Completed the authentication module redesign. Implemented two-factor authentication and improved password security. Ready for code review.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Update 2 -->
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #9333EA;">
                            <span class="text-white fw-semibold small">EC</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="bg-purple bg-opacity-10 rounded-3 p-3" style="background: #F3E8FF;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">Emily Chen</span>
                                    <small class="text-secondary">Mar 27, 2026 at 11:30 AM</small>
                                </div>
                                <p class="text-secondary small mb-0">Finalized the dashboard wireframes. Shared designs with the team for feedback. Starting development tomorrow.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Update 3 -->
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #1E40AF;">
                            <span class="text-white fw-semibold small">JA</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">John Anderson</span>
                                    <small class="text-secondary">Mar 26, 2026 at 4:20 PM</small>
                                </div>
                                <p class="text-secondary small mb-0">Fixed navigation bugs reported yesterday. All sidebar links now working correctly. Updated unit tests to cover the fixes.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Input Area -->
                <div class="modal-footer border-top bg-light p-3">
                    <div class="w-100">
                        <div class="input-group">
                            <input type="text" id="chatInput" class="form-control" placeholder="Share your progress update for today..." style="border-radius: 20px 0 0 20px;">
                            <button class="btn btn-primary" type="button" id="sendBtn" style="border-radius: 0 20px 20px 0;">
                                <i class="fas fa-paper-plane me-1"></i> Send
                            </button>
                        </div>
                        <small class="text-secondary mt-1 d-block">Press Enter to send, Shift+Enter for new line</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const chatInput = document.getElementById('chatInput');
        const sendBtn = document.getElementById('sendBtn');
        const chatContainer = document.querySelector('.modal-body');

        function sendMessage() {
            const message = chatInput.value.trim();
            if (message) {
                const now = new Date();
                const timeString = now.toLocaleString('en-US', { month: 'short', day: 'numeric', year: 'numeric', hour: 'numeric', minute: '2-digit' });
                
                const messageHTML = `
                    <div class="d-flex gap-3 mb-4">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #1E40AF;">
                            <span class="text-white fw-semibold small">JA</span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold">John Anderson</span>
                                    <small class="text-secondary">${timeString}</small>
                                </div>
                                <p class="text-secondary small mb-0">${message}</p>
                            </div>
                        </div>
                    </div>
                `;
                
                chatContainer.insertAdjacentHTML('beforeend', messageHTML);
                chatContainer.scrollTop = chatContainer.scrollHeight;
                chatInput.value = '';
            }
        }

        sendBtn.addEventListener('click', sendMessage);
        chatInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    </script>
    <style>
        .project-card {
            transition: box-shadow 0.3s ease;
        }
        .project-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
    </style>
</body>
</html>
