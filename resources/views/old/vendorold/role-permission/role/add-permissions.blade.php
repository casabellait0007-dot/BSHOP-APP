@extends('vendor.main')
@section('content')  
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif                            
            
            <div class="card shadow">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-user-tag text-primary me-2"></i>Role: {{ $role->name }}
                        </h4>
                        <a href="{{ url('roles') }}" class="btn btn-outline-danger">
                            <i class="fas fa-arrow-left me-1"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ url('roles/'.$role->id.'/give-permissions') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            @error('permission')
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}
                            </div>
                            @enderror

                            <label class="form-label mb-3">
                                <i class="fas fa-key text-primary me-1"></i>Permissions
                            </label>

                            <div class="row">
                                @foreach ($permissions as $permission)
                                <div class="col-md-3 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" 
                                               name="permission[]" value="{{ $permission->name }}"
                                               id="permission_{{ $permission->id }}"
                                               {{ in_array($permission->id, $rolePermissions) ? 'checked':'' }}>
                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                            <i class="fas fa-shield-alt text-success me-1"></i>{{ $permission->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Permissions
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection