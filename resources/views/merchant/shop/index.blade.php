@extends('home.main')

@section('title', 'Shop - BShop')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Our Products</h1>
        </div>
    </div>
    
    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3 mb-4">
            @include('home.shop.sidebar')
        </div>
        
        <!-- Products Grid -->
        <div class="col-lg-9">
            <!-- Sorting and Results Info -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="results-info">
                    Showing <span id="results-count">{{ $products->count() }}</span> of <span id="total-results">{{ $products->total() }}</span> products
                </div>
                <div class="sort-by">
                    <label for="sort-products" class="form-label me-2">Sort by:</label>
                    <select class="form-select form-select-sm sorting-options" id="sort-products" style="width: auto; display: inline-block;">
                        <option value="newest">Newest</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="name">Name: A to Z</option>
                    </select>
                </div>
            </div>
            
            <!-- Products Container -->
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