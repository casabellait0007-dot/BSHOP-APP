@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Admin Users Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Admin Users</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Admin
                    </a>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="fas fa-users text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Total Admins</p>
                                        <h4 class="card-title">{{ $users->total() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Verified</p>
                                        <h4 class="card-title">{{ $users->whereNotNull('email_verified_at')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="fas fa-shield-alt text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Super Admins</p>
                                        <h4 class="card-title">{{ $users->filter(function($user) {
                                            return $user->hasRole('super-admin');
                                        })->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="fas fa-user-tie text-info"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Admins</p>
                                        <h4 class="card-title">{{ $users->filter(function($user) {
                                            return $user->hasRole('admin');
                                        })->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="{{ route('main.users.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" name="search" id="search" class="form-control" 
                                           value="{{ request('search') }}" placeholder="Search by name, email, phone...">
                                </div>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <div class="form-group w-100">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-search me-1"></i> Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Admin Users Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Admin Users List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">Admin</th>
                                    <th class="px-3 py-2">Contact Info</th>
                                    <th class="px-3 py-2">Roles</th>
                                    <th class="px-3 py-2">Email Status</th>
                                    <th class="px-3 py-2">Registered</th>
                                    <th class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $user)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            @if($user->image)
                                                <img src="{{ $user->image_url }}" 
                                                     alt="{{ $user->name }}" 
                                                     class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                                <small class="text-muted">ID: {{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $user->email }}</small>
                                        <small class="text-muted">{{ $user->phone_country_code }} {{ $user->phone }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($user->roles as $role)
                                            <span class="badge 
                                                @if($role->name == 'super-admin') bg-danger
                                                @elseif($role->name == 'admin') bg-primary
                                                @elseif($role->name == 'moderator') bg-warning
                                                @elseif($role->name == 'support') bg-info
                                                @else bg-secondary
                                                @endif">
                                                {{ ucfirst($role->name) }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($user->email_verified_at)
                                            <span class="badge bg-success">Verified</span>
                                            <small class="d-block text-muted">{{ $user->email_verified_at->format('M d, Y') }}</small>
                                        @else
                                            <span class="badge bg-danger">Not Verified</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $user->created_at->format('M d, Y') }}</small>
                                        <small class="text-muted">{{ $user->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('main.users.show', $user) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View Details">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('main.users.edit', $user) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Admin">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>

                                            <!-- Toggle Email Verification -->
                                            <form action="{{ route('main.users.toggle-status', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm {{ $user->email_verified_at ? 'btn-warning' : 'btn-success' }} rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="{{ $user->email_verified_at ? 'Unverify Email' : 'Verify Email' }}">
                                                    @if($user->email_verified_at)
                                                        <i class="fas fa-envelope-open fa-xs"></i>
                                                    @else
                                                        <i class="fas fa-envelope fa-xs"></i>
                                                    @endif
                                                </button>
                                            </form>

                                            <!-- Delete Button -->
                                            <form action="{{ route('main.users.destroy', $user) }}" method="POST" 
                                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this admin user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete Admin">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No admin users found.</p>
                                        <a href="{{ route('main.users.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i> Add First Admin
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($users->hasPages())
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                            </div>
                            <nav>
                                {{ $users->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card-stats {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card-stats:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
}

.icon-big i {
    font-size: 2.5rem;
    opacity: 0.8;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.75em;
}

.table th {
    font-weight: 600;
    background-color: #f8f9fa;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            setTimeout(() => bsAlert.close(), 3000);
        });
    }, 3000);
});
</script>
@endsection