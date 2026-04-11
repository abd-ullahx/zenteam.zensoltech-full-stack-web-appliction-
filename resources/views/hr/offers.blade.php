<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ZenTeams | Offer Letter Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/employee-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr-dashboard.css') }}">
    <style>
        /* Offer Letter Management Styles */
        .offer-stats-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .offer-stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .offer-stats-value {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .offer-stats-value.total { color: #1a1a2e; }
        .offer-stats-value.sent { color: #3b82f6; }
        .offer-stats-value.accepted { color: #10b981; }
        .offer-stats-value.drafts { color: #6b7280; }

        .offer-stats-label {
            font-size: 13px;
            color: #6b7280;
        }

        /* Tab Buttons */
        .offer-tabs {
            background: #f3f4f6;
            border-radius: 10px;
            padding: 4px;
            display: inline-flex;
            gap: 4px;
        }

        .offer-tab-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background: transparent;
            font-size: 14px;
            font-weight: 500;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .offer-tab-btn.active {
            background: white;
            color: #1a1a2e;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .offer-tab-btn:hover:not(.active) {
            color: #1a1a2e;
        }

        /* Offer Card */
        .offer-card {
            background: white;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 12px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .offer-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        }

        .candidate-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
            flex-shrink: 0;
        }

        .candidate-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 2px;
        }

        .candidate-position {
            font-size: 12px;
            color: #6b7280;
        }

        .offer-detail-label {
            font-size: 11px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .offer-detail-value {
            font-size: 13px;
            font-weight: 500;
            color: #374151;
        }

        .offer-detail-value.salary {
            color: #1a1a2e;
            font-weight: 600;
        }

        .offer-detail-value.valid-until {
            color: #f97316;
        }

        .offer-detail-value.accepted-on {
            color: #10b981;
        }

        /* Status Badges */
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
        }

        .status-badge.sent {
            background: #dbeafe;
            color: #2563eb;
        }

        .status-badge.accepted {
            background: #d1fae5;
            color: #059669;
        }

        .status-badge.draft {
            background: #f3f4f6;
            color: #6b7280;
            border: 1px solid #e5e7eb;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            background: white;
            color: #374151;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-action:hover {
            background: #f9fafb;
        }

        .btn-action.send {
            background: #1a1a2e;
            color: white;
            border: none;
        }

        .btn-action.send:hover {
            background: #2d3748;
        }

        /* Top Action Button */
        .top-action-btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            background: #3b82f6;
            color: white;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .top-action-btn:hover {
            background: #2563eb;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .offer-card .row > div {
                margin-bottom: 12px;
            }

            .action-buttons {
                justify-content: flex-start;
            }
        }

        @media (max-width: 768px) {
            .offer-stats-value {
                font-size: 28px;
            }

            .offer-card {
                padding: 16px;
            }
        }
    </style>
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
                    <h2 class="h4 fw-bold mb-1">Offer Letter Management</h2>
                    <p class="text-secondary mb-0">Create and track offer letters</p>
                </div>
                <div>
                    <button class="top-action-btn" data-bs-toggle="modal" data-bs-target="#createOfferModal">
                        <i class="fas fa-plus"></i> Create Offer
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value total">3</div>
                        <div class="offer-stats-label">Total Offers</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value sent">1</div>
                        <div class="offer-stats-label">Sent</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value accepted">1</div>
                        <div class="offer-stats-label">Accepted</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="offer-stats-card">
                        <div class="offer-stats-value drafts">1</div>
                        <div class="offer-stats-label">Drafts</div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="mb-4">
                <div class="offer-tabs">
                    <button class="offer-tab-btn active">All Offers</button>
                    <button class="offer-tab-btn">Sent</button>
                    <button class="offer-tab-btn">Accepted</button>
                    <button class="offer-tab-btn">Drafts</button>
                </div>
            </div>

            <!-- Create Offer Modal -->
            <div class="modal fade" id="createOfferModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
                    <div class="modal-content" style="border: none; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden;">
                        <!-- Modal Header -->
                        <div class="modal-header text-white" style="background: linear-gradient(135deg, #1a1a2e 0%, #3730a3 100%); border: none; padding: 20px 24px;">
                            <div>
                                <h5 class="modal-title fw-bold mb-0" style="font-size: 18px;">Create Offer Letter</h5>
                                <small style="opacity: 0.8; font-size: 13px;">Generate an offer letter for a candidate</small>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="opacity: 0.8;"></button>
                        </div>
                        
                        <!-- Modal Body -->
                        <div class="modal-body" style="background: #f8f9fa; padding: 24px;">
                            <form id="createOfferForm">
                                <!-- Select Candidate -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Select Candidate</label>
                                    <select class="form-select" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px; color: #6b7280;">
                                        <option selected disabled>Choose candidate</option>
                                        <option>Sarah Johnson</option>
                                        <option>Michael Chen</option>
                                        <option>Emma Wilson</option>
                                        <option>David Anderson</option>
                                    </select>
                                </div>

                                <!-- Position & Department -->
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Position</label>
                                        <input type="text" class="form-control" placeholder="Software Engineer" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Department</label>
                                        <input type="text" class="form-control" placeholder="Engineering" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    </div>
                                </div>

                                <!-- Salary & Join Date -->
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Annual Salary</label>
                                        <div class="input-group">
                                            <span class="input-group-text" style="border: none; background: #f3f4f6; border-radius: 10px 0 0 10px; color: #6b7280; font-size: 14px;">$</span>
                                            <input type="number" class="form-control" placeholder="120,000" style="border: none; background: #f3f4f6; border-radius: 0 10px 10px 0; padding: 12px 16px; font-size: 14px;">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Join Date</label>
                                        <input type="date" class="form-control" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    </div>
                                </div>

                                <!-- Valid Until -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Valid Until</label>
                                    <input type="date" class="form-control" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                </div>

                                <!-- Upload Offer Letter -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Upload Offer Letter</label>
                                    <input type="file" class="form-control" accept=".pdf,.doc,.docx" style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px;">
                                    <small class="text-muted" style="font-size: 11px; margin-top: 4px; display: block;">Accepted formats: PDF, DOC, DOCX</small>
                                </div>

                                <!-- Additional Notes -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px;">Additional Notes</label>
                                    <textarea class="form-control" rows="3" placeholder="Any special terms or conditions..." style="border: none; background: #f3f4f6; border-radius: 10px; padding: 12px 16px; font-size: 14px; resize: none;"></textarea>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Modal Footer -->
                        <div class="modal-footer" style="background: #f8f9fa; border: none; padding: 20px 24px; gap: 12px;">
                            <button type="button" class="btn" data-bs-dismiss="modal" style="background: #e5e7eb; border: none; border-radius: 10px; padding: 10px 20px; font-size: 14px; font-weight: 500; color: #374151;">Cancel</button>
                            <button type="button" class="btn" style="background: #1a1a2e; border: none; border-radius: 10px; padding: 10px 24px; font-size: 14px; font-weight: 500; color: white;">
                                <i class="fas fa-paper-plane" style="margin-right: 8px;"></i>Generate & Send Offer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Offer Cards -->
            <div class="offers-list">
                <!-- Offer 1: Sarah Johnson - Sent -->
                <div class="offer-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">SJ</div>
                                <div>
                                    <div class="candidate-name">Sarah Johnson</div>
                                    <div class="candidate-position">Senior Software Engineer</div>
                                    <span class="status-badge sent">sent</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Salary</div>
                            <div class="offer-detail-value salary">$145,000</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Join Date</div>
                            <div class="offer-detail-value">2026-03-15</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Valid Until</div>
                            <div class="offer-detail-value valid-until">2026-03-05</div>
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Offer 2: Michael Chen - Accepted -->
                <div class="offer-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #3b82f6 0%, #60a5fa 100%);">MC</div>
                                <div>
                                    <div class="candidate-name">Michael Chen</div>
                                    <div class="candidate-position">Product Manager</div>
                                    <span class="status-badge accepted">accepted</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Salary</div>
                            <div class="offer-detail-value salary">$155,000</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Join Date</div>
                            <div class="offer-detail-value">2026-03-20</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Accepted On</div>
                            <div class="offer-detail-value accepted-on">2026-02-21</div>
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action">
                                    <i class="fas fa-download"></i> Download
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Offer 3: David Brown - Draft -->
                <div class="offer-card">
                    <div class="row align-items-center">
                        <div class="col-lg-3 col-md-6 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="candidate-avatar" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">DB</div>
                                <div>
                                    <div class="candidate-name">David Brown</div>
                                    <div class="candidate-position">DevOps Engineer</div>
                                    <span class="status-badge draft">draft</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Salary</div>
                            <div class="offer-detail-value salary">$135,000</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <div class="offer-detail-label">Join Date</div>
                            <div class="offer-detail-value">2026-04-01</div>
                        </div>
                        <div class="col-lg-2 col-md-6 mb-3 mb-lg-0">
                            <!-- Empty for draft -->
                        </div>
                        <div class="col-lg-3 col-md-12">
                            <div class="action-buttons">
                                <button class="btn-action">
                                    <i class="far fa-eye"></i> View
                                </button>
                                <button class="btn-action">
                                    <i class="fas fa-download"></i> Download
                                </button>
                                <button class="btn-action send">
                                    <i class="far fa-paper-plane"></i> Send
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.offer-tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.offer-tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>
