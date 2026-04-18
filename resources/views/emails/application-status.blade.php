<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 3px solid {{ $status === 'selected' ? '#48bb78' : '#ed8936' }};
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        h1 {
            color: #2d3748;
            font-size: 22px;
            margin-top: 20px;
        }
        .status-badge {
            display: inline-block;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
            font-size: 16px;
            margin: 20px 0;
        }
        .status-selected {
            background-color: #c6f6d5;
            color: #22543d;
        }
        .status-rejected {
            background-color: #feebc8;
            color: #744210;
        }
        .message-box {
            background-color: #f7fafc;
            border-left: 4px solid {{ $status === 'selected' ? '#48bb78' : '#ed8936' }};
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #718096;
            font-size: 14px;
        }
        .button {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
        .next-steps {
            background-color: #e6fffa;
            border: 1px solid #81e6d9;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">ZENTEAMS</div>
            <h1>Application Status Update</h1>
        </div>

        <p>Dear {{ $application->candidate->name }},</p>

        <p>We are writing to inform you about the status of your application for the position of <strong>{{ $application->jobPosition->title }}</strong>.</p>

        <div style="text-align: center;">
            <span class="status-badge status-{{ $status }}">
                {{ $status === 'selected' ? '✓ SELECTED' : 'Not Selected' }}
            </span>
        </div>

        <div class="message-box">
            {{ $message }}
        </div>

        @if($status === 'selected')
        <div class="next-steps">
            <strong>Next Steps:</strong>
            <ul style="margin: 10px 0; padding-left: 20px;">
                <li>You will receive an official offer letter shortly</li>
                <li>Please review the offer details in your account</li>
                <li>Accept the offer to complete the hiring process</li>
                <li>Our HR team will contact you with onboarding instructions</li>
            </ul>
        </div>

        <div style="text-align: center;">
            <a href="{{ url('/employee/login') }}" class="button">View Offer Details</a>
        </div>
        @endif

        <p>Thank you for your interest in joining our team. {{ $status === 'rejected' ? 'We encourage you to apply for future openings that match your skills and experience.' : '' }}</p>

        <div class="footer">
            <p>Best regards,<br>
            <strong>HR Team</strong><br>
            ZENTEAMS</p>
            <p style="font-size: 12px; margin-top: 20px;">
                This is an automated email. Please do not reply directly to this message.
            </p>
        </div>
    </div>
</body>
</html>
