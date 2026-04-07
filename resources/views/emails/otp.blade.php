<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your ZenTeams Verification Code</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .brand-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .brand-header h2 {
            color: #2c3e50;
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .brand-header p {
            color: #7f8c8d;
            margin: 8px 0 0 0;
            font-size: 14px;
        }
        .welcome-text {
            color: #2c3e50;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
        }
        .welcome-text strong {
            color: #3498db;
        }
        .otp-box {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            margin: 25px 0;
        }
        .otp-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
            color: #6c757d;
            font-weight: 600;
        }
        .otp-code {
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 12px;
            margin: 15px 0;
            color: #2c3e50;
            font-family: 'Courier New', monospace;
            background: #ffffff;
            padding: 20px 30px;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
            display: inline-block;
        }
        .warning {
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 15px 20px;
            border-radius: 0 8px 8px 0;
            margin-top: 25px;
            color: #856404;
            font-size: 14px;
        }
        .warning strong {
            color: #e65100;
        }
        .footer {
            text-align: center;
            color: #95a5a6;
            font-size: 13px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
        }
        .footer p {
            margin: 8px 0;
        }
        .footer .brand {
            color: #667eea;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand-header">
            <h2>Welcome to ZenTeams!</h2>
            <p>Powered by ZENSOL</p>
        </div>
        
        <div class="welcome-text">
            <p>Hello there! 👋</p>
            <p>Thank you for choosing <strong>ZenTeams</strong>. To complete your verification and secure your account, please use the verification code below:</p>
        </div>
        
        <div class="otp-box">
            <div class="otp-label">Your Verification Code</div>
            <div class="otp-code">{{ $otp }}</div>
        </div>
        
        <div class="warning">
            <strong>⚠️ Important:</strong> This verification code will expire in <strong>10 minutes</strong> for security reasons. Please do not share this code with anyone, including ZenTeams support staff. We will never ask for your verification code.
        </div>
        
        <div class="footer">
            <p>If you didn't request this code, you can safely ignore this email.</p>
            <p>Need help? Contact our support team.</p>
            <p>&copy; {{ date('Y') }} <span class="brand">ZenTeams</span>. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
