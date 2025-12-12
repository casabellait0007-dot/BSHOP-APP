@extends('admin.main')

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

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-box text-primary me-2"></i>Products Management
                        </h5>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Product
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="80" class="px-3 py-2">Image</th>
                                    <th class="px-3 py-2">Product Info</th>
                                    <th class="px-3 py-2">Categories</th>
                                    <th class="px-3 py-2">Brands</th>
                                    <th class="px-3 py-2">Stock</th>
                                    <th class="px-3 py-2">Price</th>
                                    <th class="px-3 py-2">Created</th>
                                    <th width="120" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                <tr>
                                    <td class="px-3 py-2 text-center">
                                        @if($product->images->count() > 0)
                                            <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="img-thumbnail"
                                                 style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 60px; height: 60px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-bold text-dark mb-1">{{ $product->name }}</div>
                                        <small class="text-muted">Code: {{ $product->product_code }}</small>
                                        @if($product->attributes->count() > 0)
                                            <div class="mt-1">
                                                @foreach($product->attributes->take(2) as $attribute)
                                                    <span class="badge bg-light text-dark border me-1">
                                                        {{ $attribute->name }}: {{ $attribute->value }}
                                                    </span>
                                                @endforeach
                                                @if($product->attributes->count() > 2)
                                                    <small class="text-muted">+{{ $product->attributes->count() - 2 }} more</small>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($product->categories->take(2) as $category)
                                            <span class="badge bg-info mb-1">{{ $category->name }}</span>
                                            @if(!$loop->last)<br>@endif
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($product->brands->take(2) as $brand)
                                            <span class="badge bg-warning text-dark mb-1">{{ $brand->name }}</span>
                                            @if(!$loop->last)<br>@endif
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                            {{ $product->stock }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        @if($product->sale_price && $product->sale_price < $product->regular_price)
                                            <span class="text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                                            <small class="text-muted text-decoration-line-through d-block">
                                                ${{ number_format($product->regular_price, 2) }}
                                            </small>
                                        @else
                                            <span class="fw-bold">${{ number_format($product->regular_price, 2) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        <small>{{ $product->created_at->format('d M Y') }}</small>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="{{ route('products.show', $product->id) }}" 
                                               class="btn btn-sm btn-outline-info"
                                               title="View"
                                               style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product->id) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Edit"
                                               style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete"
                                                        style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-box-open fa-2x mb-3"></i>
                                            <p>No products found.</p>
                                            <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
                                                <i class="fas fa-plus me-1"></i> Create First Product
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $products->links('pagination::bootstrap-5') }}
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
    max-height: 600px;
    overflow-y: auto;
}
.badge {
    font-size: 0.75em;
}
</style>
@endsection