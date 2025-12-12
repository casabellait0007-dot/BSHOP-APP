@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Edit Permission</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.permissions.index') }}">Permissions</a></li>
                            <li class="breadcrumb-item active">{{ $permission->name }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('main.permissions.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>Edit Permission Information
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

                    <form action="{{ route('main.permissions.update', $permission) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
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
                                                   value="{{ old('name', $permission->name) }}" 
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
                                                <option value="admin" {{ old('guard_name', $permission->guard_name) == 'admin' ? 'selected' : '' }}>Admin Guard</option>
                                                <option value="web" {{ old('guard_name', $permission->guard_name) == 'web' ? 'selected' : '' }}>Web Guard (Users)</option>
                                                <option value="merchant" {{ old('guard_name', $permission->guard_name) == 'merchant' ? 'selected' : '' }}>Merchant Guard</option>
                                            </select>
                                            @error('guard_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="text-muted">Select which guard this permission belongs to</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <!-- Permission Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-info me-2"></i>Permission Information</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong><i class="fas fa-hashtag me-2"></i>Permission ID:</strong></p>
                                                <p class="text-muted small">{{ $permission->id }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong><i class="fas fa-calendar me-2"></i>Created At:</strong></p>
                                                <p class="text-muted small">{{ $permission->created_at->format('M d, Y h:i A') }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong><i class="fas fa-clock me-2"></i>Updated At:</strong></p>
                                                <p class="text-muted small">{{ $permission->updated_at->format('M d, Y h:i A') }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-2"><strong><i class="fas fa-shield-alt me-2"></i>Current Guard:</strong></p>
                                                <p>
                                                    @if($permission->guard_name == 'admin')
                                                        <span class="badge bg-danger">Admin Guard</span>
                                                    @elseif($permission->guard_name == 'web')
                                                        <span class="badge bg-primary">Web Guard</span>
                                                    @elseif($permission->guard_name == 'merchant')
                                                        <span class="badge bg-warning">Merchant Guard</span>
                                                    @endif
                                                </p>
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
                                <i class="fas fa-save me-1"></i> Update Permission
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