@extends('admin.layouts.auth')

@section('title', 'Register - Main_Admin')

@section('styles')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('/usercss/assets/images/bg/bg.png') no-repeat center center fixed;
        background-size: cover;
    }
    
    .register-container {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
        margin: 2rem 0;
        width: 100%;
    }
    
    .form-container {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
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
    
    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
    }
    
    .form-row {
        margin-bottom: 20px;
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
    
    .main-content {
        flex: 1;
    }
    
    .form-column {
        padding: 40px;
        width: 100%;
    }
    
    /* Social buttons row */
    .social-buttons-row {
        display: flex;
        justify-content: space-between;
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
    
    @media (min-width: 768px) {
        .form-column {
            margin-left: auto;
            width: 100%;
        }
    }
    
    @media (max-width: 576px) {
        .social-buttons-row {
            flex-direction: column;
        }
        
        .btn-facebook, .btn-google {
            margin: 5px 0;
        }
        
        .phone-input-group {
            flex-direction: column;
        }
        
        .country-code {
            width: 100%;
        }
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
</style>
@endsection

@section('content')
<div class="container main-content">
    <div class="row justify-content-end">
        <div class="col-md-6">
            <div class="register-container">
                <!-- Registration Form Section -->
                <div class="form-column">
                    <div class="form-container">
                        <h2 class="mb-4 fw-bold">Sign Up</h2>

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

                        <form method="POST" action="{{ route('main.register') }}">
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
                                            placeholder="Enter your phone number ( eg-9xxxxxxxxx )" required>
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
                                <label for="address" class="form-label">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="2" 
                                          placeholder="Enter your address" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-row">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Create a password" required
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

                            <div class="form-row">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" 
                                           id="terms" name="terms" {{ old('terms') ? 'checked' : '' }} required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-decoration-none">Terms and Conditions</a>
                                    </label>
                                    @error('terms')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100 py-2 mb-3 fw-bold" id="submitBtn">Submit</button>
                            
                            <div class="divider">
                                <span>OR</span>
                            </div>
                            
                            <!-- Social buttons in one row -->
                            <div class="social-buttons-row">
                                <a href="{{ route('auth.facebook') }}" class="btn btn-facebook">
                                    <i class="fab fa-facebook-f me-2"></i> Facebook
                                </a>
                                <a href="{{ route('auth.google') }}" class="btn btn-google">
                                    <i class="fab fa-google me-2"></i> Google
                                </a>
                            </div>
                            
                            <div class="text-center">
                                <p>Have an account? 
                                    <a href="{{ route('main.login') }}" class="text-decoration-none fw-bold">Log in</a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Password toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle for password field
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
        });

        // Toggle for confirm password field
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPassword = document.getElementById('password_confirmation');
        
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
        });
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
        
        // Add form validation
        const form = document.querySelector('form');
        const submitBtn = document.getElementById('submitBtn');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                if (!validatePasswordOnSubmit()) {
                    e.preventDefault();
                    return false;
                }
                
                // Disable submit button to prevent multiple submissions
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                }
                
                return true;
            });
        }
    });
</script>
@endsection