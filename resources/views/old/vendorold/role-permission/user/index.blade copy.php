@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Users
                @can('create user')
                <a href="{{ url('users/create') }}" class="btn btn-primary float-end">Add User</a>
                @endcan
            </h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="sticky-top">
                        <tr class="bg-light">
                            <th class="position-sticky top-0 bg-light">ID</th>
                            <th class="position-sticky top-0 bg-light">Name</th>
                            <th class="position-sticky top-0 bg-light">Email</th>
                            <th class="position-sticky top-0 bg-light">User Type</th>
                            <th class="position-sticky top-0 bg-light">Phone</th>
                            <th class="position-sticky top-0 bg-light">Roles</th>
                            <th class="position-sticky top-0 bg-light">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->usertype) }}</td>
                            <td>{{ $user->phone ?? 'N/A' }}</td>
                            <td>
                                @if (!empty($user->getRoleNames()))
                                    @foreach ($user->getRoleNames() as $rolename)
                                        <label class="badge bg-primary mx-1">{{ $rolename }}</label>
                                    @endforeach
                                @endif
                            </td>
                            <td>
                                @can('update user')
                                <a href="{{ url('users/'.$user->id.'/edit') }}" 
                                class="btn btn-success btn-sm mx-1" title="Edit">
                                <i class="fa fa-edit"></i>
                                </a>
                                @endcan

                                @can('delete user')
                                <a href="{{ url('users/'.$user->id.'/delete') }}" 
                                class="btn btn-danger btn-sm mx-1" 
                                onclick="return confirm('Are you sure you want to delete this user?')" 
                                title="Delete">
                                <i class="fa fa-trash"></i>
                                </a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection