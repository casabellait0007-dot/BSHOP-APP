@extends('merchant.template.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-copyright text-primary me-2"></i>Brands Management
                        </h5>
                        <a href="{{ route('brands.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Brand
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-2 text-center">No</th>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Image</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Type</th>
                                    <th scope="col" class="px-3 py-2">Parent</th>
                                    <th scope="col" class="px-3 py-2">Products</th>
                                    <th scope="col" class="px-3 py-2">Sub-brands</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $counter = ($brands->currentPage() - 1) * $brands->perPage() + 1;
                                @endphp
                                @forelse ($brands as $brand)
                                <tr>
                                    <td class="px-3 py-2 text-center fw-bold text-primary">
                                        {{ sprintf('%05d', $counter) }}
                                    </td>
                                    <td class="px-3 py-2">{{ $brand->id }}</td>
                                    <td class="px-3 py-2">
                                        @if($brand->image)
                                            <img src="{{ asset('storage/' . $brand->image) }}" 
                                                 alt="{{ $brand->name }}" 
                                                 class="rounded" 
                                                 width="50" 
                                                 height="50" 
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-secondary"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 fw-bold">{{ $brand->name }}</td>
                                    <td class="px-3 py-2">
                                        @if($brand->parent_id)
                                            <span class="badge bg-info">Sub-brand</span>
                                        @else
                                            <span class="badge bg-success">Main Brand</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $brand->parent->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-primary">{{ $brand->products->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-secondary">{{ $brand->children->count() }}</span>
                                    </td>
                                    {{-- <td class="px-3 py-2">{{ $brand->created_at->format('d M Y') }}</td> --}}
                                    <td class="px-3 py-2">
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $brand->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('brands.show', $brand->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('brands.edit', $brand->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('brands.destroy', $brand->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this brand?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @php $counter++ @endphp
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">No brands found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($brands->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $brands->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-size: 0.75em;
    }
</style>
@endsection