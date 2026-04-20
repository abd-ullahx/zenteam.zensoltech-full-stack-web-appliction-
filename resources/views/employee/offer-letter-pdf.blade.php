<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 3px double #23428E;
        }
        .company-name {
            font-size: 24pt;
            font-weight: bold;
            color: #23428E;
            margin-bottom: 5px;
        }
        .company-tagline {
            font-size: 10pt;
            color: #666;
            font-style: italic;
        }
        .title {
            text-align: center;
            font-size: 20pt;
            font-weight: bold;
            color: #317764;
            margin: 30px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .date {
            text-align: right;
            margin-bottom: 20px;
            font-size: 11pt;
        }
        .recipient {
            margin-bottom: 20px;
        }
        .recipient-name {
            font-weight: bold;
            font-size: 13pt;
        }
        .salutation {
            margin: 20px 0;
        }
        .content {
            text-align: justify;
        }
        .content p {
            margin-bottom: 15px;
        }
        .job-details {
            background: #f5f5f5;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #23428E;
        }
        .job-details table {
            width: 100%;
        }
        .job-details td {
            padding: 5px 0;
        }
        .job-details td:first-child {
            font-weight: bold;
            width: 30%;
            color: #23428E;
        }
        .terms {
            margin: 20px 0;
        }
        .terms h3 {
            color: #23428E;
            margin-bottom: 10px;
            font-size: 12pt;
        }
        .terms ul {
            margin-left: 20px;
        }
        .terms li {
            margin-bottom: 8px;
        }
        .acceptance {
            margin: 30px 0;
            padding: 15px;
            border: 2px solid #317764;
            background: #f8fffe;
        }
        .acceptance p {
            margin-bottom: 10px;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-section table {
            width: 100%;
        }
        .signature-section td {
            width: 50%;
            vertical-align: top;
        }
        .signature-line {
            border-top: 1px solid #333;
            width: 200px;
            margin-top: 40px;
            padding-top: 5px;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9pt;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 15px;
        }
        .logo-placeholder {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #317764 0%, #23428E 100%);
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10pt;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-placeholder">HRMS</div>
        <div class="company-name">Human Resource Management System</div>
        <div class="company-tagline">Empowering Careers, Building Futures</div>
    </div>

    <div class="title">Official Offer Letter</div>

    <div class="date">
        Date: {{ now()->format('F d, Y') }}
    </div>

    <div class="recipient">
        <div class="recipient-name">{{ $user->name }}</div>
        <div>{{ $user->email }}</div>
        @if($user->phone)
            <div>Phone: {{ $user->phone }}</div>
        @endif
    </div>

    <div class="salutation">
        Dear {{ $user->name }},
    </div>

    <div class="content">
        <p>
            We are pleased to extend an offer of employment to you for the position of 
            <strong>{{ $application->jobPosition->title }}</strong> at 
            <strong>Human Resource Management System</strong>. 
            This offer is based on your qualifications, experience, and the successful completion of our interview process.
        </p>

        <div class="job-details">
            <table>
                <tr>
                    <td>Position:</td>
                    <td>{{ $application->jobPosition->title }}</td>
                </tr>
                <tr>
                    <td>Department:</td>
                    <td>{{ $application->jobPosition->department ?? 'General' }}</td>
                </tr>
                <tr>
                    <td>Job Type:</td>
                    <td>{{ ucfirst($application->jobPosition->job_type ?? 'Full Time') }}</td>
                </tr>
                <tr>
                    <td>Salary:</td>
                    <td>PKR {{ number_format($application->jobPosition->salary_min ?? 0) }} - {{ number_format($application->jobPosition->salary_max ?? 0) }} per month</td>
                </tr>
                <tr>
                    <td>Location:</td>
                    <td>{{ $application->jobPosition->location ?? 'On-site' }}</td>
                </tr>
                <tr>
                    <td>Start Date:</td>
                    <td>{{ now()->addWeek()->format('F d, Y') }} (Tentative)</td>
                </tr>
            </table>
        </div>

        <div class="terms">
            <h3>Terms and Conditions:</h3>
            <ul>
                <li>This offer is valid for 7 days from the date of issuance.</li>
                <li>Your employment will be subject to a probationary period of 3 months.</li>
                <li>You will be entitled to all company benefits as per company policy.</li>
                <li>Working hours: Monday to Friday, 9:00 AM to 6:00 PM.</li>
                <li>Please bring your original documents for verification on your first day.</li>
                <li>This offer is confidential and should not be shared with anyone outside the organization.</li>
            </ul>
        </div>

        <p>
            We are excited about the prospect of you joining our team and contributing to our continued success. 
            Your skills and experience will be valuable assets to our organization.
        </p>

        <div class="acceptance">
            <p><strong>To accept this offer:</strong></p>
            <p>Please log in to your employee portal and click "Accept Offer" in the View Tracking section, or contact HR directly.</p>
            <p style="margin-top: 10px;"><strong>Reference ID:</strong> {{ strtoupper('OFFER-' . $application->id . '-' . date('Y')) }}</p>
        </div>

        <p>
            If you have any questions regarding this offer, please do not hesitate to contact our HR department 
            at <strong>hr@company.com</strong> or call <strong>+92-XXX-XXXXXXX</strong>.
        </p>

        <p>
            We look forward to welcoming you to our team!
        </p>
    </div>

    <div class="signature-section">
        <table>
            <tr>
                <td>
                    <div class="signature-line">
                        <strong>HR Manager</strong><br>
                        Human Resource Department<br>
                        Human Resource Management System
                    </div>
                </td>
                <td style="text-align: right;">
                    <div style="text-align: right;">
                        <div class="signature-line" style="margin-left: auto;">
                            <strong>{{ $user->name }}</strong><br>
                            Candidate Signature<br>
                            Date: _______________
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This is a computer-generated document and does not require a physical signature.</p>
        <p>Document ID: {{ $application->id }}-{{ date('Ymd') }} | Generated on: {{ now()->format('F d, Y h:i A') }}</p>
        <p style="margin-top: 5px;">Human Resource Management System &copy; {{ date('Y') }} - All Rights Reserved</p>
    </div>
</body>
</html>
