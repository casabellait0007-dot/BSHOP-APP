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
        }
        .app-download {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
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
        }
        .btn-facebook:hover {
            background-color: #2d4373;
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
            background: linear-gradient(45deg, #3498db, #2c3e50);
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
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="register-container">
                    <div class="row g-0">
                        <!-- Registration Form Section -->
                        <div class="col-md-7 p-4 p-md-5">
                            <h2 class="mb-4 fw-bold">Sign Up</h2>
                            <form>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" placeholder="Enter your email">
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="phone" placeholder="Enter your phone number">
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" placeholder="Create a password">
                                </div>
                                <div class="mb-4">
                                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm your password">
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3 fw-bold">Submit</button>
                                
                                <div class="divider">
                                    <span>OR</span>
                                </div>
                                
                                <button type="button" class="btn btn-facebook w-100 py-2 mb-3">
                                    <i class="fab fa-facebook-f me-2"></i> Continue with Facebook
                                </button>
                                
                                <div class="text-center">
                                    <p>Have an account? <a href="#" class="text-decoration-none fw-bold">Log in</a></p>
                                </div>
                            </form>
                        </div>
                        
                        <!-- App Download Section -->
                        <div class="col-md-5 p-4 p-md-5 d-flex align-items-center">
                            <div class="app-download w-100">
                                <h4 class="mb-3 fw-bold">App Download</h4>
                                <div class="mb-4">
                                    <div class="qr-code">
                                        <span>QR CODE</span>
                                    </div>
                                </div>
                                <p class="text-muted">Scan to download our mobile app</p>
                                <div class="mt-3">
                                    <button class="btn btn-outline-dark me-2 mb-2">
                                        <i class="fab fa-apple me-1"></i> App Store
                                    </button>
                                    <button class="btn btn-outline-dark mb-2">
                                        <i class="fab fa-google-play me-1"></i> Google Play
                                    </button>
                                </div>
                            </div>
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
                            <div class="payment-icon"></div>
                            <div class="payment-icon"></div>
                            <div class="payment-icon"></div>
                            <div class="payment-icon"></div>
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
                
                <!-- Newsletter -->
                <div class="col-md-3 mb-4">
                    <div class="footer-section">
                        <h5>Stay Updated</h5>
                        <p class="text-muted small">Subscribe to our newsletter for the latest updates.</p>
                        <div class="input-group mb-3">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-primary" type="button">Subscribe</button>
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