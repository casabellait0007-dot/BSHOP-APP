@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Assign Permissions to Role</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('main.roles.index') }}">Roles</a></li>
                            <li class="breadcrumb-item active">{{ $role->name }}</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('main.roles.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Roles
                </a>
            </div>

            <div class="row">
                <!-- Left Column - Role Information -->
                <div class="col-md-4">
                    <!-- Role Details Card -->
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Role Details</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                     style="width: 80px; height: 80px;">
                                    <i class="fas fa-user-tag text-white fa-2x"></i>
                                </div>
                                <h4 class="text-primary">{{ $role->name }}</h4>
                                <p class="text-muted mb-0">Role ID: {{ $role->id }}</p>
                            </div>
                            
                            <div class="role-info">
                                <div class="row mb-2">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Guard</small>
                                        @if($role->guard_name == 'admin')
                                            <span class="badge bg-danger">Admin Guard</span>
                                        @elseif($role->guard_name == 'web')
                                            <span class="badge bg-primary">Web Guard</span>
                                        @elseif($role->guard_name == 'merchant')
                                            <span class="badge bg-warning">Merchant Guard</span>
                                        @endif
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Created</small>
                                        <small class="d-block">{{ $role->created_at->format('M d, Y') }}</small>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <small class="text-muted d-block">Total Permissions Assigned</small>
                                        <h5 class="mb-0">{{ count($rolePermissions) }} permissions</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions Card -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <!-- Select All Permissions -->
                                <button type="button" id="selectAllBtn" class="btn btn-outline-primary">
                                    <i class="fas fa-check-square me-1"></i> Select All Permissions
                                </button>
                                
                                <!-- Deselect All Permissions -->
                                <button type="button" id="deselectAllBtn" class="btn btn-outline-secondary">
                                    <i class="fas fa-square me-1"></i> Deselect All Permissions
                                </button>
                                
                                <!-- Reset Form -->
                                <button type="button" id="resetFormBtn" class="btn btn-outline-warning">
                                    <i class="fas fa-undo me-1"></i> Reset to Original
                                </button>
                            </div>
                            
                            <hr>
                            
                            <div class="mt-3">
                                <h6 class="mb-2"><i class="fas fa-lightbulb me-1"></i>Tips:</h6>
                                <ul class="list-unstyled small text-muted">
                                    <li><i class="fas fa-check text-success me-1"></i>Hold Ctrl/Cmd to select multiple</li>
                                    <li><i class="fas fa-check text-success me-1"></i>Permissions are grouped by category</li>
                                    <li><i class="fas fa-check text-success me-1"></i>Use search to find specific permissions</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Permissions Form -->
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-key text-primary me-2"></i>Manage Permissions
                                <span class="badge bg-primary ms-2">{{ count($permissions) }} Total Permissions</span>
                            </h5>
                        </div>
                        <div class="card-body">
                            @if (session('status'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Search Bar -->
                            <div class="card mb-4">
                                <div class="card-body p-3">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" id="permissionSearch" class="form-control" 
                                               placeholder="Search permissions...">
                                        <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        <i class="fas fa-info-circle me-1"></i>Type to filter permissions by name or category
                                    </small>
                                </div>
                            </div>

                            <form action="{{ route('main.roles.give-permissions-to-role', $role) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Permissions Filter Tabs -->
                                <div class="mb-4">
                                    <ul class="nav nav-tabs" id="permissionTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="all-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#all" type="button" role="tab">
                                                <i class="fas fa-layer-group me-1"></i>All Permissions
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="admin-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#admin" type="button" role="tab">
                                                <i class="fas fa-user-shield me-1"></i>Admin Permissions
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="web-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#web" type="button" role="tab">
                                                <i class="fas fa-users me-1"></i>Web Permissions
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="merchant-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#merchant" type="button" role="tab">
                                                <i class="fas fa-store me-1"></i>Merchant Permissions
                                            </button>
                                        </li>
                                    </ul>
                                    
                                    <div class="tab-content mt-3" id="permissionTabsContent">
                                        <!-- All Permissions Tab -->
                                        <div class="tab-pane fade show active" id="all" role="tabpanel">
                                            <div class="row" id="allPermissions">
                                                @foreach($permissions->groupBy('guard_name') as $guard => $guardPermissions)
                                                    <div class="col-md-12 mb-4">
                                                        <h6 class="border-bottom pb-2 mb-3">
                                                            @if($guard == 'admin')
                                                                <span class="badge bg-danger me-2">Admin</span>
                                                            @elseif($guard == 'web')
                                                                <span class="badge bg-primary me-2">Web</span>
                                                            @elseif($guard == 'merchant')
                                                                <span class="badge bg-warning me-2">Merchant</span>
                                                            @else
                                                                <span class="badge bg-secondary me-2">{{ ucfirst($guard) }}</span>
                                                            @endif
                                                            {{ $guardPermissions->count() }} permissions
                                                        </h6>
                                                        <div class="row">
                                                            @foreach($guardPermissions as $permission)
                                                            <div class="col-md-4 col-sm-6 mb-3 permission-item" 
                                                                 data-guard="{{ $permission->guard_name }}"
                                                                 data-name="{{ strtolower($permission->name) }}"
                                                                 data-category="{{ get_permission_category($permission->name) }}">
                                                                <div class="form-check card-checkbox">
                                                                    <input class="form-check-input" type="checkbox" 
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->id }}"
                                                                           id="permission_{{ $permission->id }}"
                                                                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                                    <label class="form-check-label w-100" for="permission_{{ $permission->id }}">
                                                                        <div class="permission-card p-3 border rounded">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="permission-icon me-3">
                                                                                    <i class="fas fa-{{ get_permission_icon($permission->name) }} text-primary"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h6 class="mb-1 text-truncate">{{ $permission->name }}</h6>
                                                                                    <small class="text-muted d-block">
                                                                                        {{ get_permission_category($permission->name) }}
                                                                                    </small>
                                                                                </div>
                                                                                @if(in_array($permission->id, $rolePermissions))
                                                                                    <div class="selected-indicator">
                                                                                        <i class="fas fa-check-circle text-success"></i>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Admin Permissions Tab -->
                                        <div class="tab-pane fade" id="admin" role="tabpanel">
                                            <div class="row" id="adminPermissions">
                                                @php $adminPermissions = $permissions->where('guard_name', 'admin') @endphp
                                                @if($adminPermissions->count() > 0)
                                                    @foreach($adminPermissions->chunk(ceil($adminPermissions->count() / 3)) as $chunk)
                                                        <div class="col-md-4">
                                                            @foreach($chunk as $permission)
                                                            <div class="mb-3 permission-item" 
                                                                 data-guard="{{ $permission->guard_name }}"
                                                                 data-name="{{ strtolower($permission->name) }}"
                                                                 data-category="{{ get_permission_category($permission->name) }}">
                                                                <div class="form-check card-checkbox">
                                                                    <input class="form-check-input" type="checkbox" 
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->id }}"
                                                                           id="admin_permission_{{ $permission->id }}"
                                                                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                                    <label class="form-check-label w-100" for="admin_permission_{{ $permission->id }}">
                                                                        <div class="permission-card p-3 border rounded">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="permission-icon me-3">
                                                                                    <i class="fas fa-{{ get_permission_icon($permission->name) }} text-danger"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h6 class="mb-1 text-truncate">{{ $permission->name }}</h6>
                                                                                    <small class="text-muted d-block">
                                                                                        {{ get_permission_category($permission->name) }}
                                                                                    </small>
                                                                                </div>
                                                                                @if(in_array($permission->id, $rolePermissions))
                                                                                    <div class="selected-indicator">
                                                                                        <i class="fas fa-check-circle text-success"></i>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="col-12 text-center py-5">
                                                        <i class="fas fa-user-shield fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">No admin permissions found.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Web Permissions Tab -->
                                        <div class="tab-pane fade" id="web" role="tabpanel">
                                            <div class="row" id="webPermissions">
                                                @php $webPermissions = $permissions->where('guard_name', 'web') @endphp
                                                @if($webPermissions->count() > 0)
                                                    @foreach($webPermissions->chunk(ceil($webPermissions->count() / 3)) as $chunk)
                                                        <div class="col-md-4">
                                                            @foreach($chunk as $permission)
                                                            <div class="mb-3 permission-item" 
                                                                 data-guard="{{ $permission->guard_name }}"
                                                                 data-name="{{ strtolower($permission->name) }}"
                                                                 data-category="{{ get_permission_category($permission->name) }}">
                                                                <div class="form-check card-checkbox">
                                                                    <input class="form-check-input" type="checkbox" 
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->id }}"
                                                                           id="web_permission_{{ $permission->id }}"
                                                                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                                    <label class="form-check-label w-100" for="web_permission_{{ $permission->id }}">
                                                                        <div class="permission-card p-3 border rounded">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="permission-icon me-3">
                                                                                    <i class="fas fa-{{ get_permission_icon($permission->name) }} text-primary"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h6 class="mb-1 text-truncate">{{ $permission->name }}</h6>
                                                                                    <small class="text-muted d-block">
                                                                                        {{ get_permission_category($permission->name) }}
                                                                                    </small>
                                                                                </div>
                                                                                @if(in_array($permission->id, $rolePermissions))
                                                                                    <div class="selected-indicator">
                                                                                        <i class="fas fa-check-circle text-success"></i>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="col-12 text-center py-5">
                                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">No web permissions found.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- Merchant Permissions Tab -->
                                        <div class="tab-pane fade" id="merchant" role="tabpanel">
                                            <div class="row" id="merchantPermissions">
                                                @php $merchantPermissions = $permissions->where('guard_name', 'merchant') @endphp
                                                @if($merchantPermissions->count() > 0)
                                                    @foreach($merchantPermissions->chunk(ceil($merchantPermissions->count() / 3)) as $chunk)
                                                        <div class="col-md-4">
                                                            @foreach($chunk as $permission)
                                                            <div class="mb-3 permission-item" 
                                                                 data-guard="{{ $permission->guard_name }}"
                                                                 data-name="{{ strtolower($permission->name) }}"
                                                                 data-category="{{ get_permission_category($permission->name) }}">
                                                                <div class="form-check card-checkbox">
                                                                    <input class="form-check-input" type="checkbox" 
                                                                           name="permissions[]" 
                                                                           value="{{ $permission->id }}"
                                                                           id="merchant_permission_{{ $permission->id }}"
                                                                           {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                                    <label class="form-check-label w-100" for="merchant_permission_{{ $permission->id }}">
                                                                        <div class="permission-card p-3 border rounded">
                                                                            <div class="d-flex align-items-center">
                                                                                <div class="permission-icon me-3">
                                                                                    <i class="fas fa-{{ get_permission_icon($permission->name) }} text-warning"></i>
                                                                                </div>
                                                                                <div class="flex-grow-1">
                                                                                    <h6 class="mb-1 text-truncate">{{ $permission->name }}</h6>
                                                                                    <small class="text-muted d-block">
                                                                                        {{ get_permission_category($permission->name) }}
                                                                                    </small>
                                                                                </div>
                                                                                @if(in_array($permission->id, $rolePermissions))
                                                                                    <div class="selected-indicator">
                                                                                        <i class="fas fa-check-circle text-success"></i>
                                                                                    </div>
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="col-12 text-center py-5">
                                                        <i class="fas fa-store fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted">No merchant permissions found.</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Summary Section -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Selection Summary</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h5 class="mb-1" id="selectedCount">0</h5>
                                                    <small class="text-muted">Selected</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h5 class="mb-1" id="adminCount">0</h5>
                                                    <small class="text-muted">Admin Permissions</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h5 class="mb-1" id="webCount">0</h5>
                                                    <small class="text-muted">Web Permissions</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="border rounded p-3">
                                                    <h5 class="mb-1" id="merchantCount">0</h5>
                                                    <small class="text-muted">Merchant Permissions</small>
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
                                        <i class="fas fa-save me-1"></i> Save Permissions
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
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
    box-shadow: 0 4px 15px rgba(223, 26, 26, 0.1);
}

.card-header.bg-light {
    border-bottom: 1px solid #e3e6f0;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%) !important;
}

/* Permission Card Styles */
.permission-card {
    transition: all 0.3s ease;
    cursor: pointer;
    background-color: #fff;
}

.permission-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    border-color: hsl(216, 95%, 31%) !important;
}

.permission-card .form-check-input:checked + & {
    border-color: #198754 !important;
    background-color: rgba(25, 135, 84, 0.05);
}

.permission-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.card-checkbox {
    margin-bottom: 0;
}

.card-checkbox .form-check-input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.card-checkbox .form-check-input:checked + .permission-card .selected-indicator {
    opacity: 1;
}

.selected-indicator {
    opacity: 0;
    transition: opacity 0.3s ease;
}

/* Nav Tabs */
.nav-tabs .nav-link {
    color: #6c757d;
    border: none;
    padding: 0.75rem 1.25rem;
}

.nav-tabs .nav-link.active {
    color: #0d6efd;
    background-color: transparent;
    border-bottom: 2px solid #0d6efd;
}

.nav-tabs .nav-link:hover {
    color: #0d6efd;
    border-bottom: 2px solid #dee2e6;
}

/* Search Results */
.permission-item.hidden {
    display: none;
}

.permission-item.highlight {
    animation: highlight 1.5s ease;
}

@keyframes highlight {
    0% { background-color: #fff3cd; }
    100% { background-color: transparent; }
}

/* Summary Cards */
.border.rounded.p-3 {
    background-color: #f8f9fa;
    transition: all 0.3s ease;
}

.border.rounded.p-3:hover {
    background-color: #e9ecef;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get all permission checkboxes
    const allCheckboxes = document.querySelectorAll('input[name="permissions[]"]');
    
    // Search functionality
    const searchInput = document.getElementById('permissionSearch');
    const clearSearchBtn = document.getElementById('clearSearch');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const permissionItems = document.querySelectorAll('.permission-item');
            
            permissionItems.forEach(item => {
                const permissionName = item.getAttribute('data-name');
                const permissionCategory = item.getAttribute('data-category')?.toLowerCase() || '';
                const permissionText = item.textContent.toLowerCase();
                
                if (permissionName.includes(searchTerm) || 
                    permissionCategory.includes(searchTerm) || 
                    permissionText.includes(searchTerm)) {
                    item.classList.remove('hidden');
                    if (searchTerm.length > 0) {
                        item.classList.add('highlight');
                    }
                } else {
                    item.classList.add('hidden');
                    item.classList.remove('highlight');
                }
            });
            
            updateSummary();
        });
        
        // Clear search
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                const permissionItems = document.querySelectorAll('.permission-item');
                permissionItems.forEach(item => {
                    item.classList.remove('hidden', 'highlight');
                });
                updateSummary();
                searchInput.focus();
            });
        }
    }
    
    // Quick action buttons
    const selectAllBtn = document.getElementById('selectAllBtn');
    const deselectAllBtn = document.getElementById('deselectAllBtn');
    const resetFormBtn = document.getElementById('resetFormBtn');
    
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            allCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
            });
            updateSummary();
            showToast('All permissions selected', 'success');
        });
    }
    
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            allCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            updateSummary();
            showToast('All permissions deselected', 'info');
        });
    }
    
    if (resetFormBtn) {
        resetFormBtn.addEventListener('click', function() {
            allCheckboxes.forEach(checkbox => {
                const wasChecked = checkbox.hasAttribute('data-original-checked');
                checkbox.checked = wasChecked === 'true';
            });
            updateSummary();
            showToast('Reset to original selection', 'warning');
        });
    }
    
    // Store original checked state
    allCheckboxes.forEach(checkbox => {
        checkbox.setAttribute('data-original-checked', checkbox.checked);
    });
    
    // Update summary when checkboxes change
    allCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSummary);
    });
    
    // Initial summary update
    updateSummary();
    
    // Function to update the summary counters
    function updateSummary() {
        const selectedCheckboxes = Array.from(allCheckboxes).filter(cb => cb.checked);
        const selectedCount = selectedCheckboxes.length;
        
        // Filter by guard
        const adminCheckboxes = Array.from(allCheckboxes).filter(cb => 
            cb.closest('.permission-item')?.getAttribute('data-guard') === 'admin' && cb.checked
        );
        const webCheckboxes = Array.from(allCheckboxes).filter(cb => 
            cb.closest('.permission-item')?.getAttribute('data-guard') === 'web' && cb.checked
        );
        const merchantCheckboxes = Array.from(allCheckboxes).filter(cb => 
            cb.closest('.permission-item')?.getAttribute('data-guard') === 'merchant' && cb.checked
        );
        
        // Update counters
        document.getElementById('selectedCount').textContent = selectedCount;
        document.getElementById('adminCount').textContent = adminCheckboxes.length;
        document.getElementById('webCount').textContent = webCheckboxes.length;
        document.getElementById('merchantCount').textContent = merchantCheckboxes.length;
        
        // Update active tab badges
        updateTabBadges();
    }
    
    // Function to update tab badges
    function updateTabBadges() {
        const tabs = ['admin', 'web', 'merchant'];
        tabs.forEach(tab => {
            const tabElement = document.querySelector(`#${tab}-tab`);
            if (tabElement) {
                const badge = tabElement.querySelector('.badge') || (() => {
                    const newBadge = document.createElement('span');
                    newBadge.className = 'badge bg-secondary ms-1';
                    tabElement.appendChild(newBadge);
                    return newBadge;
                })();
                
                const visibleItems = document.querySelectorAll(`#${tab}Permissions .permission-item:not(.hidden)`);
                const checkedItems = Array.from(visibleItems).filter(item => 
                    item.querySelector('input[type="checkbox"]')?.checked
                );
                
                badge.textContent = `${checkedItems.length}/${visibleItems.length}`;
                badge.className = `badge ${checkedItems.length === visibleItems.length ? 'bg-success' : 
                                 checkedItems.length > 0 ? 'bg-primary' : 'bg-secondary'} ms-1`;
            }
        });
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 
                        type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }
    
    // Tab change event
    const tabLinks = document.querySelectorAll('[data-bs-toggle="tab"]');
    tabLinks.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function() {
            updateTabBadges();
        });
    });
    
    // Initialize tab badges
    updateTabBadges();
});
</script>
@endsection