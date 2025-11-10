<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Donation Received - {{ config('app.name') }}</title>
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
        .donation-details {
            background: #f9f9f9;
            border-left: 4px solid #4CAF50;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }
        .donation-amount {
            font-size: 24px;
            color: #4CAF50;
            font-weight: bold;
            margin: 10px 0;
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
            width: 150px;
        }
        .value {
            color: #333;
        }
        .message-box {
            background: #f0f8ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
            font-style: italic;
        }
        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #999;
            background-color: #f9f9f9;
            border-top: 1px solid #e0e0e0;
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
            <h1>New Donation Received</h1>
            
            <div class="donation-details">
                <div class="donation-amount">
                    {{ number_format($donation['donationAmount'] ?? 0, 2) }} {{ $donation['currency'] ?? 'TZS' }}
                </div>
                <div class="donation-type">{{ ucfirst($donation['donationType'] ?? 'One-time') }} Donation</div>
            </div>
            
            <div class="detail-item">
                <span class="label">Donor Name:</span>
                <span class="value">{{ $donation['fullName'] ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">Email:</span>
                <span class="value">{{ $donation['email'] ?? 'N/A' }}</span>
            </div>
            
            <div class="detail-item">
                <span class="label">Phone:</span>
                <span class="value">{{ $donation['phone'] ?? 'N/A' }}</span>
            </div>
            
            @if(isset($donation['address']) && $donation['address'])
            <div class="detail-item">
                <span class="label">Address:</span>
                <span class="value">{{ $donation['address'] }}</span>
            </div>
            @endif
            
            @if(isset($donation['message']) && $donation['message'])
            <div class="message-box">
                <strong>Donor's Message:</strong>
                <p>{{ $donation['message'] }}</p>
            </div>
            @endif
            
            <div class="detail-item">
                <span class="label">Date:</span>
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
            <small>This is an automated message, please do not reply directly to this email.</small>
        </div>
    </div>
</body>
</html>
