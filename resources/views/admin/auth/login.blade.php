@extends('admin.layouts.auth')

@section('title', 'Login - Main_Admin')

@section('styles')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), 
                    url('/usercss/assets/images/bg/bg.png') no-repeat center center fixed;
        background-size: cover;
    }
    
    .login-container {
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
        margin-bottom: 20px;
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
    
    /* Remember me and forgot password row */
    .remember-forgot-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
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
        
        .remember-forgot-row {
            flex-direction: column;
            align-items: flex-start;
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
        margin-top: -15px;
        margin-bottom: 15px;
        font-size: 0.875em;
        color: #dc3545;
    }

    .is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
</style>
@endsection

@section('content')
<div class="container main-content">
    <div class="row justify-content-end">
        <div class="col-md-6">
            <div class="login-container">
                <!-- Login Form Section -->
                <div class="form-column">
                    <div class="form-container">
                        <h2 class="mb-4 fw-bold">Log in</h2>
                        
                        <!-- Display Success Message -->
                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif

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

                        <form method="POST" action="{{ route('main.login') }}">
                            @csrf
                            
                            <div class="form-row">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="Enter your email" required autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            
                            <div class="form-row">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" placeholder="Enter your password" required>
                                    <button type="button" class="password-toggle" id="togglePassword">
                                        <i class="far fa-eye"></i>
                                    </button>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>  
                            
                            <div class="remember-forgot-row">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember Me</label>
                                </div>
                                <a href="{{ route('main.password.request') }}" class="text-decoration-none  text-primary">Forgot Password?</a>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100 py-2 mb-3 fw-bold">Login</button>
                            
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
                                <p>Don't have an account? 
                                    <a href="{{ route('main.register') }}" class="text-decoration-none fw-bold text-primary">Sign up</a>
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
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        
        togglePassword.addEventListener('click', function() {
            // Toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle the eye icon
            this.innerHTML = type === 'password' ? '<i class="far fa-eye"></i>' : '<i class="far fa-eye-slash"></i>';
        });
    });
</script>
@endsection