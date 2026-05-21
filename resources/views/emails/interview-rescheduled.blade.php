<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Interview Rescheduled - ZenTeams</title>
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        
        /* General */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #fafafa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Container */
        .email-wrapper {
            width: 100%;
            max-width: 680px;
            margin: 0 auto;
            background-color: #fafafa;
        }
        
        .email-content {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Header */
        .email-header {
            background-color: #5d6d7e;
            padding: 35px 30px;
            text-align: center;
        }
        
        .email-header h1 {
            color: #ffffff;
            font-size: 28px;
            font-weight: 600;
            margin: 0;
            letter-spacing: 0.5px;
        }
        
        .email-header .subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin-top: 10px;
        }
        
        /* Body */
        .email-body {
            background-color: #ffffff;
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .intro-text {
            font-size: 16px;
            color: #4b5563;
            line-height: 1.7;
            margin-bottom: 30px;
        }
        
        /* Alert Box */
        .alert-box {
            background-color: #fef9e7;
            border: 1px solid #f9e79f;
            border-radius: 6px;
            padding: 20px 25px;
            margin: 25px 0;
            text-align: center;
        }
        
        .alert-title {
            font-size: 16px;
            font-weight: 600;
            color: #7d6608;
            margin-bottom: 8px;
        }
        
        .alert-text {
            font-size: 14px;
            color: #9a7d0a;
            margin: 0;
            line-height: 1.6;
        }
        
        /* Details Card */
        .details-card {
            background-color: #ffffff;
            border-radius: 6px;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid #e0e0e0;
        }
        
        .details-title {
            font-size: 13px;
            font-weight: 600;
            color: #555555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #5d6d7e;
        }
        
        .detail-row {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .detail-label {
            display: table-cell;
            width: 35%;
            font-size: 14px;
            color: #666666;
            font-weight: 500;
            vertical-align: top;
            padding-right: 15px;
        }
        
        .detail-value {
            display: table-cell;
            width: 65%;
            font-size: 15px;
            color: #333333;
            font-weight: 600;
            vertical-align: top;
        }
        
        .detail-value.highlight {
            color: #5d6d7e;
        }
        
        /* CTA Button */
        .cta-container {
            text-align: center;
            margin: 35px 0;
        }
        
        .cta-button {
            display: inline-block;
            background-color: #5d6d7e;
            color: #ffffff !important;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 4px;
        }
        
        /* Footer */
        .email-footer {
            background-color: #2c3e50;
            padding: 25px 30px;
            text-align: center;
        }
        
        .company-name {
            color: #ffffff;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }
        
        .footer-text {
            color: #9ca3af;
            font-size: 13px;
            line-height: 1.6;
            margin: 0;
        }
        
        .footer-divider {
            border-top: 1px solid #374151;
            margin: 20px 0;
        }
        
        .disclaimer {
            color: #6b7280;
            font-size: 11px;
        }
        
        /* Responsive */
        @media screen and (max-width: 600px) {
            .email-content {
                width: 100% !important;
            }
            .email-header, .email-body, .email-footer {
                padding: 30px 20px !important;
            }
            .detail-label, .detail-value {
                display: block;
                width: 100% !important;
                padding: 0 !important;
            }
            .detail-label {
                margin-bottom: 5px;
            }
            .detail-row {
                margin-bottom: 20px !important;
            }
        }
    </style>
</head>
<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="email-wrapper">
        <tr>
            <td align="center" style="padding: 20px 0;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" class="email-content" style="max-width: 600px; width: 100%;">
                    
                    <!-- Header -->
                    <tr>
                        <td class="email-header">
                            <h1>Interview Rescheduled</h1>
                            <div class="subtitle">Your interview date/time has been updated</div>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            <div class="greeting">Dear {{ $application->candidate->name }},</div>
                            
                            <div class="intro-text">
                                We would like to inform you that your interview for the position of <strong style="color: #5d6d7e;">{{ $application->jobPosition->title }}</strong> has been rescheduled. Please find the updated details below.
                            </div>
                            
                            <!-- Alert Box -->
                            <div class="alert-box">
                                <div class="alert-title">Schedule Change Notice</div>
                                <p class="alert-text">Your interview date and/or time has been modified. Please review the new schedule below.</p>
                            </div>
                            
                            <!-- Updated Details Card -->
                            <div class="details-card">
                                <div class="details-title">Updated Interview Details</div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Position</span>
                                    <span class="detail-value highlight">{{ $application->jobPosition->title }}</span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Date</span>
                                    <span class="detail-value">{{ $interview->scheduled_at->format('l, F j, Y') }}</span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Time</span>
                                    <span class="detail-value">{{ $interview->scheduled_at->format('g:i A') }}</span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Duration</span>
                                    <span class="detail-value">{{ $interview->duration }} minutes</span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Interview Type</span>
                                    <span class="detail-value">{{ ucfirst($interview->interview_type) }}</span>
                                </div>
                                
                                <div class="detail-row">
                                    <span class="detail-label">Location / Link</span>
                                    <span class="detail-value">{{ $interview->location }}</span>
                                </div>
                                
                                @if($interview->interviewer_name)
                                <div class="detail-row">
                                    <span class="detail-label">Interviewer</span>
                                    <span class="detail-value">{{ $interview->interviewer_name }}</span>
                                </div>
                                @endif
                            </div>
                            
                            <div class="intro-text" style="margin-top: 30px;">
                                Please confirm your availability for the new schedule. If you have any concerns or conflicts, please contact our HR team immediately.
                            </div>
                            
                            <!-- CTA Button -->
                            <div class="cta-container">
                                <a href="https://zenteam.zensoltech.com" class="cta-button">View Updated Schedule</a>
                            </div>
                            
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td class="email-footer">
                            <div class="company-name">ZENTEAMS</div>
                            <p class="footer-text">
                                Best regards,<br>
                                <strong style="color: #d1d5db;">Human Resources Team</strong>
                            </p>
                            <div class="footer-divider"></div>
                            <p class="disclaimer">
                                This is an automated email. Please do not reply directly to this message.<br>
                                For assistance, please contact HR through your account.
                            </p>
                        </td>
                    </tr>
                    
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
