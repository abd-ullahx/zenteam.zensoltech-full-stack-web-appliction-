<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Application Status Update - ZenTeams</title>
    <style>
        /* Reset */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        
        /* General */
        body {
            margin: 0 !important;
            padding: 0 !important;
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Container */
        .email-wrapper {
            width: 100%;
            max-width: 680px;
            margin: 0 auto;
            background-color: #f3f4f6;
        }
        
        .email-content {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Header */
        .email-header {
            background-color: {{ $status === 'selected' ? '#27ae60' : '#d35400' }};
            padding: 40px 30px;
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
        
        /* Status Badge */
        .status-section {
            text-align: center;
            margin: 35px 0;
        }
        
        .status-badge {
            display: inline-block;
            padding: 15px 40px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        
        .status-selected {
            background-color: #27ae60;
            color: #ffffff;
        }
        
        .status-rejected {
            background-color: #d35400;
            color: #ffffff;
        }
        
        /* Message Box */
        .message-box {
            background-color: #f8f9fa;
            border-left: 4px solid {{ $status === 'selected' ? '#27ae60' : '#d35400' }};
            padding: 25px 30px;
            margin: 30px 0;
            border-radius: 0 8px 8px 0;
            font-size: 15px;
            color: #374151;
            line-height: 1.8;
        }
        
        /* Next Steps */
        .next-steps {
            background-color: #e8f5e9;
            border: 1px solid #a5d6a7;
            padding: 25px 30px;
            border-radius: 8px;
            margin: 30px 0;
        }
        
        .next-steps-title {
            font-size: 16px;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 2px solid #27ae60;
        }
        
        .next-steps ul {
            margin: 0;
            padding-left: 25px;
            color: #374151;
        }
        
        .next-steps li {
            margin-bottom: 12px;
            font-size: 15px;
            line-height: 1.6;
        }
        
        /* CTA Button */
        .cta-container {
            text-align: center;
            margin: 40px 0;
        }
        
        .cta-button {
            display: inline-block;
            background-color: #2c3e50;
            color: #ffffff !important;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
            padding: 14px 35px;
            border-radius: 6px;
        }
        
        .cta-button-green {
            background-color: #27ae60 !important;
        }
        
        /* Encouragement */
        .encouragement {
            background-color: #fff8e1;
            border: 1px solid #ffcc80;
            padding: 20px 25px;
            border-radius: 8px;
            margin: 25px 0;
            text-align: center;
        }
        
        .encouragement-text {
            font-size: 15px;
            color: #e65100;
            margin: 0;
            line-height: 1.7;
        }
        
        /* Footer */
        .email-footer {
            background-color: #1f2937;
            padding: 30px;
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
            .status-badge {
                padding: 15px 30px !important;
                font-size: 16px !important;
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
                            <h1>Application Status Update</h1>
                            <div class="subtitle">Important update regarding your application</div>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            <div class="greeting">Dear {{ $application->candidate->name }},</div>
                            
                            <div class="intro-text">
                                Thank you for your interest in the position of <strong style="color: #1f2937;">{{ $application->jobPosition->title }}</strong>. We have completed our review process and would like to inform you of the outcome.
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="status-section">
                                <span class="status-badge status-{{ $status }}">
                                    {{ $status === 'selected' ? 'Congratulations - Selected!' : 'Not Selected' }}
                                </span>
                            </div>
                            
                            <!-- Message -->
                            <div class="message-box">
                                {{ $statusMessage }}
                            </div>
                            
                            @if($status === 'selected')
                            <!-- Next Steps -->
                            <div class="next-steps">
                                <div class="next-steps-title">Next Steps</div>
                                <ul>
                                    <li>You will receive an official offer letter within 2-3 business days</li>
                                    <li>Please review the offer details in your account dashboard</li>
                                    <li>Accept the offer to proceed with the hiring process</li>
                                    <li>Our HR team will contact you with onboarding instructions</li>
                                </ul>
                            </div>
                            
                            <!-- CTA Button -->
                            <div class="cta-container">
                                <a href="https://zenteam.zensoltech.com" class="cta-button cta-button-green">View Offer Details</a>
                            </div>
                            @endif
                            
                            @if($status === 'rejected')
                            <!-- Encouragement -->
                            <div class="encouragement">
                                <p class="encouragement-text">
                                    We appreciate your interest and encourage you to apply for future openings that match your skills and experience. Keep an eye on our careers page for new opportunities.
                                </p>
                            </div>
                            @endif
                            
                            <div class="intro-text" style="margin-top: 30px; text-align: center;">
                                Thank you for your time and effort throughout this process.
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
