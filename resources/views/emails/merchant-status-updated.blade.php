<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Account Status Update - BShop</title>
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
            background-color: #6c757d;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-top: none;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-weight: bold;
            margin: 5px;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-approved { background-color: #28a745; color: white; }
        .status-rejected { background-color: #dc3545; color: white; }
        .status-suspended { background-color: #6c757d; color: white; }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Merchant Account Status Update</h1>
    </div>
    
    <div class="content">
        <h2>Hello {{ $merchant->name }},</h2>
        
        <p>This is to inform you that your merchant account status has been updated.</p>
        
        <p><strong>Previous Status:</strong> 
            <span class="status-badge status-{{ $oldStatus }}">{{ ucfirst($oldStatus) }}</span>
        </p>
        
        <p><strong>New Status:</strong> 
            <span class="status-badge status-{{ $newStatus }}">{{ ucfirst($newStatus) }}</span>
        </p>
        
        @if($newStatus === 'suspended')
        <p><strong>Account Suspension:</strong></p>
        <p>Your merchant account has been temporarily suspended. This means you cannot access your dashboard or sell products until the suspension is lifted.</p>
        
        <p><strong>Possible reasons for suspension:</strong></p>
        <ul>
            <li>Violation of BShop merchant policies</li>
            <li>Quality or customer service issues</li>
            <li>Security concerns</li>
            <li>Payment issues</li>
        </ul>
        
        <p>If you have questions about your suspension or wish to appeal, please contact our support team.</p>
        @endif
        
        <p><strong>Contact Support:</strong></p>
        <p>Email: support@bshop.com<br>
        Phone: +95 9 123 456 789</p>
        
        <p>Best regards,<br>
        BShop Team</p>
    </div>
    
    <div class="footer">
        <p>This email was sent automatically. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} BShop. All rights reserved.</p>
    </div>
</body>
</html>