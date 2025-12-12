@extends('admin.template.main')
@section('content')
<div class="container mt-5">
    <div class="container m-5">
        <a href="{{ route('main.roles.index') }}" class="btn btn-outline-primary mx-1">Roles</a>
        <a href="{{ route('main.permissions.index') }}" class="btn btn-outline-info mx-1">Permissions</a>
        <a href="{{ route('main.users.index') }}" class="btn btn-outline-warning mx-1">Users</a>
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
                            <i class="fas fa-key text-primary me-2"></i>Permissions Management
                        </h5>
                        @can('create permission')
                        <a href="{{ route('main.permissions.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Permission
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
                                @foreach ($permissions as $permission)
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $permission->id }}</span>
                                    </td>
                                    <td class="px-3 py-2 fw-bold">
                                        <i class="fas fa-key text-warning me-1"></i>{{ $permission->name }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            @can('update permission')
                                            <a href="{{ route('main.permissions.edit', $permission) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit Permission">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            @endcan

                                            @can('delete permission')
                                            <form action="{{ route('main.permissions.destroy', $permission) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this permission?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete Permission">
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
                    
                    @if($permissions->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $permissions->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection