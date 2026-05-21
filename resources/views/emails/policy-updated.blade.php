<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Policy Update</title>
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
        .changes-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; margin-bottom: 14px; }
        .change-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 16px;
            background: #f8fafc;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #2563eb;
        }
        .change-icon { font-size: 18px; margin-top: 2px; }
        .change-label { font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
        .change-value { font-size: 15px; font-weight: 600; color: #1e293b; margin-top: 2px; }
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
            background: #fef3c7;
            color: #92400e;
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
            <h1>📢 Policy Update Notice</h1>
            <p>{{ config('app.name') }} · Human Resources</p>
        </div>

        <!-- Body -->
        <div class="body">
            <div class="badge">Action Required: Please Review</div>

            <p class="greeting">Hello {{ $recipientName }},</p>
            <p class="intro">
                The system administrator <strong>{{ $adminName }}</strong> has made updates to the company's operational policies.
                These changes are now in effect and may impact your daily workflow. Please review the updates below carefully.
            </p>

            <div class="changes-title">What Changed</div>

            @foreach($changes as $key => $value)
            <div class="change-row">
                <div class="change-icon">
                    @if($key === 'shift_start' || $key === 'shift_end') ⏰
                    @elseif($key === 'working_days') 📅
                    @elseif($key === 'org_name') 🏢
                    @elseif($key === 'address') 📍
                    @else 🔄
                    @endif
                </div>
                <div>
                    <div class="change-label">{{ $changeLabels[$key] ?? ucfirst(str_replace('_', ' ', $key)) }}</div>
                    <div class="change-value">{{ $value }}</div>
                </div>
            </div>
            @endforeach

            <hr class="divider">

            <div class="cta">
                <a href="https://zenteam.zensoltech.com" class="btn">View My Dashboard →</a>
            </div>

            <p style="font-size: 13px; color: #94a3b8; text-align: center;">
                If you have questions about these changes, please contact your HR department or manager.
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
