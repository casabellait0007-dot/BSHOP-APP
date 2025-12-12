@extends('buyer.layouts.auth-components')

@section('title', 'Forgot Password - BShop')

@section('auth-header')
<i class="fas fa-lock text-red-600 text-4xl mb-4"></i>
<h2 class="text-2xl font-bold text-gray-900">Forgot Your Password?</h2>
<p class="mt-2 text-sm text-gray-600">
    Enter your email address and we'll send you a link to reset your password.
</p>
@endsection

@section('auth-body')
@if (session('status'))
    <div class="alert alert-success mb-4">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('buyer.password.email') }}" class="space-y-6">
    @csrf
    
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
            Email Address
        </label>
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

    <div>
        <button type="submit" class="btn btn-danger w-100">
            <i class="fas fa-paper-plane mr-2"></i>
            Send Reset Link
        </button>
    </div>

    <div class="text-center">
        <a href="{{ route('buyer.login') }}" class="text-sm text-red-800 hover:text-red-500 text-decoration-none">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Login
        </a>
    </div>
</form>
@endsection

@section('auth-help-text')
{{-- <div class="text-center mt-4 text-sm text-gray-600">
    <p>Need help? 
        <a href="mailto:support@bshop.com" class="font-medium text-indigo-600 hover:text-indigo-500 text-decoration-none">
            Contact Support
        </a>
    </p>
</div> --}}
@endsection