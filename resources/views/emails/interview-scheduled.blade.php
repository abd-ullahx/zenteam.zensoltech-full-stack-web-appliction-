<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Scheduled</title>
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
            border-bottom: 3px solid #667eea;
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
        .details-box {
            background-color: #f7fafc;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .detail-row {
            margin: 10px 0;
            display: flex;
        }
        .detail-label {
            font-weight: bold;
            color: #4a5568;
            width: 120px;
            flex-shrink: 0;
        }
        .detail-value {
            color: #2d3748;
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
        .note {
            background-color: #fffaf0;
            border: 1px solid #fbd38d;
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
            <h1>Interview Scheduled</h1>
        </div>

        <p>Dear {{ $application->candidate->name }},</p>

        <p>We are pleased to inform you that your interview has been scheduled for the position of <strong>{{ $application->jobPosition->title }}</strong>.</p>

        <div class="details-box">
            <div class="detail-row">
                <span class="detail-label">Position:</span>
                <span class="detail-value">{{ $application->jobPosition->title }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date:</span>
                <span class="detail-value">{{ $interview->scheduled_at->format('l, F j, Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Time:</span>
                <span class="detail-value">{{ $interview->scheduled_at->format('g:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Duration:</span>
                <span class="detail-value">{{ $interview->duration }} minutes</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Type:</span>
                <span class="detail-value">{{ ucfirst($interview->interview_type) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Location:</span>
                <span class="detail-value">{{ $interview->location }}</span>
            </div>
            @if($interview->interviewer_name)
            <div class="detail-row">
                <span class="detail-label">Interviewer:</span>
                <span class="detail-value">{{ $interview->interviewer_name }}</span>
            </div>
            @endif
        </div>

        @if($interview->feedback)
        <div class="note">
            <strong>Additional Notes:</strong><br>
            {{ $interview->feedback }}
        </div>
        @endif

        <p>Please confirm your availability by logging into your account. If you have any questions or need to reschedule, please contact our HR team as soon as possible.</p>

        <div style="text-align: center;">
            <a href="{{ url('/employee/login') }}" class="button">Login to Your Account</a>
        </div>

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
