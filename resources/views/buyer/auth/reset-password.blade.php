@extends('buyer.layouts.auth-components')

@section('title', 'Reset Password - BShop')

@section('auth-header')
<i class="fas fa-key text-indigo-600 text-4xl mb-4"></i>
<h2 class="text-2xl font-bold text-gray-900">Reset Your Password</h2>
<p class="mt-2 text-sm text-gray-600">
    Enter your new password below.
</p>
@endsection

@section('auth-body')
<form method="POST" action="{{ route('buyer.password.store') }}" class="space-y-6">
    @csrf
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
            Email Address
        </label>
        <input 
            id="email" 
            name="email" 
            type="email" 
            required 
            class="form-control @error('email') is-invalid @enderror"
            placeholder="Enter your email address"
            value="{{ old('email', $request->email) }}"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
            New Password
        </label>
        <div class="password-input-group">
            <input 
                id="password" 
                name="password" 
                type="password" 
                required 
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Enter new password"
            >
            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                <i class="far fa-eye"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
            Confirm New Password
        </label>
        <div class="password-input-group">
            <input 
                id="password_confirmation" 
                name="password_confirmation" 
                type="password" 
                required 
                class="form-control"
                placeholder="Confirm new password"
            >
            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                <i class="far fa-eye"></i>
            </button>
        </div>
    </div>

    <div>
        <button type="submit" class="btn btn-danger w-100">
            <i class="fas fa-sync-alt mr-2"></i>
            Reset Password
        </button>
    </div>

    <div class="text-center">
        <a href="{{ route('buyer.login') }}" class="text-sm text-indigo-600 hover:text-indigo-500 text-decoration-none">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Login
        </a>
    </div>
</form>
@endsection

@section('auth-help-text')
<div class="text-center mt-4 text-sm text-gray-600">
    {{-- <p>Need help? 
        <a href="mailto:support@bshop.com" class="font-medium text-indigo-600 hover:text-indigo-500 text-decoration-none">
            Contact Support
        </a>
    </p> --}}
</div>
@endsection

@section('auth-scripts')
<script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = field.parentNode.querySelector('i');
        
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection