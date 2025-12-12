@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Merchants Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Merchants</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('main.merchants.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Merchant
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card card-stats shadow-sm">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-5">
                                    <div class="icon-big text-center">
                                        <i class="fas fa-store text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Total</p>
                                        <h4 class="card-title">{{ $totalMerchants }}</h4>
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
                                        <p class="card-category">Approved</p>
                                        <h4 class="card-title">{{ $approvedMerchants }}</h4>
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
                                        <i class="fas fa-clock text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Pending</p>
                                        <h4 class="card-title">{{ $pendingMerchants }}</h4>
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
                                        <i class="fas fa-star text-info"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Featured</p>
                                        <h4 class="card-title">{{ $featuredMerchants }}</h4>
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
                    <form action="{{ route('main.merchants.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" name="search" id="search" class="form-control" 
                                           value="{{ request('search') }}" placeholder="Search by name, email, business...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-control">
                                        <option value="">All Status</option>
                                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="featured" class="form-label">Featured</label>
                                    <select name="featured" id="featured" class="form-control">
                                        <option value="">All</option>
                                        <option value="1" {{ request('featured') == '1' ? 'selected' : '' }}>Featured</option>
                                        <option value="0" {{ request('featured') == '0' ? 'selected' : '' }}>Not Featured</option>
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

            <!-- Merchants Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Merchants List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">Merchant</th>
                                    <th class="px-3 py-2">Business Info</th>
                                    <th class="px-3 py-2">Contact</th>
                                    <th class="px-3 py-2">Status</th>
                                    <th class="px-3 py-2">Products</th>
                                    <th class="px-3 py-2">Featured</th>
                                    <th class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($merchants as $merchant)
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            @if($merchant->shop_logo_url)
                                                <img src="{{ $merchant->shop_logo_url }}" 
                                                     alt="{{ $merchant->business_name }}" 
                                                     class="rounded-circle me-3" width="40" height="40" style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                     style="width: 40px; height: 40px;">
                                                    <i class="fas fa-store text-white"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <h6 class="mb-0">{{ $merchant->business_name }}</h6>
                                                <small class="text-muted">{{ $merchant->name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="text-muted d-block">ID: {{ $merchant->registration_id }}</small>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($merchant->created_at)->format('M d, Y') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $merchant->email }}</small>
                                        <small class="text-muted">{{ $merchant->phone }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge 
                                            @if($merchant->status == 'approved') bg-success
                                            @elseif($merchant->status == 'pending') bg-warning
                                            @elseif($merchant->status == 'rejected') bg-danger
                                            @elseif($merchant->status == 'suspended') bg-secondary
                                            @endif">
                                            {{ ucfirst($merchant->status) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-primary">{{ $merchant->products_count }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($merchant->is_featured)
                                            <span class="badge bg-info">Featured</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('main.merchants.show', $merchant) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View Details">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('main.merchants.edit', $merchant) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Merchant">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>

                                            <!-- Featured Toggle Button -->
                                            <form action="{{ route('main.merchants.toggle-featured', $merchant) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-sm {{ $merchant->is_featured ? 'btn-warning' : 'btn-outline-warning' }} rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="{{ $merchant->is_featured ? 'Remove Featured' : 'Mark as Featured' }}">
                                                    <i class="fas fa-star fa-xs"></i>
                                                </button>
                                            </form>

                                            <!-- Delete Button -->
                                            <form action="{{ route('main.merchants.destroy', $merchant) }}" method="POST" 
                                                  class="d-inline" onsubmit="return confirm('Are you sure you want to delete this merchant?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete Merchant">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-store fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No merchants found.</p>
                                        <a href="{{ route('main.merchants.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i> Add First Merchant
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($merchants->hasPages())
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $merchants->firstItem() }} to {{ $merchants->lastItem() }} of {{ $merchants->total() }} entries
                            </div>
                            <nav>
                                {{ $merchants->links('pagination::bootstrap-5') }}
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
</style>
@endsection