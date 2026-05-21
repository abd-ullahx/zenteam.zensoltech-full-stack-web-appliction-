<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Holiday Announcement</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 30px 15px; }
        .email-wrapper { max-width: 600px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
            border-radius: 16px 16px 0 0;
            padding: 40px 40px 30px;
            text-align: center;
        }
        .header h1 { color: #ffffff; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 6px; }
        .header p { color: rgba(255,255,255,0.75); font-size: 14px; }
        .body {
            background: #ffffff;
            padding: 40px;
        }
        .greeting { font-size: 16px; color: #1e293b; font-weight: 600; margin-bottom: 12px; }
        .intro { font-size: 14px; color: #64748b; line-height: 1.7; margin-bottom: 28px; }
        .details-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 14px; }
        .detail-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            background: #f8fafc;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #f59e0b;
        }
        .detail-icon { font-size: 18px; margin-top: 2px; }
        .detail-label { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .detail-value { font-size: 15px; font-weight: 600; color: #1e293b; margin-top: 2px; }
        .divider { border: none; border-top: 1px solid #f1f5f9; margin: 28px 0; }
        .cta { text-align: center; margin: 30px 0; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
        }
        .footer {
            background: #f8fafc;
            border-radius: 0 0 16px 16px;
            padding: 24px 40px;
            text-align: center;
            border-top: 1px solid #f1f5f9;
        }
        .footer p { font-size: 12px; color: #94a3b8; line-height: 1.6; }
        .badge {
            display: inline-block;
            background: #d1fae5;
            color: #065f46;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="header">
            <h1>📅 Holiday Announcement</h1>
            <p>{{ config('app.name') }} · Human Resources</p>
        </div>

        <!-- Body -->
        <div class="body">
            <div class="badge">Official Announcement</div>

            <p class="greeting">Hello {{ $recipientName }},</p>
            <p class="intro">
                We are pleased to announce an upcoming official holiday scheduled by the system administrator <strong>{{ $adminName }}</strong>.
                Please find the holiday details below:
            </p>

            <div class="details-title">Holiday Details</div>

            <!-- Event Name -->
            <div class="detail-row">
                <div class="detail-icon">🎉</div>
                <div>
                    <div class="detail-label">Holiday Event</div>
                    <div class="detail-value">{{ $eventName }}</div>
                </div>
            </div>

            <!-- Date Range -->
            <div class="detail-row" style="border-left-color: #2563eb;">
                <div class="detail-icon">📅</div>
                <div>
                    <div class="detail-label">Dates</div>
                    <div class="detail-value">
                        @if($startDate === $endDate)
                            {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }}
                        @else
                            {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} — {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}
                        @endif
                    </div>
                </div>
            </div>

            <hr class="divider">

            <div class="cta">
                <a href="https://zenteam.zensoltech.com" class="btn">View My Dashboard →</a>
            </div>

            <p style="font-size: 13px; color: #94a3b8; text-align: center;">
                We hope you enjoy the time off with your family and loved ones!
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                This is an automated system notification from <strong>{{ config('app.name') }}</strong>.<br>
                Please do not reply to this email. © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
