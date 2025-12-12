@extends('home.main')

@section('title', 'Shop - BShop')

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">Filter Products</h5>
                </div>
                <div class="card-body">
                    <!-- Reset Filter -->
                    <div class="mb-4">
                        <button class="btn btn-outline-primary btn-sm w-100" id="reset-filters-btn">
                            <i class="fas fa-refresh me-1"></i> Reset All Filters
                        </button>
                    </div>

                    <!-- Categories Filter -->
                    <div class="filter-section mb-4">
                        <h6 class="fw-bold mb-3">Categories</h6>
                        <div class="category-filters">
                            @foreach($categories as $category)
                            <div class="form-check mb-2">
                                <input class="form-check-input category-filter" type="radio" 
                                       name="category" id="category-{{ $category->id }}" 
                                       value="{{ $category->id }}">
                                <label class="form-check-label" for="category-{{ $category->id }}">
                                    {{ $category->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Brands Filter -->
                    <div class="filter-section mb-4">
                        <h6 class="fw-bold mb-3">Brands</h6>
                        <div class="brand-filters">
                            @foreach($brands as $brand)
                            <div class="form-check mb-2">
                                <input class="form-check-input brand-filter" type="radio" 
                                       name="brand" id="brand-{{ $brand->id }}" 
                                       value="{{ $brand->id }}">
                                <label class="form-check-label" for="brand-{{ $brand->id }}">
                                    {{ $brand->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Attributes Filter -->
                    <div class="filter-section">
                        <h6 class="fw-bold mb-3">Attributes</h6>
                        <div class="attribute-filters">
                            @foreach($attributes as $attributeName => $attributeValues)
                            <div class="attribute-group mb-3">
                                <h6 class="small fw-bold text-muted">{{ $attributeName }}</h6>
                                @foreach($attributeValues as $attribute)
                                <div class="form-check mb-1">
                                    <input class="form-check-input attribute-filter" type="radio" 
                                           name="attribute" id="attr-{{ Str::slug($attributeName) }}-{{ Str::slug($attribute->value) }}"
                                           data-attribute-name="{{ $attributeName }}" 
                                           data-attribute-value="{{ $attribute->value }}">
                                    <label class="form-check-label small" for="attr-{{ Str::slug($attributeName) }}-{{ Str::slug($attribute->value) }}">
                                        {{ $attribute->value }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Sorting and Product Count -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <p class="mb-0 text-muted">
                        Showing <span id="product-count">{{ $products->total() }}</span> products
                    </p>
                </div>
                <div class="sorting-options">
                    <select class="form-select form-select-sm" id="sort-products">
                        <option value="newest">Newest First</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="name">Name: A to Z</option>
                    </select>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="products-container">
                @include('home.shop.products-grid')
            </div>

            <!-- Pagination -->
            <div id="pagination-container">
                @include('home.shop.pagination')
            </div>
        </div>
    </div>
</div>

@include('home.shop.filter-scripts')
@endsection