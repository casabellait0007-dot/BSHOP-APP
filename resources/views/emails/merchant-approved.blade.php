<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Account Approved - BShop</title>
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
            background-color: #28a745;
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
        .button {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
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
        <h1>🎉 Merchant Account Approved!</h1>
    </div>
    
    <div class="content">
        <h2>Congratulations {{ $merchant->name }},</h2>
        
        <p>We are pleased to inform you that your merchant account has been <strong>APPROVED</strong> by BShop Admin.</p>
        
        <p>You can now access your merchant dashboard and start selling your products on BShop.</p>
        
        <p><strong>Next Steps:</strong></p>
        <ol>
            <li>Login to your merchant account</li>
            <li>Complete your shop profile</li>
            <li>Add your products</li>
            <li>Start selling!</li>
        </ol>
        
        <a href="{{ route('merchant.login') }}" class="button">Login to Merchant Dashboard</a>
        
        <p><strong>Login Details:</strong></p>
        <ul>
            <li>Email: {{ $merchant->email }}</li>
            <li>Password: Your chosen password</li>
        </ul>
        
        <p>If you have forgotten your password, you can reset it from the login page.</p>
        
        <p>If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
        
        <p>Welcome to the BShop merchant community!</p>
        
        <p>Best regards,<br>
        BShop Team</p>
    </div>
    
    <div class="footer">
        <p>This email was sent automatically. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} BShop. All rights reserved.</p>
    </div>
</body>
</html>