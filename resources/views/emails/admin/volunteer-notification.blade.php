<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Volunteer Application - {{ config('app.name') }}</title>
    <style>
        /* Base Styles */
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
        }
        .header {
            background-color: #ffffff;
            padding: 30px 0;
            text-align: center;
            border-bottom: 1px solid #e0e0e0;
        }
        .header img {
            max-width: 200px;
            height: auto;
        }
        .content {
            padding: 30px;
            background-color: #ffffff;
            border-radius: 8px;
            margin: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        h1 {
            color: #2c3e50;
            font-size: 24px;
            margin: 0 0 20px 0;
            font-weight: 600;
        }
        .application-details {
            background: #f9f9f9;
            border-left: 4px solid #FF9800;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }
        .detail-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 180px;
            vertical-align: top;
        }
        .value {
            color: #333;
            display: inline-block;
            width: calc(100% - 190px);
        }
        .section-title {
            color: #2c3e50;
            font-size: 18px;
            margin: 25px 0 15px 0;
            padding-bottom: 8px;
            border-bottom: 1px solid #eee;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #999;
            background-color: #f9f9f9;
            border-top: 1px solid #e0e0e0;
        }
        .highlight-box {
            background: #fff8e1;
            border-left: 4px solid #FFC107;
            padding: 15px;
            margin: 15px 0;
            border-radius: 0 4px 4px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
        </div>
        
        <!-- Content -->
        <div class="content">
            <h1>New Volunteer Application Received</h1>
            
            <div class="application-details">
                <div style="font-size: 20px; font-weight: 600; margin-bottom: 10px; color: #FF9800;">
                    {{ $volunteer['name'] ?? 'New Volunteer' }}
                </div>
                <div>{{ $volunteer['email'] ?? '' }}</div>
                <div>{{ $volunteer['phone'] ?? '' }}</div>
            </div>
            
            <h3 class="section-title">Personal Information</h3>
            
            <div class="detail-item">
                <span class="label">Full Name:</span>
                <span class="value">{{ $volunteer['fullName'] ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">Occupation:</span>
                <span class="value">{{ $volunteer['occupation'] ?? 'N/A' }}</span>
            </div>
            
            <h3 class="section-title">Volunteer Details</h3>
            
            <div class="detail-item">
                <span class="label">Skills:</span>
                <span class="value">{{ $volunteer['skills'] ?? 'Not specified' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">Availability:</span>
                <span class="value">{{ $volunteer['availability'] ?? 'Not specified' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">Areas of Interest:</span>
                <span class="value">{{ $volunteer['interests'] ?? 'Not specified' }}</span>
            </div>
            
            @if(!empty($volunteer['experience']))
            <div class="highlight-box">
                <h4 style="margin-top: 0; color: #FF9800;">Previous Experience</h4>
                <p>{{ $volunteer['experience'] }}</p>
            </div>
            @endif
            
            <div class="detail-item">
                <span class="label">Application Date:</span>
                <span class="value">{{ now()->format('F j, Y \a\t g:i A') }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">IP Address:</span>
                <span class="value">{{ request()->ip() }}</span>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
            <small>This is an automated message. Please respond to the volunteer directly at their provided email address.</small>
        </div>
    </div>
</body>
</html>
