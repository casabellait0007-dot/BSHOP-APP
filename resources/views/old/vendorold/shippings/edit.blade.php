@extends('vendor.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Edit Shipping Method
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fa-solid fa-circle-arrow-left"></i></a>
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

            <form action="{{ route('shippings.update', $shipping->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="class" class="form-label">Class</label>
                    <input type="text" class="form-control" id="class" name="class" 
                           value="{{ old('class', $shipping->class) }}" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name', $shipping->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="api_token" class="form-label">API Token</label>
                    <input type="text" class="form-control" id="api_token" name="api_token" 
                           value="{{ old('api_token', $shipping->api_token) }}">
                    <small class="form-text text-muted">Leave empty if you don't want to change the token</small>
                </div>

                <div class="mb-3">
                    <label for="api_link" class="form-label">API Link</label>
                    <input type="url" class="form-control" id="api_link" name="api_link" 
                           value="{{ old('api_link', $shipping->api_link) }}">
                </div>

                <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-arrows-rotate"></i> Update</button>
            </form>
        </div>
    </div>
</div>
@endsection