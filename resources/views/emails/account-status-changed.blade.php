<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account Status Update</title>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 40px 0; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .header { padding: 30px 40px; text-align: center; }
        .header-active { background: linear-gradient(135deg, #059669 0%, #047857 100%); }
        .header-inactive { background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); }
        .header h1 { color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
        .content { padding: 40px; }
        .content p { font-size: 16px; line-height: 1.6; margin-top: 0; margin-bottom: 20px; }
        .status-box { text-align: center; border-radius: 8px; padding: 25px; margin: 30px 0; border: 1px solid #e2e8f0; background-color: #f8fafc; }
        .status-box h2 { margin: 0 0 10px 0; font-size: 28px; }
        .status-active { color: #059669; }
        .status-inactive { color: #dc2626; }
        .btn { display: inline-block; background-color: #3b82f6; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 16px; margin-top: 10px; }
        .footer { background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; font-size: 14px; color: #64748b; }
    </style>
</head>
<body>
    @php
        $isActive = strcasecmp($status, 'active') === 0;
    @endphp
    <div class="container">
        <div class="header {{ $isActive ? 'header-active' : 'header-inactive' }}">
            <h1>Account Status Update</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $userName }}</strong>,</p>
            
            <p>This is an official notification regarding your account on the ZenTeams platform.</p>
            
            <div class="status-box">
                <p style="margin-bottom: 5px; color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 13px; letter-spacing: 1px;">Current Status</p>
                <h2 class="{{ $isActive ? 'status-active' : 'status-inactive' }}">
                    {{ $isActive ? 'ACTIVATED' : 'DEACTIVATED' }}
                </h2>
            </div>

            @if($isActive)
                <p>Your account is now fully active. You may log in to access your dashboard and continue your work.</p>
                <div style="text-align: center; margin-top: 30px;">
                    <a href="https://zenteam.zensoltech.com" class="btn">Log In to Dashboard</a>
                </div>
            @else
                <p>Your account has been restricted and is currently inactive. You will not be able to log in to the platform.</p>
                <p>If you believe this is an error, please contact the system administration or Human Resources immediately.</p>
            @endif
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} ZenTeams. All rights reserved.</p>
            <p>This is an automated administrative message. Please do not reply.</p>
        </div>
    </div>
</body>
</html>
