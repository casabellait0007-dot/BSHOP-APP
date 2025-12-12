@extends('buyer.layouts.auth')

@section('styles')
<style>
    .auth-container {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        width: 100%;
        max-width: 400px;
    }
    
    .auth-header {
        padding: 2rem 2rem 1rem;
        text-align: center;
    }
    
    .auth-body {
        padding: 0 2rem 2rem;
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
    
    .invalid-feedback {
        display: block;
    }
    
    .is-invalid {
        border-color: #dc3545;
    }
    
    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }
</style>
@yield('auth-styles')
@endsection

@section('content')
<div class="auth-container">
    <div class="auth-header">
        @yield('auth-header')
    </div>
    
    <div class="auth-body">
        @yield('auth-body')
    </div>
</div>

@yield('auth-help-text')
@endsection

@section('scripts')
@yield('auth-scripts')
@endsection