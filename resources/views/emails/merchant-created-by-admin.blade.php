<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Account Created - BShop</title>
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
            background-color: #8f0e0e;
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
            background-color: #8f0e0e;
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
        .credentials {
            background-color: #fff;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Welcome to BShop Merchant Platform</h1>
    </div>
    
    <div class="content">
        <h2>Hello {{ $merchant->name }},</h2>
        
        <p>Your merchant account has been created by BShop Admin with the following details:</p>
        
        <div class="credentials">
            <p><strong>Email:</strong> {{ $merchant->email }}</p>
            <p><strong>Temporary Password:</strong> {{ $password }}</p>
            <p><strong>Shop Name:</strong> {{ $merchant->business_name }}</p>
            <p><strong>Account Status:</strong> Pending Approval</p>
        </div>
        
        <p><strong>Important:</strong> You must verify your email address before you can access your account.</p>
        
        <p>Please click the button below to verify your email address:</p>
        
        <a href="{{ $verificationUrl }}" class="button">Verify Email Address</a>
        
        <p>After verification, you can login at: <a href="{{ route('merchant.login') }}">{{ route('merchant.login') }}</a></p>
        
        <p><strong>Note:</strong> Your account is currently pending admin approval. You will be able to access the dashboard once approved.</p>
        
        <p>For security reasons, please change your password after first login.</p>
        
        <p>If you have any questions, please contact our support team.</p>
        
        <p>Best regards,<br>
        BShop Team</p>
    </div>
    
    <div class="footer">
        <p>This email was sent automatically. Please do not reply to this email.</p>
        <p>© {{ date('Y') }} BShop. All rights reserved.</p>
    </div>
</body>
</html>