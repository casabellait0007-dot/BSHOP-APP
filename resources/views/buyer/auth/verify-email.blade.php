@extends('buyer.layouts.auth-components')

@section('title', 'Verify Email Address - BShop')

@section('auth-header')
<i class="fas fa-envelope text-red-600 text-5xl mb-4"></i>
<h2 class="text-2xl font-bold text-gray-900">Verify Your Email Address</h2>
<p class="mt-2 text-sm text-gray-600">
    Please verify your email address to access your account
</p>
@endsection

@section('auth-body')
<div class="text-center mb-6">
    <p class="text-sm text-gray-600 mb-4">
        We've sent a verification link to your email address: 
        <strong class="text-indigo-600">{{ Auth::user()->email }}</strong>
    </p>
    
    <p class="text-sm text-gray-600 mb-6">
        Please check your email and click the verification link to activate your account. 
        If you didn't receive the email, click the button below to resend.
    </p>

    <!-- Resend Verification Email Form -->
    <form method="POST" action="{{ route('buyer.verification.send') }}" class="mb-4">
        @csrf
        <button type="submit" class="btn btn-danger w-100 py-3">
            <i class="fas fa-redo-alt mr-2"></i>
            Resend Verification Email
        </button>
    </form>

    <!-- Status Messages -->
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle mr-2"></i>
            A new verification link has been sent to your email address.
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Additional Options -->
    <div class="space-y-3 border-t pt-4">
        <!-- Update Email Form -->
        <form method="POST" action="{{ route('buyer.verification.update-email') }}" class="space-y-3">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1 text-left">
                    Update Email Address
                </label>
                <input 
                    id="email" 
                    name="email" 
                    type="email" 
                    required 
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="Enter new email address"
                    value="{{ old('email', Auth::user()->email) }}"
                >
                @error('email')
                    <div class="invalid-feedback text-left">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-outline-secondary w-100">
                <i class="fas fa-envelope mr-2"></i>
                Update Email & Resend Verification
            </button>
        </form>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('buyer.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Logout
            </button>
        </form>

        <!-- Back to Home -->
        <div class="text-center">
            <a href="{{ route('home') }}" class="text-sm text-indigo-600 hover:text-indigo-500 text-decoration-none">
                <i class="fas fa-home mr-1"></i>
                Back to Home
            </a>
        </div>
    </div>
</div>
@endsection

@section('auth-help-text')
{{-- <div class="text-center mt-4 text-sm text-gray-600">
    <p>If you're having trouble receiving the email, please check your spam folder.</p>
</div> --}}
@endsection

@section('auth-scripts')
<script>
    // Auto-check for email verification every 10 seconds
    function checkEmailVerification() {
        fetch('{{ route("buyer.verification.check") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.verified) {
                window.location.href = '{{ route("buyer.dashboard") }}';
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Start checking every 10 seconds
    setInterval(checkEmailVerification, 10000);
</script>
@endsection