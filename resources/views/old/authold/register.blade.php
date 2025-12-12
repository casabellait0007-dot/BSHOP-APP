<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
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
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="#">LOGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content Section -->
    <div class="container main-content">
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="register-container">
                    <!-- Registration Form Section -->
                    <div class="form-column">
                        <div class="form-container">
                            <h2 class="mb-4 fw-bold">Sign Up</h2>
                            <form>
                                <div class="form-row">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="Enter your email">
                                </div>
                                <div class="form-row">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number">
                                </div>
                                <div class="form-row">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" placeholder="Create a password">
                                </div>
                                <div class="form-row">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password">
                                </div>
                                <button type="submit" class="btn btn-danger w-100 py-2 mb-3 fw-bold">Submit</button>
                                
                                <div class="divider">
                                    <span>OR</span>
                                </div>
                                
                                <!-- Social buttons in one row -->
                                <div class="social-buttons-row">
                                    <button type="button" class="btn btn-facebook">
                                        <i class="fab fa-facebook-f me-2"></i> Facebook
                                    </button>
                                    <button type="button" class="btn btn-google">
                                        <i class="fab fa-google me-2"></i> Google
                                    </button>
                                </div>
                                
                                <div class="text-center">
                                    <p>Have an account? <a href="#" class="text-decoration-none fw-bold">Log in</a></p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <footer class="bg-white py-5 border-top">
        <div class="container">
            <div class="row">
                <!-- Customer Service -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Customer Service</h5>
                        <a href="#">How To Buy</a>
                        <a href="#">How To Sell</a>
                        <a href="#">Return Refund</a>
                        <a href="#">Payment Method</a>
                        <a href="#">Contact Us</a>
                    </div>
                </div>
                
                <!-- Info -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Info</h5>
                        <a href="#">About Us</a>
                        <a href="#">Careers</a>
                        <a href="#">Privacy Policy</a>
                        <a href="#">Blog</a>
                        <a href="#">Flash Deal</a>
                        <a href="#">Seller Centre</a>
                    </div>
                </div>
                
                <!-- Payment & Follow Us -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Payment</h5>
                        <div class="d-flex flex-wrap">
                            <div class="payment-icon">
                                <img src="{{ asset('/usercss/assets/images/payments/visa.png') }}" alt="Visa" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon">
                                {{-- <img src="{{ asset('/usercss/assets/images/payments/paypal.png') }}" alt="PayPal" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'"> --}}
                            </div>
                            <div class="payment-icon">
                                {{-- <img src="{{ asset('/usercss/assets/images/payments/wavepay.png') }}" alt="WavePay" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px;" onerror="this.style.display='none'"> --}}
                            </div>
                            <div class="payment-icon">
                                                    {{-- <img src="{{ asset('/usercss/assets/images/payments/UCB.png') }}" alt="UCB" class="payment-icon me-2 mb-2" style="height: 24px; width: 40px; " onerror="this.style.display='none'"> --}}
                            </div>
                        </div>
                    </div>
                    
                    <div class="footer-section mt-4">
                        <h5>Follow Us</h5>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- App Download with QR Code -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section app-download-footer">
                        <h5>App Download</h5>
                        <div class="qr-code mb-3">
                            <!-- QR Code Image -->
                        </div>
                        <p class="text-muted">Scan to download our mobile app</p>
                        <div class="mt-3">
                            <button class="btn btn-outline-dark me-1 mb-1">
                                <i class="fab fa-apple me-1"></i> App Store
                            </button>
                            <button class="btn btn-outline-dark mb-1">
                                <i class="fab fa-google-play me-1"></i> Google Play
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4 pt-3 border-top">
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">©2025 Copyright. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>