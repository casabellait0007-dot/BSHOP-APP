@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Buyer Details</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.buyers.index') }}">Buyers</a></li>
                            <li class="breadcrumb-item active">{{ $buyer->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.buyers.edit', $buyer) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('main.buyers.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>

            <!-- Success Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Left Column - Buyer Info -->
                <div class="col-md-8">
                    <!-- Buyer Overview -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Buyer Overview</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    @if($buyer->image)
                                        <img src="{{ $buyer->profile_image }}" alt="{{ $buyer->name }}" 
                                             class="img-thumbnail rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                                        <p class="text-muted mb-1">
                                            <small>Image Path: /storage_uploads/buyers/{{ $buyer->image }}</small>
                                        </p>
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                             style="width: 120px; height: 120px;">
                                            <i class="fas fa-user text-white fa-3x"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="status-badge mb-3">
                                        <span class="badge 
                                            @if($buyer->status == 'active') bg-success
                                            @elseif($buyer->status == 'inactive') bg-warning
                                            @elseif($buyer->status == 'suspended') bg-danger
                                            @endif fs-6">
                                            {{ ucfirst($buyer->status) }}
                                        </span>
                                        @if($buyer->email_verified_at)
                                            <span class="badge bg-success mt-1">Email Verified</span>
                                        @else
                                            <span class="badge bg-danger mt-1">Email Not Verified</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <h3 class="text-primary">{{ $buyer->name }}</h3>
                                    <p class="text-muted mb-3">ID: {{ $buyer->id }}</p>
    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ $buyer->email }}</p>
                                            <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong> {{ $buyer->phone_country_code }} {{ $buyer->phone }}</p>
                                            <p><strong><i class="fas fa-user-tag me-2"></i>User Type:</strong> 
                                                <span class="badge 
                                                    @if($buyer->usertype == 'premium-user') bg-info
                                                    @elseif($buyer->usertype == 'seller') bg-warning
                                                    @else bg-secondary
                                                    @endif">
                                                    {{ ucfirst(str_replace('-', ' ', $buyer->usertype)) }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-shield-alt me-2"></i>Role:</strong> 
                                                <span class="badge bg-primary">
                                                    {{ ucfirst($buyer->getRoleNames()->first() ?? 'No Role') }}
                                                </span>
                                            </p>
                                            <p><strong><i class="fas fa-calendar me-2"></i>Registered:</strong> {{ $buyer->created_at->format('M d, Y') }}</p>
                                            <p><strong><i class="fas fa-sync me-2"></i>Last Updated:</strong> {{ $buyer->updated_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <p><strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong></p>
                                        <p class="mb-0">{{ $buyer->address ?: 'No address provided.' }}</p>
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
                                        @if($buyer->email_verified_at)
                                            <span class="badge bg-success">Verified</span>
                                            <small class="d-block text-muted">Verified on: {{ $buyer->email_verified_at->format('M d, Y h:i A') }}</small>
                                        @else
                                            <span class="badge bg-danger">Not Verified</span>
                                            <small class="d-block text-muted">Email verification pending</small>
                                        @endif
                                    </p>
                                    <p><strong><i class="fas fa-user-shield me-2"></i>Account Status:</strong> 
                                        @if($buyer->status == 'active')
                                            <span class="badge bg-success">Active</span>
                                            <small class="d-block text-muted">Account is active and can use all features</small>
                                        @elseif($buyer->status == 'inactive')
                                            <span class="badge bg-warning">Inactive</span>
                                            <small class="d-block text-muted">Account is inactive</small>
                                        @else
                                            <span class="badge bg-danger">Suspended</span>
                                            <small class="d-block text-muted">Account is suspended</small>
                                        @endif
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-clock me-2"></i>Account Created:</strong> {{ $buyer->created_at->format('M d, Y h:i A') }}</p>
                                    <p><strong><i class="fas fa-history me-2"></i>Last Login:</strong> 
                                        {{ $buyer->last_login_at ? $buyer->last_login_at->format('M d, Y h:i A') : 'Never logged in' }}
                                    </p>
                                    <p><strong><i class="fas fa-user-plus me-2"></i>User Since:</strong> {{ $buyer->created_at->diffForHumans() }}</p>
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
                                <!-- Toggle Status -->
                                <form action="{{ route('main.buyers.toggle-status', $buyer) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn {{ $buyer->status == 'active' ? 'btn-warning' : 'btn-success' }}">
                                        <i class="fas {{ $buyer->status == 'active' ? 'fa-ban' : 'fa-check' }} me-1"></i>
                                        {{ $buyer->status == 'active' ? 'Deactivate Account' : 'Activate Account' }}
                                    </button>
                                </form>

                                <!-- Toggle Email Verification -->
                                <form action="{{ route('main.buyers.verify-email', $buyer) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn {{ $buyer->email_verified_at ? 'btn-warning' : 'btn-success' }}">
                                        <i class="fas {{ $buyer->email_verified_at ? 'fa-envelope-open' : 'fa-envelope' }} me-1"></i>
                                        {{ $buyer->email_verified_at ? 'Unverify Email' : 'Verify Email' }}
                                    </button>
                                </form>

                                <!-- Send Message -->
                                <a href="mailto:{{ $buyer->email }}" class="btn btn-outline-primary">
                                    <i class="fas fa-envelope me-1"></i> Send Email
                                </a>

                                <!-- View Orders (if applicable) -->
                                <a href="#" class="btn btn-outline-info">
                                    <i class="fas fa-shopping-cart me-1"></i> View Orders
                                </a>

                                <!-- View Activity Log -->
                                <a href="#" class="btn btn-outline-secondary">
                                    <i class="fas fa-history me-1"></i> View Activity Log
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Account Statistics -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Account Statistics</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                    <span><i class="fas fa-shopping-cart text-primary me-2"></i>Total Orders</span>
                                    <span class="badge bg-primary rounded-pill">0</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                    <span><i class="fas fa-star text-warning me-2"></i>Reviews Given</span>
                                    <span class="badge bg-warning rounded-pill">0</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                    <span><i class="fas fa-heart text-danger me-2"></i>Wishlist Items</span>
                                    <span class="badge bg-danger rounded-pill">0</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                    <span><i class="fas fa-comment text-info me-2"></i>Support Tickets</span>
                                    <span class="badge bg-info rounded-pill">0</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-2">
                                    <span><i class="fas fa-credit-card text-success me-2"></i>Total Spent</span>
                                    <span class="badge bg-success rounded-pill">$0.00</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.status-badge .badge {
    font-size: 0.9rem;
    padding: 0.5rem 1rem;
}

.card {
    border: 1px solid #e3e6f0;
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.card-header.bg-white {
    border-bottom: 1px solid #e3e6f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
}

.list-group-item {
    background-color: transparent;
}

.badge {
    font-size: 0.75em;
    font-weight: 500;
}

.btn-group .btn {
    border-radius: 6px;
}

.alert {
    border: none;
    border-radius: 8px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts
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