@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Admin User Details</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.users.index') }}">Admin Users</a></li>
                            <li class="breadcrumb-item active">{{ $user->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.users.edit', $user) }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('main.users.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Left Column - User Info -->
                <div class="col-md-8">
                    <!-- User Overview -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Admin Overview</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    @if($user->image)
                                        <img src="{{ $user->image_url }}" alt="{{ $user->name }}" 
                                             class="img-thumbnail rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                             style="width: 120px; height: 120px;">
                                            <i class="fas fa-user text-white fa-3x"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="status-badge mb-3">
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success fs-6">Email Verified</span>
                                        @else
                                            <span class="badge bg-danger fs-6">Email Not Verified</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <h3 class="text-primary">{{ $user->name }}</h3>
                                    <p class="text-muted mb-3">Admin ID: {{ $user->id }}</p>
    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ $user->email }}</p>
                                            <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong> {{ $user->phone_country_code }} {{ $user->phone }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-shield-alt me-2"></i>Roles:</strong> 
                                                @foreach($user->roles as $role)
                                                    <span class="badge bg-primary me-1">
                                                        {{ ucfirst($role->name) }}
                                                    </span>
                                                @endforeach
                                            </p>
                                            <p><strong><i class="fas fa-calendar me-2"></i>Registered:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <p><strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong></p>
                                        <p class="mb-0">{{ $user->address ?: 'No address provided.' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Account Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-envelope me-2"></i>Email Status:</strong> 
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success">Verified</span>
                                            <small class="d-block text-muted">Verified on: {{ $user->email_verified_at->format('M d, Y h:i A') }}</small>
                                        @else
                                            <span class="badge bg-danger">Not Verified</span>
                                            <small class="d-block text-muted">Email verification pending</small>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-clock me-2"></i>Account Created:</strong> {{ $user->created_at->format('M d, Y h:i A') }}</p>
                                    <p><strong><i class="fas fa-history me-2"></i>Last Updated:</strong> {{ $user->updated_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Actions & Stats -->
                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <!-- Toggle Email Verification -->
                                <form action="{{ route('main.users.toggle-status', $user) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn {{ $user->email_verified_at ? 'btn-warning' : 'btn-success' }}">
                                        <i class="fas {{ $user->email_verified_at ? 'fa-envelope-open' : 'fa-envelope' }} me-1"></i>
                                        {{ $user->email_verified_at ? 'Unverify Email' : 'Verify Email' }}
                                    </button>
                                </form>

                                <!-- Send Email -->
                                <a href="mailto:{{ $user->email }}" class="btn btn-outline-primary">
                                    <i class="fas fa-paper-plane me-1"></i> Send Email
                                </a>

                                <!-- Delete Admin (with confirmation) -->
                                <form action="{{ route('main.users.destroy', $user) }}" method="POST" class="d-grid" 
                                      onsubmit="return confirm('Are you sure you want to delete this admin user? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash me-1"></i> Delete Admin
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            setTimeout(() => bsAlert.close(), 5000);
        });
    }, 3000);
});
</script>
@endsection