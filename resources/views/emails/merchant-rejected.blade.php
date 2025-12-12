<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Application Status - BShop</title>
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
            background-color: #dc3545;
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
        <h1>Merchant Application Status Update</h1>
    </div>
    
    <div class="content">
        <h2>Dear {{ $merchant->name }},</h2>
        
        <p>Thank you for your interest in becoming a merchant on BShop.</p>
        
        <p>After careful review of your application, we regret to inform you that your merchant account has been <strong>REJECTED</strong>.</p>
        
        <p><strong>Possible reasons for rejection:</strong></p>
        <ul>
            <li>Incomplete or inaccurate information</li>
            <li>Business registration documents not meeting requirements</li>
            <li>NRC verification issues</li>
            <li>Other compliance requirements not met</li>
        </ul>
        
        <p>If you believe this decision was made in error, or if you have updated information to submit, please contact our support team for further assistance.</p>
        
        <p><strong>Contact Support:</strong></p>
        <p>Email: support@bshop.com<br>
        Phone: +95 9 123 456 789</p>
        
        <p>We appreciate your understanding and hope to have the opportunity to work with you in the future.</p>
        
        <p>Best regards,<br>
        BShop Team</p>
    </div>
    
    <div class="footer">
        <p>This email was sent automatically. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} BShop. All rights reserved.</p>
    </div>
</body>
</html>