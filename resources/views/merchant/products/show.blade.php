@extends('merchant.template.main')

@section('content')
<div class="container mt-5 mb-3">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>Product Details
                </h5>
                <div>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-danger me-2">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="row">
                <!-- Product Images -->
                <div class="col-md-5">
                    @if($product->images->count() > 0)
                        <div class="mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-image text-primary me-2"></i>Product Images
                            </h5>
                            
                            <!-- Main Large Image -->
                            <div class="main-image-container mb-3">
                                <img id="mainImage" 
                                     src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                                     alt="Product Main Image" 
                                     class="img-fluid rounded shadow-sm main-product-image"
                                     data-bs-toggle="modal" data-bs-target="#imageModal">
                            </div>
                            
                            <!-- Image Thumbnails -->
                            @if($product->images->count() > 1)
                                <div class="image-thumbnails">
                                    <div class="row">
                                        @foreach($product->images as $index => $image)
                                            <div class="col-4 col-sm-3 mb-2">
                                                <img src="{{ asset('storage/' . $image->image_url) }}" 
                                                    alt="Product Thumbnail {{ $index+1 }}" 
                                                    class="img-fluid rounded shadow-sm product-thumbnail {{ $index === 0 ? 'active' : '' }}"
                                                    onclick="changeMainImage('{{ asset('storage/' . $image->image_url) }}', this)">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Product Information -->
                <div class="col-md-7">
                    <div class="product-info">
                        <h2 class="text-primary mb-3">{{ $product->name }}</h2>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <strong class="text-muted">
                                        <i class="fas fa-barcode me-1"></i>Product Code:
                                    </strong>
                                    <span class="badge bg-secondary ms-2">{{ $product->product_code }}</span>
                                </div>
                                
                                <div class="info-item mb-3">
                                    <strong class="text-muted">
                                        <i class="fas fa-folder me-1"></i>Categories:
                                    </strong>
                                    <div class="mt-1">
                                        @foreach($product->categories as $category)
                                            <span class="badge bg-info me-1 mb-1">{{ $category->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="info-item mb-3">
                                    <strong class="text-muted">
                                        <i class="fas fa-cubes me-1"></i>Stock:
                                    </strong>
                                    <span class="badge bg-{{ $product->stock_status_color }} ms-2">
                                        {{ $product->stock }} items
                                    </span>
                                </div>
                                
                                <div class="info-item mb-3">
                                    <strong class="text-muted">
                                        <i class="fas fa-copyright me-1"></i>Brands:
                                    </strong>
                                    <div class="mt-1">
                                        @foreach($product->brands as $brand)
                                            <span class="badge bg-warning text-dark me-1 mb-1">{{ $brand->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="pricing-section mb-4 p-3 bg-light rounded">
                            <div class="row text-center">
                                <div class="col-md-6">
                                    <h4 class="text-success mb-0">${{ number_format($product->regular_price, 2) }}</h4>
                                    <small class="text-muted">Regular Price</small>
                                </div>
                                @if($product->sale_price)
                                    <div class="col-md-6">
                                        <h4 class="text-danger mb-0">${{ number_format($product->sale_price, 2) }}</h4>
                                        <small class="text-muted">Sale Price</small>
                                        <div class="mt-1">
                                            <span class="badge bg-danger">Save {{ $product->discount_percentage }}%</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Description -->
                        @if($product->description)
                            <div class="description-section mb-4">
                                <h5 class="border-bottom pb-2">
                                    <i class="fas fa-align-left me-2"></i>Description
                                </h5>
                                <p class="text-muted">{{ $product->description }}</p>
                            </div>
                        @endif

                        <!-- Specifications -->
                        <div class="specs-section mb-4">
                            <h5 class="border-bottom pb-2">
                                <i class="fas fa-ruler me-2"></i>Specifications
                            </h5>
                            <div class="row">
                                @if($product->weight)
                                <div class="col-md-6">
                                    <strong>Weight:</strong> {{ $product->weight }} {{ $product->weight_unit }}
                                </div>
                                @endif
                                @if($product->dimensions !== 'N/A')
                                <div class="col-md-6">
                                    <strong>Dimensions:</strong> {{ $product->dimensions }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attributes Section -->
            @if($product->attributes->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-list me-2"></i>Product Attributes
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="30%">Attribute Name</th>
                                                <th>Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($product->attributes as $attribute)
                                                <tr>
                                                    <td><strong>{{ $attribute->name }}</strong></td>
                                                    <td>{{ $attribute->value }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Related Products Section -->
            @if($product->relatedProducts->count() > 0)
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-link me-2"></i>Related Products ({{ $product->relatedProducts->count() }})
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($product->relatedProducts as $related)
                                        <div class="col-md-4 mb-3">
                                            <div class="card h-100 related-product-card">
                                                <div class="card-body text-center">
                                                    @if($related->relatedProduct->images->count() > 0)
                                                        <img src="{{ asset('storage/' . $related->relatedProduct->images->first()->image_url) }}" 
                                                             alt="{{ $related->relatedProduct->name }}"
                                                             class="img-fluid mb-3 rounded"
                                                             style="width: 100px; height: 100px; object-fit: cover;">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center mb-3 mx-auto"
                                                             style="width: 100px; height: 100px;">
                                                            <i class="fas fa-image text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <h6 class="card-title">{{ $related->relatedProduct->name }}</h6>
                                                    <p class="card-text small text-muted mb-1">
                                                        Code: {{ $related->relatedProduct->product_code }}
                                                    </p>
                                                    <p class="card-text mb-1">
                                                        <strong class="text-success">
                                                            ${{ number_format($related->relatedProduct->regular_price, 2) }}
                                                        </strong>
                                                    </p>
                                                    <p class="card-text small mb-2">
                                                        Stock: 
                                                        <span class="badge bg-{{ $related->relatedProduct->stock_status_color }}">
                                                            {{ $related->relatedProduct->stock }}
                                                        </span>
                                                    </p>
                                                    <a href="{{ route('products.show', $related->relatedProduct->id) }}" 
                                                       class="btn btn-outline-primary btn-sm w-100">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Last updated: {{ $product->updated_at->format('M d, Y \\a\\t h:i A') }}
                            </small>
                        </div>
                            {{-- <div>
                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary me-2">
                                    <i class="fas fa-edit me-1"></i> Edit Product
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                        <i class="fas fa-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">{{ $product->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product Image" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<style>
.info-item {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}
.pricing-section {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
.related-product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.related-product-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Image Gallery Styles */
.main-product-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.main-product-image:hover {
    transform: scale(1.02);
}

.product-thumbnail {
    width: 100%;
    height: 100px;
    object-fit: cover;
    cursor: pointer;
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.product-thumbnail:hover {
    border-color: #007bff;
    transform: scale(1.05);
}

.product-thumbnail.active {
    border-color: #007bff;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.25);
}

.image-thumbnails .row {
    margin: 0 -5px;
}

.image-thumbnails .col-4,
.image-thumbnails .col-sm-3 {
    padding: 0 5px;
}

/* Modal Styles */
#modalImage {
    max-height: 70vh;
    width: auto;
    max-width: 100%;
}
</style>

<script>
// Function to change the main image when a thumbnail is clicked
function changeMainImage(src, element) {
    // Update the main image source
    document.getElementById('mainImage').src = src;
    
    // Update the modal image source as well
    document.getElementById('modalImage').src = src;
    
    // Remove active class from all thumbnails
    document.querySelectorAll('.product-thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
    });
    
    // Add active class to the clicked thumbnail
    element.classList.add('active');
}

// Initialize modal with the first image
document.addEventListener('DOMContentLoaded', function() {
    const firstImage = "{{ $product->images->count() > 0 ? asset('storage/' . $product->images->first()->image_url) : '' }}";
    document.getElementById('modalImage').src = firstImage;
    
    // Add click event to main image to open modal
    document.getElementById('mainImage').addEventListener('click', function() {
        const modal = new bootstrap.Modal(document.getElementById('imageModal'));
        modal.show();
    });
});
</script>
@endsection