@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Create New Permission</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.permissions.index') }}">Permissions</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('main.permissions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Permissions
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-key text-primary me-2"></i>Permission Information
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form action="{{ route('main.permissions.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <!-- Permission Details -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Permission Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="name" class="form-label"><b>Permission Name</b> <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" 
                                                   class="form-control @error('name') is-invalid @enderror" 
                                                   value="{{ old('name') }}" 
                                                   placeholder="e.g., view user, create product, etc." required autofocus>
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Use lowercase with hyphens (e.g., view-user, create-product)</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="guard_name" class="form-label"><b>Guard Name</b> <span class="text-danger">*</span></label>
                                            <select name="guard_name" id="guard_name" 
                                                    class="form-select @error('guard_name') is-invalid @enderror" required>
                                                <option value="admin" {{ old('guard_name') == 'admin' ? 'selected' : 'selected' }}>Admin Guard</option>
                                                <option value="web" {{ old('guard_name') == 'web' ? 'selected' : '' }}>Web Guard (Users)</option>
                                                <option value="merchant" {{ old('guard_name') == 'merchant' ? 'selected' : '' }}>Merchant Guard</option>
                                            </select>
                                            @error('guard_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Select which guard this permission belongs to</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- Permission Examples -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-list me-2"></i>Common Permission Examples</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1"><small><strong>For Admin:</strong></small></p>
                                                <ul class="list-unstyled small text-muted">
                                                    <li><i class="fas fa-check text-success me-1"></i>view dashboard</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>manage users</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>create role</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>edit permission</li>
                                                </ul>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1"><small><strong>For Users:</strong></small></p>
                                                <ul class="list-unstyled small text-muted">
                                                    <li><i class="fas fa-check text-success me-1"></i>view products</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>purchase products</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>manage profile</li>
                                                    <li><i class="fas fa-check text-success me-1"></i>add to cart</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Guard Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Guard Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info">
                                            <h6 class="alert-heading"><i class="fas fa-info-circle me-2"></i>About Guards</h6>
                                            <p class="mb-0 small">Guards define which authentication system the permission belongs to:</p>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <div class="border rounded p-3 bg-light">
                                                    <h6 class="mb-2"><span class="badge bg-danger">Admin Guard</span></h6>
                                                    <p class="small mb-1">For admin panel users and permissions</p>
                                                    <p class="small text-muted mb-0">Use for: Super Admin, Admin, Moderator, etc.</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mb-3">
                                                <div class="border rounded p-3 bg-light">
                                                    <h6 class="mb-2"><span class="badge bg-primary">Web Guard</span></h6>
                                                    <p class="small mb-1">For frontend website users and permissions</p>
                                                    <p class="small text-muted mb-0">Use for: Buyers, Sellers, Premium Users, etc.</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="border rounded p-3 bg-light">
                                                    <h6 class="mb-2"><span class="badge bg-warning">Merchant Guard</span></h6>
                                                    <p class="small mb-1">For merchant panel users and permissions</p>
                                                    <p class="small text-muted mb-0">Use for: Merchants, Shop Owners, etc.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Create Permission
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border: 1px solid #e3e6f0;
    transition: box-shadow 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.card-header.bg-light {
    border-bottom: 1px solid #e3e6f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
}

.form-label b {
    color: #2c3e50;
}

.border.rounded.p-3.bg-light {
    transition: all 0.3s ease;
}

.border.rounded.p-3.bg-light:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.alert-info {
    background-color: #e8f4fd;
    border-color: #b6e0fe;
    color: #05547e;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Permission name auto-format
    const nameInput = document.getElementById('name');
    
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            // Convert to lowercase
            let value = this.value.toLowerCase();
            
            // Replace spaces with hyphens
            value = value.replace(/\s+/g, '-');
            
            // Remove special characters except hyphens
            value = value.replace(/[^a-z0-9-]/g, '');
            
            // Update the input value
            this.value = value;
        });
    }
});
</script>
@endsection