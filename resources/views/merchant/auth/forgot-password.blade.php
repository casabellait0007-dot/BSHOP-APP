<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Merchant</title>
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
        .auth-container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            margin: 2rem 0;
            width: 100%;
            max-width: 400px;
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
        .btn-danger {
            background-color: #e74c3c;
            border-color: #e74c3c;
        }
        .btn-danger:hover {
            background-color: #c0392b;
            border-color: #c0392b;
        }
        footer {
            margin-top: auto;
        }
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Auth specific styles */
        .auth-header {
            padding: 2rem 2rem 1rem;
            text-align: center;
        }
        
        .auth-body {
            padding: 0 2rem 2rem;
        }
        
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .is-invalid {
            border-color: #dc3545;
        }

        .alert-success {
            background-color: #d1f2eb;
            border: 1px solid #a3e4d7;
            color: #1e8449;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">LOGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </nav>
    </header>

    <!-- Main Content Section -->
    <div class="container main-content">
        <div class="auth-container">
            <div class="auth-header">
                <i class="fas fa-lock text-red-600 text-4xl mb-4"></i>
                <h2 class="text-2xl font-bold text-gray-900">Forgot Your Password?</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Enter your email address and we'll send you a link to reset your password.
                </p>
            </div>
            
            <div class="auth-body">
                @if (session('status'))
                    <div class="alert alert-success mb-4">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('merchant.password.email') }}" class="space-y-6">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input 
                            id="email" 
                            name="email" 
                            type="email" 
                            required 
                            autofocus
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Enter your email address"
                            value="{{ old('email') }}"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Send Reset Link
                        </button>
                    </div>

                    <div class="text-center">
                        <a href="{{ route('merchant.login') }}" class="text-sm text-red-800 hover:text-red-500 text-decoration-none">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Back to Login
                        </a>
                    </div>
                </form>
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
                        <h5 class="fw-bold mb-3">Customer Service</h5>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Help To Buy</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">How To Sell</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">How To Buy</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Return Retired</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Payment Method</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Contact Us</a>
                    </div>
                </div>
                
                <!-- Info -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5 class="fw-bold mb-3">Info</h5>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">About Us</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Careers</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Privacy Policy</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Blog</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Flash Deal</a>
                        <a href="#" class="text-decoration-none text-muted mb-2 d-block">Seller Centre</a>
                    </div>
                </div>
                
                <!-- Payment & Follow Us -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5 class="fw-bold mb-3">Payment</h5>
                        <div class="d-flex flex-wrap">
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/usercss/assets/images/payments/visa.png') }}" alt="Visa" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/usercss/assets/images/payments/kpay1.png') }}" alt="KPay" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/usercss/assets/images/payments/paypal.png') }}" alt="PayPal" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/usercss/assets/images/payments/mastercard.png') }}" alt="Mastercard" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                        </div>
                    </div>
                    
                    <div class="footer-section mt-4">
                        <h5 class="fw-bold mb-3">Follow Us</h5>
                        <div class="social-icons">
                            <a href="#" class="text-decoration-none text-muted me-3"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-decoration-none text-muted me-3"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-decoration-none text-muted me-3"><i class="fab fa-linkedin fa-lg"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- App Download with QR Code -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section text-center">
                        <h5 class="fw-bold mb-3">App Download</h5>
                        <div class="qr-code mb-3 mx-auto" style="width: 150px; height: 150px; background: #e9ecef; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <span class="text-muted">QR Code</span>
                        </div>
                        <p class="text-muted mb-3">Scan to download our mobile app</p>
                        <div class="d-flex justify-content-center gap-2">
                            <button class="btn btn-outline-dark btn-sm">
                                <i class="fab fa-apple me-1"></i> App Store
                            </button>
                            <button class="btn btn-outline-dark btn-sm">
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