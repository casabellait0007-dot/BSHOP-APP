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
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-user-shield text-primary me-2"></i>Roles Management
                        </h5>
                        @can('create role')
                        <a href="{{ url('roles/create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Role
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
                                        <i class="fas fa-tag me-1"></i>Name
                                    </th>
                                    <th scope="col" class="px-3 py-2 text-center">
                                        <i class="fas fa-cogs me-1"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($roles as $role)
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $role->id }}</span>
                                    </td>
                                    <td class="px-3 py-2 fw-bold">
                                        <i class="fas fa-user-tag text-primary me-1"></i>{{ $role->name }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ url('roles/'.$role->id.'/give-permissions') }}" 
                                               class="btn btn-sm btn-outline-warning rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Manage Permissions">
                                                <i class="fas fa-key fa-xs"></i>
                                            </a>

                                            @can('update role')
                                            <a href="{{ url('roles/'.$role->id.'/edit') }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Role">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete role')
                                            <a href="{{ url('roles/'.$role->id.'/delete') }}" 
                                               class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Delete Role"
                                               onclick="return confirm('Are you sure you want to delete this role?')">
                                                <i class="fas fa-trash fa-xs"></i>
                                            </a>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($roles->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $roles->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection