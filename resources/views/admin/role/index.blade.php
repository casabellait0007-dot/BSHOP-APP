@extends('admin.template.main')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <!-- Header Actions -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-0">Roles Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('main.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Roles</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group">
                    <a href="{{ route('main.roles.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add Role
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
                                        <i class="fas fa-user-shield text-primary"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Total Roles</p>
                                        <h4 class="card-title">{{ $roles->total() }}</h4>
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
                                        <i class="fas fa-crown text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Admin Roles</p>
                                        <h4 class="card-title">{{ $roles->where('guard_name', 'admin')->count() }}</h4>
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
                                        <i class="fas fa-store text-warning"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Merchant Roles</p>
                                        <h4 class="card-title">{{ $roles->where('guard_name', 'merchant')->count() }}</h4>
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
                                        <i class="fas fa-users text-info"></i>
                                    </div>
                                </div>
                                <div class="col-7 d-flex align-items-center">
                                    <div class="numbers">
                                        <p class="card-category">Web Roles</p>
                                        <h4 class="card-title">{{ $roles->where('guard_name', 'web')->count() }}</h4>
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
                    <form action="{{ route('main.roles.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" name="search" id="search" class="form-control" 
                                           value="{{ request('search') }}" placeholder="Search by role name...">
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

            <!-- Roles Table -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Roles List</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">ID</th>
                                    <th class="px-3 py-2">Role</th>
                                    <th class="px-3 py-2">Guard</th>
                                    <th class="px-3 py-2">Created At</th>
                                    <th class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $role->id }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user-tag text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $role->name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($role->guard_name == 'admin')
                                            <span class="badge bg-danger">Admin</span>
                                        @elseif($role->guard_name == 'web')
                                            <span class="badge bg-primary">Web</span>
                                        @elseif($role->guard_name == 'merchant')
                                            <span class="badge bg-warning">Merchant</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $role->guard_name }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <small class="d-block">{{ $role->created_at->format('M d, Y') }}</small>
                                        <small class="text-muted">{{ $role->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('main.roles.give-permissions', $role) }}" 
                                               class="btn btn-sm btn-outline-warning rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Manage Permissions">
                                                <i class="fas fa-key fa-xs"></i>
                                            </a>

                                            @can('update role')
                                            <a href="{{ route('main.roles.edit', $role) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Role">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete role')
                                            <form action="{{ route('main.roles.destroy', $role) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this role?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete Role">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-user-shield fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No roles found.</p>
                                        <a href="{{ route('main.roles.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i> Add First Role
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($roles->hasPages())
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $roles->firstItem() }} to {{ $roles->lastItem() }} of {{ $roles->total() }} entries
                            </div>
                            <nav>
                                {{ $roles->links('pagination::bootstrap-5') }}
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