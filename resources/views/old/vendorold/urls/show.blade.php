@extends('vendor.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>URL Details
                </h5>
                <a href="{{ route('urls.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>URL Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $url->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $url->name }}</p>
                        <p><strong><i class="fas fa-link text-secondary me-1"></i> Link:</strong> 
                            <a href="{{ $url->link }}" target="_blank">{{ $url->link }}</a>
                        </p>
                        <p><strong><i class="fas fa-folder text-secondary me-1"></i> Category:</strong> {{ $url->category->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-copyright text-secondary me-1"></i> Brand:</strong> {{ $url->brand->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-box text-secondary me-1"></i> Product:</strong> {{ $url->product->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $url->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $url->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('urls.edit', $url->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('urls.destroy', $url->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this URL?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection