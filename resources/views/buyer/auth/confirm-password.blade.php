@extends('buyer.layouts.auth-components')

@section('title', 'Confirm Password - BShop')

@section('auth-header')
<i class="fas fa-shield-alt text-indigo-600 text-4xl mb-4"></i>
<h2 class="text-2xl font-bold text-gray-900">Confirm Your Password</h2>
<p class="mt-2 text-sm text-gray-600">
    This is a secure area of the application. Please confirm your password before continuing.
</p>
@endsection

@section('auth-body')
<form method="POST" action="{{ route('buyer.password.confirm') }}" class="space-y-6">
    @csrf

    <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
            Password
        </label>
        <div class="password-input-group">
            <input 
                id="password" 
                name="password" 
                type="password" 
                required 
                autocomplete="current-password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Enter your password"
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
        <button type="submit" class="btn btn-primary w-100">
            <i class="fas fa-check mr-2"></i>
            Confirm Password
        </button>
    </div>

    <div class="text-center">
        <a href="{{ route('buyer.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-500 text-decoration-none">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Dashboard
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