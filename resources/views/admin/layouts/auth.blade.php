<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BShop')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Tailwind CSS for specific auth pages -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    @yield('styles')
    <style>
    payment-icon {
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
<body class="bg-gray-50 min-h-screen flex flex-col">
    <!-- Header Section -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="{{ route('home') }}">LOGO</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <!-- Navigation items can be added here -->
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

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
                        <div class="d-flex flex-wrap boder rounded">
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/admincsss/assets/images/payments/visa.png') }}" alt="Visa" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/admincsss/assets/images/payments/kpay1.png') }}" alt="Visa" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/admincsss/assets/images/payments/paypal.png') }}" alt="Visa" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <div class="payment-icon me-2 mb-2">
                                <img src="{{ asset('/admincsss/assets/images/payments/mastercard.png') }}" alt="Visa" style="height: 24px; width: 40px;" onerror="this.style.display='none'">
                            </div>
                            <!-- Add more payment icons as needed -->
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
    
    @yield('scripts')
</body>
</html>