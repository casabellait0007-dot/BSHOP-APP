<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Registration Page')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                        url('/usercss/assets/images/bg/bg.png') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: #2c3e50;
        }
        .register-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            margin: 2rem 0;
            width: 100%;
        }
        .footer-section h5 {
            font-weight: 600;
            margin-bottom: 15px;
            color: #2c3e50;
        }
        .footer-section a {
            color: #6c757d;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: color 0.3s;
        }
        .footer-section a:hover {
            color: #3498db;
        }
        .social-icons a {
            display: inline-block;
            margin-right: 15px;
            font-size: 1.2rem;
            color: #6c757d;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #3498db;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }
        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        .btn-facebook {
            background-color: #3b5998;
            color: white;
            flex: 1;
            margin-right: 8px;
        }
        .btn-facebook:hover {
            background-color: #2d4373;
            color: white;
        }
        .btn-google {
            background-color: #ca5b20;
            color: white;
            flex: 1;
            margin-left: 8px;
        }
        .btn-google:hover {
            background-color: #d5b619;
            color: white;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .divider span {
            padding: 0 10px;
            color: #6c757d;
            font-weight: 500;
        }
        .qr-code {
            width: 150px;
            height: 150px;
            background: url('https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=https://example.com') no-repeat center center;
            background-size: cover;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: white;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .payment-icon {
            width: 40px;
            height: 25px;
            background-color: #e9ecef;
            border-radius: 3px;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        footer {
            margin-top: auto;
        }
        .main-content {
            flex: 1;
        }
        .app-download-footer {
            text-align: center;
            padding: 20px 0;
        }
        .form-column {
            padding: 40px;
            width: 100%;
        }
        
        /* Fixed form styles */
        .form-container {
            width: 100%;
            max-width: 400px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-row {
            margin-bottom: 20px;
        }
        
        /* Social buttons row */
        .social-buttons-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        @media (min-width: 768px) {
            .form-column {
                margin-left: auto;
                width: 100%;
            }
            .form-container {
                margin: 0 auto;
            }
        }
        
        @media (max-width: 576px) {
            .social-buttons-row {
                flex-direction: column;
            }
            .btn-facebook, .btn-google {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    @include('buyer.layouts.header')

    <!-- Main Content Section -->
    <div class="container main-content">
        @yield('content')
    </div>

    <!-- Footer Section -->
    @include('buyer.layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>