@extends('vendor.main')

@section('content')
<div class="container mt-5">
    <div class="container m-5">
        <a href="{{ url('roles') }}" class="btn btn-outline-primary mx-1">Roles</a>
        <a href="{{ url('permissions') }}" class="btn btn-outline-info mx-1">Permissions</a>
        <a href="{{ url('users') }}" class="btn btn-outline-warning mx-1">Users</a>
    </div>
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-users text-primary me-2"></i>Users Management
                        </h5>
                        @can('create user')
                        <a href="{{ url('users/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add User
                        </a>
                        @endcan
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-hashtag me-1"></i>ID
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-image me-1"></i>Image
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-user me-1"></i>Name
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-envelope me-1"></i>Email
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-user-tag me-1"></i>User Type
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-phone me-1"></i>Phone
                                    </th>
                                    <th scope="col" class="px-3 py-2">
                                        <i class="fas fa-key me-1"></i>Roles
                                    </th>
                                    <th scope="col" class="px-3 py-2 text-center">
                                        <i class="fas fa-cogs me-1"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $user->id }}</span>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <!-- FIXED: Image display with proper styling and error handling -->
                                        <div class="position-relative d-inline-block">
                                            <img src="{{ $user->image_url }}" 
                                                alt="{{ $user->name }}" 
                                                class="rounded-circle border"
                                                style="width: 45px; height: 45px; object-fit: cover; border: 2px solid #dee2e6 !important;"
                                                onerror="this.onerror=null; this.src='{{ asset('admincsss/assets/img/profile.jpg') }}'">
                                            @if(!$user->image_exists && $user->image)
                                                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-warning border border-light rounded-circle" 
                                                    title="Image file missing - using default"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top">
                                                    <i class="fas fa-exclamation-triangle text-white" style="font-size: 8px;"></i>
                                                    <span class="visually-hidden">Default Image</span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 fw-bold">
                                        <i class="fas fa-user-circle text-primary me-1"></i>{{ $user->name }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <i class="fas fa-envelope text-secondary me-1"></i>{{ $user->email }}
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($user->usertype == 'admin')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-crown me-1"></i>{{ ucfirst($user->usertype) }}
                                            </span>
                                        @elseif($user->usertype == 'staff')
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-user-tie me-1"></i>{{ ucfirst($user->usertype) }}
                                            </span>
                                        @else
                                            <span class="badge bg-info">
                                                <i class="fas fa-user me-1"></i>{{ ucfirst($user->usertype) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <i class="fas fa-phone text-success me-1"></i>
                                        <small>{{ $user->phone_country_code }} {{ $user->phone }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if (!empty($user->getRoleNames()))
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach ($user->getRoleNames() as $rolename)
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-user-tag me-1"></i>{{ $rolename }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">No Roles</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            @can('view user')
                                            <a href="{{ url('users/'.$user->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View User"
                                               data-bs-toggle="tooltip"
                                               data-bs-placement="top">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            @endcan

                                            @can('update user')
                                            <a href="{{ url('users/'.$user->id.'/edit') }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit User"
                                               data-bs-toggle="tooltip"
                                               data-bs-placement="top">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete user')
                                            <form action="{{ url('users/'.$user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete User"
                                                        data-bs-toggle="tooltip"
                                                        data-bs-placement="top"
                                                        onclick="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($users->isEmpty())
                    <div class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <h5>No Users Found</h5>
                            <p class="mb-3">There are no users in the system yet.</p>
                            @can('create user')
                            <a href="{{ url('users/create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Create First User
                            </a>
                            @endcan
                        </div>
                    </div>
                    @endif
                    
                    @if($users->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $users->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.table-responsive {
    max-height: 500px;
    overflow-y: auto;
}
.table th {
    position: sticky;
    top: 0;
    background-color: #f8f9fa;
    z-index: 10;
}
.badge {
    font-size: 0.75em;
    font-weight: 500;
}
.rounded-circle {
    border-radius: 50% !important;
}
.btn-circle {
    border-radius: 50%;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Add loading state to delete buttons
    const deleteForms = document.querySelectorAll('form[method="DELETE"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            const originalHTML = button.innerHTML;
            
            button.innerHTML = '<i class="fas fa-spinner fa-spin fa-xs"></i>';
            button.disabled = true;
            
            // Revert after 5 seconds if still on page (in case of error)
            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
            }, 5000);
        });
    });

    // Add search functionality (optional enhancement)
    const addSearchFunctionality = () => {
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.placeholder = 'Search users...';
        searchInput.className = 'form-control form-control-sm';
        searchInput.style.maxWidth = '250px';
        
        const cardHeader = document.querySelector('.card-header .d-flex');
        if (cardHeader) {
            cardHeader.insertBefore(searchInput, cardHeader.lastElementChild);
            
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    };

    // Uncomment the line below if you want to add search functionality
    // addSearchFunctionality();
});
</script>
@endsection