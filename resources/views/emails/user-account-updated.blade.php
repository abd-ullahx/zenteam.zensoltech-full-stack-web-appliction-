<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Account Information Updated</title>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 40px 0; color: #334155; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); }
        .header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); padding: 30px 40px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 24px; font-weight: 700; letter-spacing: -0.5px; }
        .content { padding: 40px; }
        .content p { font-size: 16px; line-height: 1.6; margin-top: 0; margin-bottom: 20px; }
        .changes-list { background-color: #f1f5f9; border-left: 4px solid #3b82f6; padding: 15px 20px; margin: 25px 0; border-radius: 0 8px 8px 0; }
        .changes-list ul { margin: 0; padding-left: 20px; }
        .changes-list li { margin: 8px 0; font-size: 15px; }
        .credentials-box { background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 20px; margin: 25px 0; }
        .credentials-box p { margin: 10px 0; font-size: 15px; color: #92400e; }
        .credentials-box strong { display: inline-block; width: 100px; }
        .btn { display: inline-block; background-color: #3b82f6; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 600; font-size: 16px; margin-top: 10px; }
        .footer { background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; font-size: 14px; color: #64748b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Account Information Updated</h1>
        </div>
        <div class="content">
            <p>Hello <strong>{{ $userName }}</strong>,</p>
            <p>Your ZenTeams account information has been recently updated by an administrator. Below is a summary of the changes made to your profile:</p>
            
            <div class="changes-list">
                <ul>
                    @foreach($changes as $change)
                        <li>{{ $change }}</li>
                    @endforeach
                </ul>
            </div>

            @if($newEmail || $newPassword)
            <p>Because your login credentials were changed, here are your updated details to access your account:</p>
            <div class="credentials-box">
                @if($newEmail)
                <p><strong>New Email:</strong> {{ $newEmail }}</p>
                @endif
                @if($newPassword)
                <p><strong>New Password:</strong> {{ $newPassword }}</p>
                @endif
            </div>
            @endif
            
            <p>If you did not request these changes or believe this is an error, please contact your system administrator immediately.</p>
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ url('/login') }}" class="btn">Log In to Your Account</a>
            </div>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} ZenTeams. All rights reserved.</p>
            <p>This is an automated message, please do not reply.</p>
        </div>
    </div>
</body>
</html>
