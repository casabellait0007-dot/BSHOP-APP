@extends('vendor.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>User Details
                </h5>
                <div class="d-flex gap-2">
                    <a href="{{ url('users') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-list me-1"></i> All Users
                    </a>
                    <a href="{{ url('users/'.$user->id.'/edit') }}" class="btn btn-outline-primary">
                        <i class="fas fa-edit me-1"></i> Edit User
                    </a>
                    <a href="{{ url('users') }}" class="btn btn-outline-danger">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Profile Image Section -->
                <div class="col-md-4 text-center">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <div class="position-relative d-inline-block">
                                <img src="{{ $user->image_url }}" 
                                     alt="{{ $user->name }}" 
                                     class="img-thumbnail rounded-circle mb-3"
                                     style="width: 200px; height: 200px; object-fit: cover;"
                                     onerror="this.onerror=null; this.src='{{ asset('admincsss/assets/img/profile.jpg') }}'">
                                @if(!$user->image_exists)
                                    <span class="position-absolute top-0 start-100 translate-middle p-2 bg-warning border border-light rounded-circle" 
                                          title="Default Image">
                                        <i class="fas fa-exclamation-triangle text-white"></i>
                                        <span class="visually-hidden">Default Image</span>
                                    </span>
                                @endif
                            </div>
                            <h4 class="fw-bold text-primary">{{ $user->name }}</h4>
                            <p class="text-muted mb-2">
                                <i class="fas fa-user-tag me-1"></i>
                                <span class="badge bg-info fs-6">{{ ucfirst($user->usertype) }}</span>
                            </p>
                            <p class="text-muted">
                                <i class="fas fa-envelope me-1"></i>{{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <!-- Quick Stats -->
                    <div class="card mt-4">
                        <div class="card-header bg-transparent">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar me-1"></i>User Statistics
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="border-end">
                                        <div class="h5 fw-bold text-primary">{{ $user->created_at->diffForHumans() }}</div>
                                        <small class="text-muted">Member Since</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div>
                                        <div class="h5 fw-bold text-success">{{ $user->roles->count() }}</div>
                                        <small class="text-muted">Roles Assigned</small>
                                    </div>
                                </div>
                            </div>
                            <div class="row text-center">
                                <div class="col-12">
                                    <div class="mt-2">
                                        <div class="h5 fw-bold text-info">
                                            {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                                        </div>
                                        <small class="text-muted">Email Status</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- User Details Section -->
                <div class="col-md-8">
                    <div class="card border-0">
                        <div class="card-header bg-transparent border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle text-primary me-2"></i>Basic Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-user text-primary me-1"></i>Full Name
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">{{ $user->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-envelope text-primary me-1"></i>Email Address
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-user-tag text-primary me-1"></i>User Type
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">
                                            <span class="badge bg-info fs-6">{{ ucfirst($user->usertype) }}</span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-phone text-primary me-1"></i>Phone Number
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">
                                            <i class="fas fa-flag me-1 text-success"></i>
                                            {{ $user->phone_country_code }} {{ $user->phone }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-address-card text-primary me-1"></i>Address
                                </label>
                                <p class="form-control-plaintext border-bottom pb-2">
                                    @if($user->address)
                                        {{ $user->address }}
                                    @else
                                        <span class="text-muted fst-italic">No address provided</span>
                                    @endif
                                </p>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-calendar-plus text-primary me-1"></i>Created At
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">
                                            {{ $user->created_at->format('M d, Y \a\t h:i A') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-muted">
                                            <i class="fas fa-calendar-check text-primary me-1"></i>Last Updated
                                        </label>
                                        <p class="form-control-plaintext border-bottom pb-2">
                                            {{ $user->updated_at->format('M d, Y \a\t h:i A') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Roles and Permissions Section -->
                    <div class="card mt-4">
                        <div class="card-header bg-transparent border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-key text-primary me-2"></i>Roles & Permissions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-user-tag text-primary me-1"></i>Assigned Roles
                                </label>
                                <div class="border rounded p-3 bg-light">
                                    @if (!empty($user->getRoleNames()))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($user->getRoleNames() as $rolename)
                                                <span class="badge bg-primary fs-6 p-2">
                                                    <i class="fas fa-user-shield me-1"></i>{{ $rolename }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-3">
                                            <i class="fas fa-user-times fa-2x mb-2"></i>
                                            <p class="mb-0">No roles assigned to this user</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-shield-alt text-primary me-1"></i>Direct Permissions
                                </label>
                                <div class="border rounded p-3 bg-light">
                                    @if ($user->permissions->count() > 0)
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($user->permissions as $permission)
                                                <span class="badge bg-success fs-6 p-2">
                                                    <i class="fas fa-check-circle me-1"></i>{{ $permission->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-2">
                                            <i class="fas fa-info-circle me-1"></i>
                                            No direct permissions assigned
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Status Section -->
                    <div class="card mt-4">
                        <div class="card-header bg-transparent border-bottom">
                            <h5 class="mb-0">
                                <i class="fas fa-user-check text-primary me-2"></i>Account Status
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4 mb-3">
                                    <div class="border-end">
                                        <div class="h4 mb-1">
                                            @if($user->email_verified_at)
                                                <i class="fas fa-check-circle text-success"></i>
                                            @else
                                                <i class="fas fa-times-circle text-danger"></i>
                                            @endif
                                        </div>
                                        <div class="fw-bold {{ $user->email_verified_at ? 'text-success' : 'text-danger' }}">
                                            {{ $user->email_verified_at ? 'Verified' : 'Not Verified' }}
                                        </div>
                                        <small class="text-muted">Email Verification</small>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="border-end">
                                        <div class="h4 mb-1">
                                            <i class="fas fa-user-clock text-info"></i>
                                        </div>
                                        <div class="fw-bold text-info">
                                            {{ $user->created_at->diffForHumans() }}
                                        </div>
                                        <small class="text-muted">Account Age</small>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div>
                                        <div class="h4 mb-1">
                                            <i class="fas fa-sync-alt text-warning"></i>
                                        </div>
                                        <div class="fw-bold text-warning">
                                            {{ $user->updated_at->diffForHumans() }}
                                        </div>
                                        <small class="text-muted">Last Updated</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 bg-light">
                        <div class="card-body text-center">
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                @can('update user')
                                <a href="{{ url('users/'.$user->id.'/edit') }}" class="btn btn-primary">
                                    <i class="fas fa-edit me-1"></i> Edit User
                                </a>
                                @endcan

                                @can('delete user')
                                <form action="{{ url('users/'.$user->id.'/delete') }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                        <i class="fas fa-trash me-1"></i> Delete User
                                    </button>
                                </form>
                                @endcan

                                <a href="{{ url('users') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-list me-1"></i> View All Users
                                </a>

                                <a href="javascript:history.back()" class="btn btn-outline-dark">
                                    <i class="fas fa-arrow-left me-1"></i> Go Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}
.form-control-plaintext {
    min-height: auto;
    padding: 0.375rem 0;
}
.border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
}
.badge {
    font-size: 0.75em;
}
</style>

<script>
// Add some interactive functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for delete action
    const deleteForm = document.querySelector('form[action*="delete"]');
    if (deleteForm) {
        deleteForm.addEventListener('submit', function(e) {
            if (!confirm('Are you absolutely sure you want to delete this user? This action cannot be undone and will permanently remove the user account.')) {
                e.preventDefault();
            }
        });
    }

    // Add loading state for buttons
    const buttons = document.querySelectorAll('button, a.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.type === 'submit' || this.href) {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Processing...';
                this.disabled = true;
                
                // Revert after 3 seconds if still on page (in case of error)
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 3000);
            }
        });
    });
});
</script>
@endsection