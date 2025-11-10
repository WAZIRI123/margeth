<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form Submission - {{ config('app.name') }}</title>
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
            background: #0066CC;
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
        p {
            color: #444444;
            margin: 0 0 18px 0;
            line-height: 1.6;
        }
        .alert-badge {
            background: #e74c3c;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
        }
        .message-box {
            background: #f8f9fa;
            border-left: 4px solid #0066CC;
            padding: 20px;
            margin: 25px 0;
            font-size: 15px;
            border-radius: 4px;
        }
        .contact-card {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 18px;
            margin: 15px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .contact-name {
            color: #2c3e50;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px solid #eaeaea;
        }
        .action-buttons {
            margin: 25px 0;
            text-align: center;
        }
        .action-button {
            display: inline-block;
            background: #0066CC;
            color: white !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 4px;
            margin: 5px 10px 5px 0;
            font-weight: 600;
            transition: background-color 0.2s ease;
        }
        .action-button:hover {
            background: #0052a3;
        }
        .divider {
            border-top: 1px solid #eaeaea;
            margin: 30px 0;
        }
        .footer {
            color: #ecf0f1;
            padding: 25px 20px;
            text-align: center;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 30px;
        }
        .footer a {
            color: #ecf0f1;
            text-decoration: none;
            margin: 0 8px;
            font-weight: 500;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="{{ asset('images/Maria Margareth.png') }}" alt="{{ config('app.name') }}">
        </div>
        
        <!-- Main Content -->
        <div class="content">
            <div class="alert-badge">NEW MESSAGE</div>
            <h1>New Contact Form Submission</h1>
            
            <p>You have received a new contact form submission from the website. Please find the details below:</p>
            
            <div class="message-box">
                <div class="contact-card">
                    <div class="contact-name">Contact Information</div>
                    <div><strong>Name:</strong> {{ $contact->name }}</div>
                    <div><strong>Email:</strong> <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></div>
                    <div><strong>Phone:</strong> {{ $contact->phone ?? 'Not provided' }}</div>
                    <div><strong>IP Address:</strong> {{ $contact->ip_address }}</div>
                    <div><strong>Submitted On:</strong> {{ $contact->created_at->format('F j, Y \a\t g:i a') }}</div>
                </div>
                
                <div class="contact-card">
                    <div class="contact-name">Message Details</div>
                    <div><strong>Subject:</strong> {{ $contact->subject }}</div>
                    <div><strong>Message:</strong></div>
                    <div style="white-space: pre-line; margin-top: 10px;">{{ $contact->message }}</div>
                </div>
            </div>
            
            <div class="action-buttons">
                @if(isset($adminUrl) && $adminUrl)
                <a href="{{ $adminUrl }}" class="action-button">View in Admin Dashboard</a>
                @endif
                <a href="mailto:{{ $contact->email }}" class="action-button">Reply to {{ $contact->name }}</a>
            </div>
            
            <div class="divider"></div>
            
            <p><strong>Note:</strong> This is an automated notification. Please respond to the sender directly using the email address provided above.</p>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p>© {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p>
                <a href="{{ url('/privacy-policy') }}">Privacy Policy</a> | 
                <a href="{{ url('/terms') }}">Terms of Service</a>
            </p>
        </div>
    </div>
</body>
</html>
