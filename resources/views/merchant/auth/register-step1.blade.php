<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Registration - Step 1 - BShop</title>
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
        .login-container {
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
            background-color: #8f0e0e;
            border-color: #2980b9;
        }
        .btn-primary:hover {
            background-color: #c80f0f;
            border-color: #2980b9;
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
        
        /* Form styles */
        .form-container {
            width: 100%;
            max-width: 500px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            display: block;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-row {
            margin-bottom: 20px;
        }
        
        /* Phone input group */
        .phone-input-group {
            display: flex;
            gap: 10px;
        }
        
        .country-code {
            width: 120px;
            flex-shrink: 0;
        }
        
        .phone-number {
            flex: 1;
        }
        
        /* Password input with eye icon */
        .password-input-group {
            position: relative;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #6c757d;
            cursor: pointer;
            padding: 5px;
            z-index: 10;
        }
        
        .password-toggle:hover {
            color: #3498db;
        }

        /* Password Requirements */
        .password-requirements {
            background-color: #f8f9fa;
            border-radius: 5px;
            padding: 15px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
        }

        .password-requirements h6 {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .requirement-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .requirement-list li {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .requirement-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        .requirement-icon.valid {
            background-color: #28a745;
            color: white;
        }

        .requirement-icon.invalid {
            background-color: #dc3545;
            color: white;
        }

        .requirement-icon.pending {
            background-color: #6c757d;
            color: white;
        }

        .requirement-text {
            color: #495057;
        }

        .requirement-text.valid {
            color: #28a745;
            font-weight: 500;
        }

        .requirement-text.invalid {
            color: #dc3545;
        }

        .requirement-text.pending {
            color: #6c757d;
        }

        /* NRC Images Upload Section */
        .nrc-images-section {
            margin-bottom: 20px;
        }

        .nrc-images-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .nrc-upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .nrc-upload-box {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 25px 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: #f8f9fa;
            height: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .nrc-upload-box:hover {
            border-color: #8f0e0e;
            background-color: #fff;
        }

        .nrc-upload-box.dragover {
            border-color: #8f0e0e;
            background-color: #f8f9fa;
        }

        .nrc-upload-box.active {
            border-color: #8f0e0e;
            background-color: #f0f7ff;
        }

        .nrc-image-label {
            font-weight: 600;
            margin-bottom: 10px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nrc-image-label i {
            color: #8f0e0e;
        }

        .nrc-upload-icon {
            font-size: 2.5rem;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .nrc-upload-text {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .nrc-upload-note {
            font-size: 0.8rem;
            color: #6c757d;
        }

        /* NRC Image Preview */
        .nrc-image-preview {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        .nrc-image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .nrc-remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            z-index: 2;
        }

        .nrc-remove-btn:hover {
            background: rgba(0, 0, 0, 0.9);
        }

        .nrc-input-hidden {
            display: none;
        }

        .nrc-input-group {
            margin-bottom: 5px;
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
            .phone-input-group {
                flex-direction: column;
            }
            
            .country-code {
                width: 100%;
            }

            .nrc-upload-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        .progress-bar {
            background-color: #8f0e0e;
            height: 5px;
            width: 33%;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Error message styling */
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 10px 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .invalid-feedback {
            display: block;
            width: 100%;
            margin-top: -10px;
            margin-bottom: 15px;
            font-size: 0.875em;
            color: #dc3545;
        }

        .is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .password-strength {
            margin-top: 5px;
            margin-bottom: 15px;
            font-size: 0.875em;
        }

        .strength-weak { color: #dc3545; }
        .strength-medium { color: #fd7e14; }
        .strength-strong { color: #198754; }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e9ecef;
            color: #2c3e50;
        }

        .nrc-format {
            font-size: 0.875em;
            color: #6c757d;
            margin-top: 5px;
        }

        /* Password error highlight */
        .password-error {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 5px;
            display: none;
        }

        .password-error.show {
            display: block;
        }

        /* Real-time validation feedback */
        .validation-feedback {
            font-size: 0.8rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .validation-feedback.valid {
            color: #28a745;
        }

        .validation-feedback.invalid {
            color: #dc3545;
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
        <div class="row justify-content-end">
            <div class="col-md-6">
                <div class="login-container">
                    <!-- Registration Form Section -->
                    <div class="form-column">
                        <div class="form-container">
                            <h2 class="mb-4 fw-bold">Merchant Registration</h2>
                            <div class="progress-bar"></div>
                            <p class="text-muted mb-4">Step 1: Personal Information</p>

                            <!-- Display Validation Errors -->
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            
                            <!-- Success Message from Step 1 -->
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            
                            <!-- Merchant Registration Form Step 1 -->
                            <form method="POST" action="{{ route('merchant.register.step1') }}" enctype="multipart/form-data" id="registrationForm">
                                @csrf
                                
                                <div class="form-row">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" 
                                           placeholder="Enter your full name" required autofocus>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-row">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="number" class="form-control @error('age') is-invalid @enderror" 
                                           id="age" name="age" value="{{ old('age') }}" 
                                           placeholder="Enter your age (must be 18 or older)" min="18" max="100" required>
                                    @error('age')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-row">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" 
                                              id="address" name="address" rows="3" 
                                              placeholder="Enter your complete address" required>{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-row">
                                    <label for="nrc" class="form-label">NRC Number</label>
                                    <input type="text" class="form-control @error('nrc') is-invalid @enderror" 
                                           id="nrc" name="nrc" value="{{ old('nrc') }}" 
                                           placeholder="e.g., 1/BAMANA(N)89....." required>
                                    <div class="nrc-format">Format: Number/Township(Type)Number (e.g., 1/BAMANA(N)098876)</div>
                                    @error('nrc')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <!-- NRC Images Section -->
                                <div class="nrc-images-section">
                                    <div class="nrc-images-title">NRC Images Upload</div>
                                    
                                    <div class="nrc-upload-grid">
                                        <!-- Left Box - NRC Front Image -->
                                        <div class="nrc-upload-box" id="nrcFrontBox" data-type="front">
                                            <div class="nrc-image-label">
                                                <i class="fas fa-id-card"></i> NRC Front Side
                                            </div>
                                            <div class="nrc-upload-icon">
                                                <i class="fas fa-file-image"></i>
                                            </div>
                                            <div class="nrc-upload-text">Click or drag to upload</div>
                                            <div class="nrc-upload-note">PNG, JPG up to 2MB</div>
                                            
                                            <input type="file" class="nrc-input-hidden" id="nrc_front_image" 
                                                   name="nrc_images[]" accept="image/*" required>
                                            <input type="hidden" name="nrc_image_types[]" value="front">
                                            
                                            <!-- Preview Container -->
                                            <div class="nrc-image-preview" id="nrcFrontPreview"></div>
                                        </div>

                                        <!-- Right Box - NRC Back Image -->
                                        <div class="nrc-upload-box" id="nrcBackBox" data-type="back">
                                            <div class="nrc-image-label">
                                                <i class="fas fa-id-card-alt"></i> NRC Back Side
                                            </div>
                                            <div class="nrc-upload-icon">
                                                <i class="fas fa-file-image"></i>
                                            </div>
                                            <div class="nrc-upload-text">Click or drag to upload</div>
                                            <div class="nrc-upload-note">PNG, JPG up to 2MB</div>
                                            
                                            <input type="file" class="nrc-input-hidden" id="nrc_back_image" 
                                                   name="nrc_images[]" accept="image/*" required>
                                            <input type="hidden" name="nrc_image_types[]" value="back">
                                            
                                            <!-- Preview Container -->
                                            <div class="nrc-image-preview" id="nrcBackPreview"></div>
                                        </div>
                                    </div>

                                    <div class="nrc-input-group">
                                        @error('nrc_images')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        @error('nrc_images.*')
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" 
                                           placeholder="Enter your email" required>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="form-row">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <div class="phone-input-group">
                                        <select class="form-control country-code @error('phone_country_code') is-invalid @enderror" 
                                                name="phone_country_code" required>
                                            <option value="+95" {{ old('phone_country_code', '+95') == '+95' ? 'selected' : '' }}>+95 (MM)</option>
                                            <option value="+66" {{ old('phone_country_code') == '+66' ? 'selected' : '' }}>+66 (TH)</option>
                                            <option value="+60" {{ old('phone_country_code') == '+60' ? 'selected' : '' }}>+60 (MY)</option>
                                            <option value="+65" {{ old('phone_country_code') == '+65' ? 'selected' : '' }}>+65 (SG)</option>
                                            <option value="+1" {{ old('phone_country_code') == '+1' ? 'selected' : '' }}>+1 (US)</option>
                                        </select>
                                        <input type="tel" class="form-control phone-number @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" value="{{ old('phone') }}" 
                                               placeholder="9xxxxxxxxxxxx" required>
                                    </div>
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    @error('phone_country_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                
                                <div class="form-row">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="password-input-group">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" placeholder="Create a password (e.g., Pw123!@#)" required
                                               onkeyup="validatePassword(this.value)">
                                        <button type="button" class="password-toggle" id="togglePassword">
                                            <i class="far fa-eye"></i>
                                        </button>
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    
                                    <!-- Password Requirements -->
                                    <div class="password-requirements">
                                        <h6>Password must contain:</h6>
                                        <ul class="requirement-list">
                                            <li>
                                                <span class="requirement-icon pending" id="lengthIcon">
                                                    <i class="fas fa-times"></i>
                                                </span>
                                                <span class="requirement-text pending" id="lengthText">
                                                    At least 8 characters
                                                </span>
                                            </li>
                                            <li>
                                                <span class="requirement-icon pending" id="uppercaseIcon">
                                                    <i class="fas fa-times"></i>
                                                </span>
                                                <span class="requirement-text pending" id="uppercaseText">
                                                    At least one uppercase letter (A-Z)
                                                </span>
                                            </li>
                                            <li>
                                                <span class="requirement-icon pending" id="lowercaseIcon">
                                                    <i class="fas fa-times"></i>
                                                </span>
                                                <span class="requirement-text pending" id="lowercaseText">
                                                    At least one lowercase letter (a-z)
                                                </span>
                                            </li>
                                            <li>
                                                <span class="requirement-icon pending" id="numberIcon">
                                                    <i class="fas fa-times"></i>
                                                </span>
                                                <span class="requirement-text pending" id="numberText">
                                                    At least one number (0-9)
                                                </span>
                                            </li>
                                            <li>
                                                <span class="requirement-icon pending" id="symbolIcon">
                                                    <i class="fas fa-times"></i>
                                                </span>
                                                <span class="requirement-text pending" id="symbolText">
                                                    At least one special character (!@#$%^&*)
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                    
                                    <div id="password-strength" class="password-strength"></div>
                                    <div id="password-error" class="password-error"></div>
                                </div>
                                
                                <div class="form-row">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <div class="password-input-group">
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" 
                                               placeholder="Confirm your password" required>
                                        <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                            <i class="far fa-eye"></i>
                                        </button>
                                    </div>
                                    <div id="confirm-error" class="password-error"></div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3 fw-bold" id="submitBtn">Next: Shop & Business Information</button>
                                
                                <div class="text-center">
                                    <p>Already have an account? <a href="{{ route('merchant.login') }}" class="text-decoration-none fw-bold">Log in</a></p>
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
            // Password toggle functionality
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');
            
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
            });

            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            const confirmPassword = document.getElementById('password_confirmation');
            
            toggleConfirmPassword.addEventListener('click', function() {
                const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
                confirmPassword.setAttribute('type', type);
                this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
            });

            // NRC Images Upload Functionality
            const nrcFrontBox = document.getElementById('nrcFrontBox');
            const nrcBackBox = document.getElementById('nrcBackBox');
            const nrcFrontInput = document.getElementById('nrc_front_image');
            const nrcBackInput = document.getElementById('nrc_back_image');
            const nrcFrontPreview = document.getElementById('nrcFrontPreview');
            const nrcBackPreview = document.getElementById('nrcBackPreview');

            // Setup upload box
            function setupUploadBox(box, input, preview) {
                // Click to upload
                box.addEventListener('click', (e) => {
                    if (!e.target.closest('.nrc-remove-btn')) {
                        input.click();
                    }
                });

                // Drag and drop
                box.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    box.classList.add('dragover');
                });

                box.addEventListener('dragleave', () => {
                    box.classList.remove('dragover');
                });

                box.addEventListener('drop', (e) => {
                    e.preventDefault();
                    box.classList.remove('dragover');
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        handleImageUpload(files[0], input, preview, box);
                    }
                });

                // File input change
                input.addEventListener('change', (e) => {
                    if (e.target.files.length > 0) {
                        handleImageUpload(e.target.files[0], input, preview, box);
                    }
                });
            }

            // Handle image upload and preview
            function handleImageUpload(file, input, preview, box) {
                // Validate file type
                if (!file.type.match('image.*')) {
                    alert('Please upload an image file (JPEG, PNG, GIF)');
                    return;
                }

                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size should be less than 2MB');
                    return;
                }

                const reader = new FileReader();
                
                reader.onload = (e) => {
                    // Clear previous preview
                    preview.innerHTML = '';
                    
                    // Create image element
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'NRC Preview';
                    
                    // Create remove button
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'nrc-remove-btn';
                    removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                    
                    removeBtn.addEventListener('click', (event) => {
                        event.stopPropagation();
                        preview.innerHTML = '';
                        input.value = '';
                        box.classList.remove('active');
                    });
                    
                    // Add elements to preview
                    preview.appendChild(img);
                    preview.appendChild(removeBtn);
                    
                    // Add active class to box
                    box.classList.add('active');
                };
                
                reader.readAsDataURL(file);
            }

            // Setup both upload boxes
            setupUploadBox(nrcFrontBox, nrcFrontInput, nrcFrontPreview);
            setupUploadBox(nrcBackBox, nrcBackInput, nrcBackPreview);

            // NRC format validation
            document.getElementById('nrc').addEventListener('input', function(e) {
                const nrcRegex = /^[0-9]+\/[A-Za-z]+\([A-Za-z]\)[0-9]+$/;
                if (e.target.value && !nrcRegex.test(e.target.value)) {
                    e.target.classList.add('is-invalid');
                } else {
                    e.target.classList.remove('is-invalid');
                }
            });

            // Form validation for NRC images
            const form = document.getElementById('registrationForm');
            form.addEventListener('submit', function(e) {
                const nrcFrontHasFile = nrcFrontInput.files.length > 0;
                const nrcBackHasFile = nrcBackInput.files.length > 0;
                
                if (!nrcFrontHasFile || !nrcBackHasFile) {
                    e.preventDefault();
                    alert('Please upload both NRC front and back images');
                    return false;
                }
                
                // Validate password before submit
                if (!validatePasswordOnSubmit()) {
                    e.preventDefault();
                    return false;
                }
                
                // All validations passed
                return true;
            });

            // Real-time password confirmation validation
            const confirmPasswordField = document.getElementById('password_confirmation');
            if (confirmPasswordField) {
                confirmPasswordField.addEventListener('input', function() {
                    validatePasswordConfirmation();
                });
            }
        });

        // Password strength checker and requirement validation
        function validatePassword(password) {
            // Check each requirement
            const hasMinLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSymbol = /[!@#$%^&*]/.test(password);
            
            // Update length requirement
            updateRequirement('length', hasMinLength, password.length >= 8 ? 
                'At least 8 characters ✓' : 'At least 8 characters');
            
            // Update uppercase requirement
            updateRequirement('uppercase', hasUppercase, hasUppercase ? 
                'At least one uppercase letter (A-Z) ✓' : 'At least one uppercase letter (A-Z)');
            
            // Update lowercase requirement
            updateRequirement('lowercase', hasLowercase, hasLowercase ? 
                'At least one lowercase letter (a-z) ✓' : 'At least one lowercase letter (a-z)');
            
            // Update number requirement
            updateRequirement('number', hasNumber, hasNumber ? 
                'At least one number (0-9) ✓' : 'At least one number (0-9)');
            
            // Update symbol requirement
            updateRequirement('symbol', hasSymbol, hasSymbol ? 
                'At least one special character (!@#$%^&*) ✓' : 'At least one special character (!@#$%^&*)');
            
            // Update overall password strength
            checkPasswordStrength(password);
            
            // Validate password confirmation in real-time
            validatePasswordConfirmation();
        }

        function updateRequirement(type, isValid, message) {
            const icon = document.getElementById(`${type}Icon`);
            const text = document.getElementById(`${type}Text`);
            
            if (isValid) {
                icon.className = 'requirement-icon valid';
                icon.innerHTML = '<i class="fas fa-check"></i>';
                text.className = 'requirement-text valid';
                text.textContent = message;
            } else {
                icon.className = 'requirement-icon invalid';
                icon.innerHTML = '<i class="fas fa-times"></i>';
                text.className = 'requirement-text invalid';
                text.textContent = message;
            }
        }

        function checkPasswordStrength(password) {
            const strengthText = document.getElementById('password-strength');
            if (!strengthText) return;
            
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[!@#$%^&*]+/)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                case 2:
                    strengthText.innerHTML = 'Password strength: <span class="strength-weak">Weak</span>';
                    break;
                case 3:
                case 4:
                    strengthText.innerHTML = 'Password strength: <span class="strength-medium">Medium</span>';
                    break;
                case 5:
                    strengthText.innerHTML = 'Password strength: <span class="strength-strong">Strong</span>';
                    break;
            }
        }

        function validatePasswordOnSubmit() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const errorDiv = document.getElementById('password-error');
            const confirmErrorDiv = document.getElementById('confirm-error');
            
            // Reset errors
            if (errorDiv) {
                errorDiv.className = 'password-error';
                errorDiv.textContent = '';
            }
            if (confirmErrorDiv) {
                confirmErrorDiv.className = 'password-error';
                confirmErrorDiv.textContent = '';
            }
            
            // Check password requirements
            const hasMinLength = password.length >= 8;
            const hasUppercase = /[A-Z]/.test(password);
            const hasLowercase = /[a-z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            const hasSymbol = /[!@#$%^&*]/.test(password);
            
            let errorMessages = [];
            
            if (!hasMinLength) {
                errorMessages.push('Password must be at least 8 characters long');
            }
            if (!hasUppercase) {
                errorMessages.push('Password must contain at least one uppercase letter (A-Z)');
            }
            if (!hasLowercase) {
                errorMessages.push('Password must contain at least one lowercase letter (a-z)');
            }
            if (!hasNumber) {
                errorMessages.push('Password must contain at least one number (0-9)');
            }
            if (!hasSymbol) {
                errorMessages.push('Password must contain at least one special character (!@#$%^&*)');
            }
            
            if (errorMessages.length > 0 && errorDiv) {
                errorDiv.className = 'password-error show';
                errorDiv.innerHTML = '<strong>Password requirements not met:</strong><ul style="margin-top:5px;margin-bottom:0;padding-left:20px;">' +
                    errorMessages.map(msg => `<li>${msg}</li>`).join('') + '</ul>';
                return false;
            }
            
            // Check password confirmation
            if (password !== confirmPassword && confirmErrorDiv) {
                confirmErrorDiv.className = 'password-error show';
                confirmErrorDiv.textContent = 'Passwords do not match';
                return false;
            }
            
            return true;
        }

        function validatePasswordConfirmation() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const confirmErrorDiv = document.getElementById('confirm-error');
            
            if (!confirmErrorDiv) return;
            
            if (confirmPassword === '') {
                confirmErrorDiv.className = 'password-error';
                confirmErrorDiv.textContent = '';
                return;
            }
            
            if (password !== confirmPassword) {
                confirmErrorDiv.className = 'password-error show';
                confirmErrorDiv.textContent = 'Passwords do not match';
            } else {
                confirmErrorDiv.className = 'password-error';
                confirmErrorDiv.textContent = '';
            }
        }

        // Initialize password validation on page load
        document.addEventListener('DOMContentLoaded', function() {
            const passwordField = document.getElementById('password');
            if (passwordField && passwordField.value) {
                validatePassword(passwordField.value);
            }
        });
    </script>
</body>
</html>