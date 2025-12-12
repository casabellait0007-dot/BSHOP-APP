@if($products->count() > 0)
<div class="row" id="products-container-inner">
    @foreach($products as $product)
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4"> {{-- Changed to col-xl-3 for 4 cards per row --}}
        <div class="card product-card h-100">
            <!-- Product Image -->
            <div class="position-relative overflow-hidden">
                @if($product->images->count() > 0)
                <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                     class="card-img-top" alt="{{ $product->name }}"
                     style="height: 200px; object-fit: cover;">
                @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                     style="height: 200px;">
                    <i class="fas fa-image fa-2x text-muted"></i>
                </div>
                @endif
                
                <!-- Sale Badge -->
                @if($product->sale_price && $product->sale_price < $product->regular_price)
                <span class="position-absolute top-0 start-0 badge bg-danger m-2">
                    -{{ number_format((($product->regular_price - $product->sale_price) / $product->regular_price) * 100) }}%
                </span>
                @endif

                <!-- Stock Badge -->
                <span class="position-absolute top-0 end-0 badge bg-{{ $product->stock > 0 ? 'success' : 'secondary' }} m-2">
                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                </span>
            </div>

            <div class="card-body d-flex flex-column">
                <!-- Product Name -->
                <h5 class="card-title" style="font-size: 1rem; min-height: 3rem;">{{ Str::limit($product->name, 50) }}</h5>
                
                <!-- Categories -->
                @if($product->categories->count() > 0)
                <div class="mb-2">
                    @foreach($product->categories->take(1) as $category)
                    <span class="badge bg-primary me-1 mb-1" style="font-size: 0.7rem;">{{ $category->name }}</span>
                    @endforeach
                </div>
                @endif

                <!-- Brands -->
                @if($product->brands->count() > 0)
                <div class="mb-2">
                    @foreach($product->brands->take(1) as $brand)
                    <span class="badge bg-success me-1 mb-1" style="font-size: 0.7rem;">{{ $brand->name }}</span>
                    @endforeach
                </div>
                @endif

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

                    <!-- Attributes -->
                    @if($product->attributes->count() > 0)
                    <div class="product-attributes small text-muted mb-3">
                        @foreach($product->attributes->take(1) as $attribute)
                        <div>{{ $attribute->name }}: {{ $attribute->value }}</div>
                        @endforeach
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('products.show', $product->id) }}" 
                           class="btn btn-primary btn-sm">
                            <i class="fas fa-eye me-1"></i>View Details
                        </a>
                        {{-- In the product card action buttons section --}}
                            @if($product->stock > 0)
                            <button class="btn btn-outline-success btn-sm add-to-cart" 
                                    data-product-id="{{ $product->id }}"
                                    data-product-name="{{ $product->name }}"
                                    data-product-price="{{ $product->sale_price ?? $product->regular_price }}"
                                    data-product-image="{{ $product->images->count() > 0 ? asset('storage/' . $product->images->first()->image_url) : '' }}">
                                <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                            </button>
                            @else
                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                Out of Stock
                            </button>
                            @endif
                        <!-- @if($product->stock > 0)
                        <button class="btn btn-outline-success btn-sm add-to-cart" 
                                data-product-id="{{ $product->id }}">
                            <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                        </button>
                        @else
                        <button class="btn btn-outline-secondary btn-sm" disabled>
                            Out of Stock
                        </button>
                        @endif -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="text-center py-5">
    <div class="empty-state">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h4>No products found</h4>
        <p class="text-muted">Try adjusting your filters or search terms</p>
        <button class="btn btn-primary" id="reset-filters-empty">
            Reset Filters
        </button>
    </div>
</div>
@endif