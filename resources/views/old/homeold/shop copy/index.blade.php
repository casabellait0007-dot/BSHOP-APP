@extends('home.main')

@section('title', 'Shop - BShop')

@push('styles')
<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid #e9ecef;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    .filter-section {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 30px;
    }
    .filter-btn {
        transition: all 0.3s ease;
    }
    .filter-btn.active {
        background-color: #007bff;
        color: white;
        border-color: #007bff;
    }
    .price-range {
        background: #fff;
        border-radius: 5px;
        padding: 15px;
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-2">Our Products</h1>
            <p class="text-muted">Discover our amazing collection of products</p>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="filter-section">
                <!-- Categories Filter -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-list me-2"></i>Categories
                    </h5>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-outline-primary btn-sm filter-btn category-filter active" 
                                data-category-id="">
                            All Categories
                        </button>
                        @foreach($categories as $category)
                        <button class="btn btn-outline-primary btn-sm filter-btn category-filter" 
                                data-category-id="{{ $category->id }}">
                            {{ $category->name }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Brands Filter -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-tags me-2"></i>Brands
                    </h5>
                    <div class="d-flex flex-wrap gap-2">
                        <button class="btn btn-outline-success btn-sm filter-btn brand-filter active" 
                                data-brand-id="">
                            All Brands
                        </button>
                        @foreach($brands as $brand)
                        <button class="btn btn-outline-success btn-sm filter-btn brand-filter" 
                                data-brand-id="{{ $brand->id }}">
                            {{ $brand->name }}
                        </button>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range Filter -->
                <div class="mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-dollar-sign me-2"></i>Price Range
                    </h5>
                    <div class="price-range">
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" 
                                       id="min-price" placeholder="Min" min="0">
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control form-control-sm" 
                                       id="max-price" placeholder="Max" min="0">
                            </div>
                        </div>
                        <button class="btn btn-primary btn-sm w-100 mt-2" id="apply-price">
                            Apply
                        </button>
                    </div>
                </div>

                <!-- Attributes Filter -->
                @foreach($attributes as $name => $values)
                <div class="mb-4">
                    <h6 class="mb-2">{{ ucfirst($name) }}</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($values as $attribute)
                        <button class="btn btn-outline-info btn-sm filter-btn attribute-filter" 
                                data-attribute-name="{{ $name }}" 
                                data-attribute-value="{{ $attribute->value }}">
                            {{ $attribute->value }}
                        </button>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <!-- Clear Filters -->
                <div class="text-center">
                    <button class="btn btn-outline-danger btn-sm w-100" id="clear-filters">
                        <i class="fas fa-times me-1"></i>Clear All Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Products Section -->
        <div class="col-lg-9 col-md-8">
            <!-- Products Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="text-muted" id="products-count">
                        Showing {{ $products->count() }} of {{ $products->total() }} products
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted">Sort by:</span>
                    <select class="form-select form-select-sm" id="sort-products" style="width: auto;">
                        <option value="newest">Newest</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="name">Name A-Z</option>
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