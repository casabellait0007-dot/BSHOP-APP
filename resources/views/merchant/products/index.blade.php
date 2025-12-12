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
                                    <th scope="col" class="px-3 py-2 text-center" width="80">No</th>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th width="80" class="px-3 py-2">Image</th>
                                    <th scope="col" class="px-3 py-2">Product Code</th>
                                    <th scope="col" class="px-3 py-2">Attributes</th>
                                    <th scope="col" class="px-3 py-2">Categories</th>
                                    <th scope="col" class="px-3 py-2">Brands</th>
                                    <th scope="col" class="px-3 py-2">Stock</th>
                                    <th scope="col" class="px-3 py-2">Price</th>
                                    <th scope="col" class="px-3 py-2">Barcode</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $startingNumber = ($products->currentPage() - 1) * $products->perPage() + 1;
                                @endphp
                                @forelse ($products as $product)
                                <tr>
                                    <td class="px-3 py-2 text-center fw-bold text-primary">
                                        {{ str_pad($startingNumber++, 5, '0', STR_PAD_LEFT) }}
                                    </td>
                                    <td class="px-3 py-2">{{ $product->id }}</td>
                                    <td class="px-3 py-2 fw-bold">{{ $product->name }}</td>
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
                                        <span class="badge bg-dark">{{ $product->product_code }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($product->attributes as $attribute)
                                            <span class="badge bg-light text-dark mb-1">
                                                {{ $attribute->name }}: {{ $attribute->value }}
                                            </span>
                                            @if(!$loop->last)<br>@endif
                                        @endforeach
                                        @if($product->attributes->count() == 0)
                                            <span class="text-muted">No attributes</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($product->categories as $category)
                                            <span class="badge bg-info mb-1">{{ $category->name }}</span>
                                        @endforeach
                                    </td>
                                    <td class="px-3 py-2">
                                        @foreach($product->brands as $brand)
                                            <span class="badge bg-warning mb-1">{{ $brand->name }}</span>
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
                                        @if($product->barcode)
                                            <small class="text-muted">{{ $product->barcode }}</small>
                                            <div class="mt-1">
                                                {!! $product->barcode_image !!}
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">No Barcode</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">
                                         <span class="badge bg-light text-dark">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $product->created_at->format('d M Y') }}
                                        </span>
                                    </td>                                   
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center py-4">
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
/* Style for the No column */
td:first-child {
    background-color: #f8f9fa;
    font-family: 'Courier New', monospace;
    font-size: 0.9em;
}
</style>
@endsection