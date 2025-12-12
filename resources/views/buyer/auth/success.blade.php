@extends('buyer.layouts.auth')

@section('title', 'Registration Successful - BShop')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .success-container {
        text-align: center;
        padding: 2rem;
    }
</style>
@endsection

@section('content')
<div class="success-container">
    <!-- SweetAlert2 will handle the display -->
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Registration Successful!',
            html: `
                <div class="text-center">
                    <i class="fas fa-check-circle text-green-500 text-6xl mb-4"></i>
                    <p class="text-lg text-gray-700 mb-4">
                        Thank you for registering with BShop! Your account has been created successfully.
                    </p>
                    <p class="text-sm text-gray-600 mb-6">
                        Please verify your email address to complete your registration and access all features.
                    </p>
                </div>
            `,
            icon: 'success',
            confirmButtonText: 'Continue to Email Verification',
            confirmButtonColor: '#3B82F6',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showCancelButton: false,
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('buyer.verification.notice') }}";
            }
        });

        // Auto-redirect after 5 seconds if user doesn't click
        setTimeout(function() {
            window.location.href = "{{ route('buyer.verification.notice') }}";
        }, 5000);
    });
</script>
@endsection