<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Under Review - BShop</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
        .review-container {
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
        .review-content {
            padding: 50px;
            text-align: center;
        }
        
        .icon-container {
            width: 80px;
            height: 80px;
            background-color: #e3f2fd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .icon-container i {
            font-size: 2rem;
            color: #3498db;
        }
        
        .countdown-timer {
            font-size: 1.2rem;
            font-weight: bold;
            color: #8f0e0e;
            margin-top: 20px;
        }
        
        .action-buttons {
            margin-top: 30px;
        }
        
        .action-buttons .btn {
            margin: 5px;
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="review-container">
                    <!-- Review Content -->
                    <div class="review-content">
                        <div class="icon-container">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h2 class="mb-3 fw-bold">Account is Under Review</h2>
                        
                        @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                        @endif
                        
                        <p class="lead mb-4">
                            Thank you for registering as a merchant with BShop. Your account application has been received and is currently under review by our administration team.
                        </p>
                        <p class="text-muted mb-4">
                            Please verify your email address first. We've sent a verification link to your email. After email verification, your account will be reviewed and we will contact you via email with a final update.
                        </p>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Important:</strong> You must verify your email address before your account can be reviewed. Please check your email inbox.
                        </div>
                        
                        <div class="countdown-timer" id="countdown">
                            Auto redirect to email verification page in: <span id="timer">10</span> seconds
                        </div>
                        
                        <div class="action-buttons">
                            @if(Auth::guard('merchant')->check())
                            <!-- If logged in, show verification button -->
                            <a href="{{ route('merchant.verification.notice') }}" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i> Go to Email Verification
                            </a>
                            
                            <form method="POST" action="{{ route('merchant.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </form>
                            @else
                            <!-- If not logged in, show login button -->
                            <a href="{{ route('merchant.login') }}" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i> Go to Login
                            </a>
                            <a href="{{ route('merchant.register') }}" class="btn btn-outline-primary">
                                <i class="fas fa-user-plus me-2"></i> Register Another Account
                            </a>
                            @endif
                        </div>
                        
                        <div class="mt-4 text-muted small">
                            <p>If you didn't receive the verification email, please check your spam folder or contact support.</p>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show success alert when page loads
            Swal.fire({
                title: 'Registration Successful!',
                html: 'Thank you for registering! Your account is now under review.<br><br>Please verify your email address first.',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3498db',
            });
            
            // Countdown timer for auto redirect
            let timeLeft = 10;
            const timerElement = document.getElementById('timer');
            const countdownElement = document.getElementById('countdown');
            
            const countdown = setInterval(function() {
                timeLeft--;
                timerElement.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(countdown);
                    // Redirect to email verification page
                    @if(Auth::guard('merchant')->check())
                        window.location.href = "{{ route('merchant.verification.notice') }}";
                    @else
                        window.location.href = "{{ route('merchant.login') }}";
                    @endif
                }
                
                // Change color when time is running out
                if (timeLeft <= 3) {
                    countdownElement.style.color = '#dc3545';
                }
            }, 1000);
            
            // Clear session success message after 5 seconds
            setTimeout(function() {
                // You might want to clear the session message here
                // This prevents the success message from showing again on refresh
            }, 5000);
        });
    </script>
</body>
</html>