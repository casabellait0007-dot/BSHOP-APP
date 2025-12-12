@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Merchant Details</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.merchants.index') }}">Merchants</a></li>
                            <li class="breadcrumb-item active">{{ $merchant->business_name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.merchants.edit', $merchant) }}" class="btn btn-outline-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('main.merchants.index') }}" class="btn btn-outline-secondary">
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
                <!-- Left Column - Merchant Info -->
                <div class="col-md-8">
                    <!-- Shop Overview -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Shop Overview</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-center">
                                    @if($merchant->shop_logo_url)
                                        <img src="{{ $merchant->shop_logo_url }}" alt="{{ $merchant->business_name }}" 
                                             class="img-thumbnail rounded-circle mb-3" style="width: 120px; height: 120px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                             style="width: 120px; height: 120px;">
                                            <i class="fas fa-store text-white fa-3x"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="status-badge mb-3">
                                        <span class="badge 
                                            @if($merchant->status == 'approved') bg-success
                                            @elseif($merchant->status == 'pending') bg-warning
                                            @elseif($merchant->status == 'rejected') bg-danger
                                            @elseif($merchant->status == 'suspended') bg-secondary
                                            @endif fs-6">
                                            {{ ucfirst($merchant->status) }}
                                        </span>
                                        @if($merchant->is_featured)
                                            <span class="badge bg-info mt-1">Featured</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <h3 class="text-primary">{{ $merchant->shop_name }}</h3>
                                    <p class="text-muted mb-3">{{ $merchant->shop_description ?: 'No description provided.' }}</p>
    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-user me-2"></i>Owner:</strong> {{ $merchant->name }}</p>
                                            <p><strong><i class="fas fa-building me-2"></i>Business:</strong> {{ $merchant->business_name }}</p>
                                            <p><strong><i class="fas fa-link me-2"></i>Shop Slug:</strong> {{ $merchant->shop_slug }}</p>
                                            <p><strong><i class="fas fa-calendar me-2"></i>Registered:</strong> {{ $merchant->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong><i class="fas fa-box me-2"></i>Products:</strong> <span class="badge bg-primary">{{ $merchant->products_count ?? 0 }}</span></p>
                                            <p><strong><i class="fas fa-sync me-2"></i>Last Updated:</strong> {{ $merchant->updated_at->format('M d, Y') }}</p>
                                            <p><strong><i class="fas fa-chart-line me-2"></i>Est. Products:</strong> {{ $merchant->formatted_product_quantity }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Personal Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ $merchant->email }}</p>
                                    <p><strong><i class="fas fa-phone me-2"></i>Phone:</strong> {{ $merchant->phone_country_code }} {{ $merchant->phone }}</p>
                                    <p><strong><i class="fas fa-id-card me-2"></i>NRC:</strong> {{ $merchant->nrc }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-birthday-cake me-2"></i>Age:</strong> {{ $merchant->age }}</p>
                                    <p><strong><i class="fas fa-map-marker-alt me-2"></i>Address:</strong> {{ $merchant->address }}</p>
                                </div>
                            </div>
                            
                            {{-- @if($merchant->nrc_images && count($merchant->nrc_images) > 0)
                            <div class="mt-3">
                                <strong><i class="fas fa-images me-2"></i>NRC Images:</strong>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    @foreach($merchant->nrc_images_urls as $imageUrl)
                                    <a href="{{ $imageUrl }}" target="_blank">
                                        <img src="{{ $imageUrl }}" alt="NRC Image" 
                                             class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                            @endif --}}
                            @if($merchant->nrc_images && count($merchant->nrc_images) > 0)
                                <div class="mt-3">
                                    <strong><i class="fas fa-images me-2"></i>NRC Images:</strong>
                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                        @php
                                            // Handle NRC images display
                                            $nrcImages = $merchant->nrc_images;
                                            if (is_string($nrcImages)) {
                                                $nrcImages = json_decode($nrcImages, true);
                                            }
                                        @endphp
                                        
                                        @foreach($nrcImages as $index => $image)
                                            @if($image)
                                                @if(is_string($image) && (strpos($image, 'http') === 0 || strpos($image, '//') === 0))
                                                    <a href="{{ $image }}" target="_blank">
                                                        <img src="{{ $image }}" alt="NRC Image {{ $index + 1 }}" 
                                                            class="rounded" style="width: 150px; height: 100px; object-fit: cover;">
                                                    </a>
                                                @else
                                                    <a href="{{ asset('storage_uploads/' . $image) }}" target="_blank">
                                                        <img src="{{ asset('storage_uploads/' . $image) }}" alt="NRC Image {{ $index + 1 }}" 
                                                            class="rounded" style="width: 150px; height: 100px; object-fit: cover;">
                                                    </a>
                                                @endif
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Business Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Business Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-building me-2"></i>Registration ID:</strong> {{ $merchant->registration_id }}</p>
                                    <p><strong><i class="fas fa-user-tie me-2"></i>Business Owner:</strong> {{ $merchant->business_owner_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-file-contract me-2"></i>Business Registration:</strong> 
                                        @if($merchant->business_registration_file_url)
                                            <a href="{{ $merchant->business_registration_file_url }}" target="_blank" class="text-decoration-none">
                                                <i class="fas fa-file-pdf text-danger me-1"></i>View Document
                                            </a>
                                        @else
                                            <span class="text-muted">Not provided</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="mt-2">
                                <p><strong><i class="fas fa-map-marker-alt me-2"></i>Business Address:</strong></p>
                                <p class="mb-0">{{ $merchant->business_address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shop Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Shop Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-phone me-2"></i>Shop Phone:</strong> {{ $merchant->shop_phone ?: 'Not provided' }}</p>
                                    <p><strong><i class="fas fa-envelope me-2"></i>Shop Email:</strong> {{ $merchant->shop_email ?: 'Not provided' }}</p>
                                </div>
                                <div class="col-md-6">
                                    @if($merchant->shop_banner_url)
                                    <p><strong><i class="fas fa-image me-2"></i>Shop Banner:</strong></p>
                                    <img src="{{ $merchant->shop_banner_url }}" alt="Shop Banner" 
                                         class="img-fluid rounded" style="max-height: 150px;">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Additional Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-chart-line me-2"></i>Product Type:</strong> {{ $merchant->product_type ?: 'Not specified' }}</p>
                                    <p><strong><i class="fas fa-tags me-2"></i>Product Category:</strong> {{ $merchant->product_category_label ?: 'Not specified' }}</p>
                                    <p><strong><i class="fas fa-money-bill-wave me-2"></i>Est. Monthly Revenue:</strong> {{ $merchant->formatted_monthly_revenue }}</p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong><i class="fas fa-users me-2"></i>Target Audience:</strong> {{ $merchant->formatted_target_audience }}</p>
                                    <p><strong><i class="fas fa-user-friends me-2"></i>Target Age:</strong> {{ $merchant->formatted_target_age }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Section -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Products ({{ $merchant->products->count() }})</h5>
                                @if($merchant->products->count() > 0)
                                <a href="#" class="btn btn-sm btn-primary">View All Products</a>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @if($merchant->products->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Stock</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($merchant->products->take(5) as $product)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($product->primary_image)
                                                        <img src="{{ $product->primary_image }}" 
                                                             alt="{{ $product->name }}" class="rounded me-2" width="40" height="40" style="object-fit: cover;">
                                                    @else
                                                        <div class="bg-secondary rounded me-2 d-flex align-items-center justify-content-center" 
                                                             style="width: 40px; height: 40px;">
                                                            <i class="fas fa-image text-white"></i>
                                                        </div>
                                                    @endif
                                                    <span title="{{ $product->name }}">{{ Str::limit($product->name, 30) }}</span>
                                                </div>
                                            </td>
                                            <td>${{ number_format($product->price, 2) }}</td>
                                            <td>
                                                <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge 
                                                    @if($product->status == 'active') bg-success
                                                    @elseif($product->status == 'inactive') bg-secondary
                                                    @elseif($product->status == 'out_of_stock') bg-warning
                                                    @elseif($product->status == 'draft') bg-info
                                                    @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $product->status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($merchant->products->count() > 5)
                            <div class="text-center mt-3">
                                <a href="#" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-plus me-1"></i> Load More Products ({{ $merchant->products->count() - 5 }} more)
                                </a>
                            </div>
                            @endif
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No products found for this merchant.</p>
                                <a href="#" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i> Add First Product
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column - Actions & Info -->
                <div class="col-md-4">
                    <!-- Quick Actions -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                @if($merchant->status != 'approved')
                                <form action="{{ route('main.merchants.status', $merchant) }}" method="POST" class="d-grid">
                                    @csrf
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Approve Merchant
                                    </button>
                                </form>
                                @endif
                                
                                @if($merchant->status != 'suspended')
                                <form action="{{ route('main.merchants.status', $merchant) }}" method="POST" class="d-grid">
                                    @csrf
                                    <input type="hidden" name="status" value="suspended">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="fas fa-pause me-1"></i> Suspend Merchant
                                    </button>
                                </form>
                                @endif
                                
                                @if($merchant->status != 'rejected')
                                <form action="{{ route('main.merchants.status', $merchant) }}" method="POST" class="d-grid">
                                    @csrf
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-1"></i> Reject Merchant
                                    </button>
                                </form>
                                @endif

                                <!-- Toggle Featured -->
                                <form action="{{ route('main.merchants.toggle-featured', $merchant) }}" method="POST" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn {{ $merchant->is_featured ? 'btn-warning' : 'btn-outline-warning' }}">
                                        <i class="fas fa-star me-1"></i> 
                                        {{ $merchant->is_featured ? 'Remove Featured' : 'Mark as Featured' }}
                                    </button>
                                </form>

                                <a href="mailto:{{ $merchant->email }}" class="btn btn-outline-primary">
                                    <i class="fas fa-envelope me-1"></i> Send Email
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Admin Notes -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">Admin Notes</h5>
                        </div>
                        <div class="card-body">
                            @if($merchant->admin_notes)
                                <div class="mb-3 p-3 bg-light rounded">
                                    <p class="mb-0">{{ $merchant->admin_notes }}</p>
                                </div>
                            @else
                                <p class="text-muted fst-italic">No admin notes available.</p>
                            @endif
                            
                            <form action="{{ route('main.merchants.status', $merchant) }}" method="POST" id="statusForm">
                                @csrf
                                <div class="mb-3">
                                    <label for="admin_notes" class="form-label">Update Notes</label>
                                    <textarea class="form-control @error('admin_notes') is-invalid @enderror" 
                                              id="admin_notes" name="admin_notes" rows="3" 
                                              placeholder="Add notes about this merchant...">{{ old('admin_notes', $merchant->admin_notes) }}</textarea>
                                    @error('admin_notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <input type="hidden" name="status" id="statusInput" value="{{ $merchant->status }}">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-save me-1"></i> Update Notes
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function updateStatus(status) {
    const statusMessages = {
        'approved': 'approve',
        'suspended': 'suspend', 
        'rejected': 'reject'
    };
    
    if (confirm(`Are you sure you want to ${statusMessages[status]} this merchant?`)) {
        document.getElementById('statusInput').value = status;
        document.getElementById('statusForm').submit();
    }
}

// Auto-resize textarea
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('admin_notes');
    if (textarea) {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        // Trigger initial resize
        textarea.dispatchEvent(new Event('input'));
    }
});
</script>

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

.table th {
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.btn-group .btn {
    border-radius: 6px;
}

.alert {
    border: none;
    border-radius: 8px;
}

.badge {
    font-size: 0.75em;
    font-weight: 500;
}
</style>
@endsection