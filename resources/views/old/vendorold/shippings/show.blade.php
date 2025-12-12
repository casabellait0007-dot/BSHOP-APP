@extends('vendor.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Shipping Method Details
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fa-solid fa-circle-arrow-left"></i></a>
            </h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Shipping Information</h5>
                    <p><strong>ID:</strong> {{ $shipping->id }}</p>
                    <p><strong>Class:</strong> {{ $shipping->class }}</p>
                    <p><strong>Name:</strong> {{ $shipping->name }}</p>
                    <p><strong>API Token:</strong> {{ $shipping->api_token ? '****' . substr($shipping->api_token, -4) : 'N/A' }}</p>
                    <p><strong>API Link:</strong> {{ $shipping->api_link ?? 'N/A' }}</p>
                    <p><strong>Created At:</strong> {{ $shipping->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ $shipping->updated_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('shippings.edit', $shipping->id) }}" class="btn btn-outline-success"><i class="fa-solid fa-pen-to-square"></i></a>
                <form action="{{ route('shippings.destroy', $shipping->id) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection