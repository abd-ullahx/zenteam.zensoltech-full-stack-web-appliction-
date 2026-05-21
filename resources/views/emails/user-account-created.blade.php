<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to ZenTeams</title>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 40px 0; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 30px 40px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
        .content { padding: 40px; }
        .content p { font-size: 16px; line-height: 1.6; margin-top: 0; margin-bottom: 20px; }
        .credentials-box { background-color: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin: 25px 0; }
        .credentials-box p { margin: 10px 0; font-size: 15px; }
        .credentials-box strong { color: #0f172a; display: inline-block; width: 100px; }
        .btn { display: inline-block; background-color: #3b82f6; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 16px; margin-top: 10px; }
        .footer { background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; font-size: 14px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to ZenTeams</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $userName }}</strong>,</p>
            <p>An account has been created for you on the ZenTeams platform with the role of <strong>{{ ucfirst($role) }}</strong>.</p>
            <p>You can use the following credentials to access your account:</p>
            
            <div class="credentials-box">
                <p><strong>Email:</strong> {{ $emailAddress }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
                <p><strong>Role:</strong> {{ ucfirst($role) }}</p>
            </div>
            
            <p>Please log in and change your password as soon as possible to ensure your account remains secure.</p>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ url('/login') }}" class="btn">Log In to Your Account</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} ZenTeams. All rights reserved.</p>
            <p>If you have any questions, please contact your system administrator.</p>
        </div>
    </div>
</body>
</html>
