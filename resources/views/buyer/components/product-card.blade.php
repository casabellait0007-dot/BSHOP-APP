<div class="card product-card h-100">
    <div class="position-relative">
        @if($product->images->count() > 0)
            <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                 class="card-img-top product-image" alt="{{ $product->name }}">
        @else
            <div class="card-img-top product-image bg-light d-flex align-items-center justify-content-center">
                <i class="fas fa-image fa-2x text-muted"></i>
            </div>
        @endif
        
        <!-- Sale Badge -->
        @if($product->sale_price && $product->sale_price < $product->regular_price)
            <span class="position-absolute top-0 start-0 badge bg-danger m-2 product-badge">
                -{{ $product->discount_percentage }}%
            </span>
        @endif

        <!-- Stock Badge -->
        <span class="position-absolute top-0 end-0 badge bg-{{ $product->stock > 0 ? 'success' : 'secondary' }} m-2">
            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
        </span>

        <!-- Quick Actions -->
        <div class="position-absolute bottom-0 start-0 end-0 p-2 quick-actions" style="background: rgba(255,255,255,0.9); display: none;">
            <div class="d-flex justify-content-center gap-2">
                <button class="btn btn-primary btn-sm add-to-cart" 
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->name }}">
                    <i class="fas fa-shopping-cart"></i>
                </button>
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-eye"></i>
                </a>
                <button class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-heart"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="card-body d-flex flex-column">
        <!-- Categories -->
        @if($product->categories->count() > 0)
            <div class="mb-2">
                @foreach($product->categories->take(1) as $category)
                    <span class="badge bg-primary me-1 mb-1" style="font-size: 0.7rem;">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>
        @endif

        <!-- Product Name -->
        <h6 class="card-title" style="min-height: 3rem;">{{ Str::limit($product->name, 50) }}</h6>

        <!-- Price -->
        <div class="mt-auto">
            <p class="card-text mb-2">
                @if($product->sale_price && $product->sale_price < $product->regular_price)
                    <span class="h5 text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                    <small class="text-muted text-decoration-line-through ms-1">
                        ${{ number_format($product->regular_price, 2) }}
                    </small>
                @else
                    <span class="h5 fw-bold text-dark">${{ number_format($product->regular_price, 2) }}</span>
                @endif
            </p>

            <!-- Rating -->
            <div class="product-rating mb-2">
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star text-warning"></i>
                <i class="fas fa-star-half-alt text-warning"></i>
                <small class="text-muted">(4.5)</small>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2">
                @if($product->stock > 0)
                    <button class="btn btn-outline-success btn-sm add-to-cart" 
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}">
                        <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                    </button>
                @else
                    <button class="btn btn-outline-secondary btn-sm" disabled>
                        Out of Stock
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.quick-actions {
    transition: all 0.3s ease;
}

.product-card:hover .quick-actions {
    display: block !important;
}
</style>