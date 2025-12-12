@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Buyers Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Buyers</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.buyers.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Buyer
                    </a>
                    <button type="button" class="btn btn-outline-secondary" id="exportBtn">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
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
                                        <p class="card-category">Total Buyers</p>
                                        <h4 class="card-title">{{ $buyers->total() }}</h4>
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
                                        <p class="card-category">Active</p>
                                        <h4 class="card-title">{{ $buyers->where('status', 'active')->count() }}</h4>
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
                                        <i class="fas fa-check-circle text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Verified Email</p>
                                        <h4 class="card-title">{{ $buyers->whereNotNull('email_verified_at')->count() }}</h4>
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
                                        <i class="fas fa-shopping-cart text-info"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Premium Users</p>
                                        <h4 class="card-title">{{ $buyers->where('usertype', 'premium-user')->count() }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form action="{{ route('main.buyers.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" name="search" id="search" class="form-control" 
                                           value="{{ request('search') }}" placeholder="Search by name, email, phone...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="usertype" class="form-label">User Type</label>
                                    <select name="usertype" id="usertype" class="form-control">
                                        <option value="">All Types</option>
                                        <option value="user" {{ request('usertype') == 'user' ? 'selected' : '' }}>Regular User</option>
                                        <option value="seller" {{ request('usertype') == 'seller' ? 'selected' : '' }}>Seller</option>
                                        <option value="premium-user" {{ request('usertype') == 'premium-user' ? 'selected' : '' }}>Premium User</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <div class="form-group w-100">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Buyers Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Buyers List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">Buyer</th>
                                    <th class="px-3 py-2">Contact Info</th>
                                    <th class="px-3 py-2">User Type</th>
                                    <th class="px-3 py-2">Status</th>
                                    <th class="px-3 py-2">Email Verified</th>
                                    <th class="px-3 py-2">Registered</th>
                                    <th class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($buyers as $buyer)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            @if($buyer->image)
                                                <img src="{{ $buyer->profile_image }}" 
                                                     alt="{{ $buyer->name }}" 
                                                     class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-user text-white"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $buyer->name }}</h6>
                                                <small class="text-muted">ID: {{ $buyer->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $buyer->email }}</small>
                                        <small class="text-muted">{{ $buyer->phone_country_code }} {{ $buyer->phone }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge 
                                            @if($buyer->usertype == 'premium-user') bg-info
                                            @elseif($buyer->usertype == 'seller') bg-warning
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst(str_replace('-', ' ', $buyer->usertype)) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge 
                                            @if($buyer->status == 'active') bg-success
                                            @elseif($buyer->status == 'inactive') bg-warning
                                            @elseif($buyer->status == 'suspended') bg-danger
                                            @endif">
                                            {{ ucfirst($buyer->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($buyer->email_verified_at)
                                            <span class="badge bg-success">Verified</span>
                                            <small class="d-block text-muted">{{ $buyer->email_verified_at->format('M d, Y') }}</small>
                                        @else
                                            <span class="badge bg-danger">Not Verified</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $buyer->created_at->format('M d, Y') }}</small>
                                        <small class="text-muted">{{ $buyer->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('main.buyers.show', $buyer) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View Details">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('main.buyers.edit', $buyer) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Buyer">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>

                                            <!-- Toggle Status Button -->
                                            <form action="{{ route('main.buyers.toggle-status', $buyer) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm {{ $buyer->status == 'active' ? 'btn-warning' : 'btn-success' }} rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="{{ $buyer->status == 'active' ? 'Deactivate' : 'Activate' }}">
                                                    @if($buyer->status == 'active')
                                                        <i class="fas fa-ban fa-xs"></i>
                                                    @else
                                                        <i class="fas fa-check fa-xs"></i>
                                                    @endif
                                                </button>
                                            </form>

                                            <!-- Toggle Email Verification -->
                                            <form action="{{ route('main.buyers.verify-email', $buyer) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm {{ $buyer->email_verified_at ? 'btn-warning' : 'btn-success' }} rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="{{ $buyer->email_verified_at ? 'Unverify Email' : 'Verify Email' }}">
                                                    @if($buyer->email_verified_at)
                                                        <i class="fas fa-envelope-open fa-xs"></i>
                                                    @else
                                                        <i class="fas fa-envelope fa-xs"></i>
                                                    @endif
                                                </button>
                                            </form>

                                            <!-- Delete Button -->
                                            <form action="{{ route('main.buyers.destroy', $buyer) }}" method="POST" 
                                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this buyer?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete Buyer">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No buyers found.</p>
                                        <a href="{{ route('main.buyers.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i> Add First Buyer
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($buyers->hasPages())
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $buyers->firstItem() }} to {{ $buyers->lastItem() }} of {{ $buyers->total() }} entries
                            </div>
                            <nav>
                                {{ $buyers->links('pagination::bootstrap-5') }}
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

.btn-group .btn {
    border-radius: 6px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Export functionality
    document.getElementById('exportBtn').addEventListener('click', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('export', 'csv');
        window.location.href = url.toString();
    });
    
    // Auto-dismiss alerts
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            setTimeout(() => bsAlert.close(), 3000);
        });
    }, 3000);

    // Confirm before delete
    const deleteForms = document.querySelectorAll('form[onsubmit]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to delete this buyer?')) {
                e.preventDefault();
            }
        });
    });
});
</script>
@endsection