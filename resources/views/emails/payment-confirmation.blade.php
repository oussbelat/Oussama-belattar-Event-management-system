<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .receipt {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #28a745;
        }
        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .receipt-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1em;
        }
        .confirmation-number {
            background: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            font-family: monospace;
            font-size: 1.2em;
            font-weight: bold;
            color: #495057;
        }
        .button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
        }
        .success-icon {
            font-size: 48px;
            color: #28a745;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="success-icon">✅</div>
        <h1>Payment Successful!</h1>
        <p>Thank you for your purchase, {{ $user->name }}!</p>
    </div>

    <div class="content">
        <h2>Your Event Ticket</h2>
        <p>We're excited to confirm your registration for the following event:</p>

        <div class="receipt">
            <h3 style="margin-top: 0; color: #28a745;"> Payment Receipt</h3>
            
            <div class="receipt-row">
                <span><strong>Event:</strong></span>
                <span>{{ $event->title }}</span>
            </div>
            
            <div class="receipt-row">
                <span><strong>Date & Time:</strong></span>
                <span>{{ $event->event_time ? $event->event_time->format('M d, Y - h:i A') : 'TBA' }}</span>
            </div>
            
            <div class="receipt-row">
                <span><strong>Location:</strong></span>
                <span>{{ $event->place ?? 'Location TBA' }}</span>
            </div>
            
            <div class="receipt-row">
                <span><strong>Payment Date:</strong></span>
                <span>{{ $participation->created_at->format('M d, Y - h:i A') }}</span>
            </div>
            
            <div class="receipt-row">
                <span><strong>Amount Paid:</strong></span>
                <span style="color: #28a745;">${{ number_format($participation->amount_paid, 2) }}</span>
            </div>
        </div>

        <h3>🎫 Your Confirmation Number</h3>
        <div class="confirmation-number">
            {{ $confirmationNumber }}
        </div>
        <p><small>Please keep this confirmation number for your records.</small></p>

        <h3> Next Steps</h3>
        <ul>
            <li>Save this email as your ticket receipt</li>
            <li>Check your dashboard for event details</li>
            <li>Arrive 15 minutes early on the event day</li>
            <li>Bring a valid ID for verification</li>
        </ul>

        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ route('user.dashboard') }}" class="button">
                 View Dashboard
            </a>
            <a href="{{ route('events.index') }}" class="button" style="background: #6c757d;">
                📅 Browse More Events
            </a>
        </div>

        <hr style="margin: 30px 0;">
        
        <h3>📞 Need Help?</h3>
        <p>If you have any questions about your purchase or the event, please contact us:</p>
        <ul>
            <li>Email: support@eventplatform.com</li>
            <li>Phone: +1 (555) 123-4567</li>
        </ul>

        <p style="margin-top: 30px; font-size: 0.9em; color: #6c757d;">
            <strong>Event Organizer:</strong> {{ $event->user->name }}<br>
            <strong>Platform:</strong> Event Management System
        </p>
    </div>
</body>
</html>
