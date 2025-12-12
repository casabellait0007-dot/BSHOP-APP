@extends('vendor.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Create Shipping Method
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fas fa-circle-left"></i></a>
            </h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-warning">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('shippings.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="class" class="form-label">Class</label>
                    <input type="text" class="form-control" id="class" name="class" 
                           value="{{ old('class') }}" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="api_token" class="form-label">API Token</label>
                    <input type="text" class="form-control" id="api_token" name="api_token" 
                           value="{{ old('api_token') }}">
                </div>

                <div class="mb-3">
                    <label for="api_link" class="form-label">API Link</label>
                    <input type="url" class="form-control" id="api_link" name="api_link" 
                           value="{{ old('api_link') }}">
                </div>

                <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </form>
        </div>
    </div>
</div>
@endsection