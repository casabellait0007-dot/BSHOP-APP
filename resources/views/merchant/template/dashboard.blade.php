@extends('merchant.template.main')
@section('content')
<div class="container mt-5">
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-md-3">
            <div class="card card-stats shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <div class="icon-big text-center">
                                <i class="fas fa-box text-primary"></i>
                            </div>
                        </div>
                        <div class="col-7 d-flex align-items-center">
                            <div class="numbers">
                                <p class="card-category text-muted">Product</p>
                                <h4 class="card-title text-dark">{{ \App\Models\Product::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="#" class="text-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <div class="icon-big text-center">
                                <i class="fas fa-list-alt text-success"></i>
                            </div>
                        </div>
                        <div class="col-7 d-flex align-items-center">
                            <div class="numbers">
                                <p class="card-category text-muted">Categorys</p>
                                <h4 class="card-title text-dark">{{ \App\Models\Category::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="#" class="text-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <div class="icon-big text-center">
                                <i class="fas fa-copyright text-info"></i>
                            </div>
                        </div>
                        <div class="col-7 d-flex align-items-center">
                            <div class="numbers">
                                <p class="card-category text-muted">Brands</p>
                                <h4 class="card-title text-dark">{{ \App\Models\Brand::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="#" class="text-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-5">
                            <div class="icon-big text-center">
                                <i class="fas fa-link text-warning"></i>
                            </div>
                        </div>
                        <div class="col-7 d-flex align-items-center">
                            <div class="numbers">
                                <p class="card-category text-muted">Related Product</p>
                                <h4 class="card-title text-dark">{{ \App\Models\RelatedProduct::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="#related-products-section" class="text-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Charts -->
    <div class="row mt-5">
        <div class="col-md-6">
            <div class="card shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Related Product - Line Chart</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="relatedProductsLineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Related Product - Bar Chart</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="relatedProductsBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Table -->
    {{-- <div class="row mt-5" id="related-products-section">
        <div class="col-md-12">
            <div class="card shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Related Products</h5>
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
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Main Product</th>
                                    <th scope="col" class="px-3 py-2">Related Product</th>
                                    <th scope="col" class="px-3 py-2">Price</th>
                                    <th scope="col" class="px-3 py-2">Stock</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $relatedProducts = \App\Models\RelatedProduct::with([
                                        'product.category', 
                                        'product.brand',
                                        'relatedProduct.category',
                                        'relatedProduct.brand'
                                    ])
                                    ->orderBy('created_at', 'desc')
                                    ->take(10)
                                    ->get();
                                @endphp
                                
                                @forelse ($relatedProducts as $related)
                                @php
                                    $mainProduct = $related->product;
                                    $relatedProduct = $related->relatedProduct;
                                    
                                    // Calculate discount percentage for related product
                                    $discountPercentage = 0;
                                    if ($relatedProduct && $relatedProduct->sale_price && $relatedProduct->sale_price < $relatedProduct->regular_price) {
                                        $discountPercentage = round((($relatedProduct->regular_price - $relatedProduct->sale_price) / $relatedProduct->regular_price) * 100);
                                    }
                                @endphp
                                <tr>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-dark">#{{ $related->id }}</span>
                                    </td>
                                    
                                    <!-- Main Product Column with Badges -->
                                    <td class="px-3 py-2">
                                        @if($mainProduct)
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-primary text-wrap text-start">
                                                <i class="fas fa-cube me-1"></i>
                                                {{ $mainProduct->name }}
                                            </span>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-barcode me-1"></i>
                                                {{ $mainProduct->product_code }}
                                            </span>
                                            @if($mainProduct->categories->count() > 0)
                                            <span class="badge bg-info">
                                                <i class="fas fa-tag me-1"></i>
                                                {{ $mainProduct->categories->first()->name }}
                                                @if($mainProduct->categories->count() > 1)
                                                +{{ $mainProduct->categories->count() - 1 }}
                                                @endif
                                            </span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="badge bg-danger">N/A</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Related Product Column with Badges -->
                                    <td class="px-3 py-2">
                                        @if($relatedProduct)
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-success text-wrap text-start">
                                                <i class="fas fa-link me-1"></i>
                                                {{ $relatedProduct->name }}
                                            </span>
                                            <span class="badge bg-dark">
                                                <i class="fas fa-barcode me-1"></i>
                                                {{ $relatedProduct->product_code }}
                                            </span>
                                            @if($relatedProduct->brands->count() > 0)
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-copyright me-1"></i>
                                                {{ $relatedProduct->brands->first()->name }}
                                            </span>
                                            @endif
                                        </div>
                                        @else
                                        <span class="badge bg-danger">N/A</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Price Column with Discount -->
                                    <td class="px-3 py-2">
                                        @if($relatedProduct)
                                            @if($relatedProduct->sale_price && $relatedProduct->sale_price < $relatedProduct->regular_price)
                                                <div class="d-flex flex-column">
                                                    <span class="text-danger fw-bold fs-6">
                                                        ${{ number_format($relatedProduct->sale_price, 2) }}
                                                    </span>
                                                    <span class="text-muted text-decoration-line-through small">
                                                        ${{ number_format($relatedProduct->regular_price, 2) }}
                                                    </span>
                                                    <span class="badge bg-success mt-1">
                                                        <i class="fas fa-percentage me-1"></i>
                                                        {{ $discountPercentage }}% OFF
                                                    </span>
                                                </div>
                                            @else
                                                <span class="fw-bold text-dark fs-6">
                                                    ${{ number_format($relatedProduct->regular_price, 2) }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    
                                    <!-- Stock Column -->
                                    <td class="px-3 py-2">
                                        @if($relatedProduct)
                                            @php
                                                $stock = $relatedProduct->stock ?? 0;
                                                $stockBadgeClass = $stock > 10 ? 'bg-success' : ($stock > 0 ? 'bg-warning' : 'bg-danger');
                                                $stockText = $stock > 10 ? 'In Stock' : ($stock > 0 ? 'Low Stock' : 'Out of Stock');
                                            @endphp
                                            <span class="badge {{ $stockBadgeClass }}">
                                                <i class="fas fa-cubes me-1"></i>
                                                {{ $stock }} - {{ $stockText }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    
                                    <td class="px-3 py-2">
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-calendar me-1"></i>
                                            {{ $related->created_at->format('d M Y') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-unlink fa-2x mb-3"></i>
                                            <p>No related products found.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Quick Actions -->
    {{-- <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('products.create') }}" class="btn btn-outline-primary w-100 d-flex flex-column align-items-center py-3">
                                <i class="fas fa-plus-circle fa-2x mb-2"></i>
                                <span>Add Product</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('categories.create') }}" class="btn btn-outline-success w-100 d-flex flex-column align-items-center py-3">
                                <i class="fas fa-list-alt fa-2x mb-2"></i>
                                <span>Add Category</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="{{ route('brands.create') }}" class="btn btn-outline-info w-100 d-flex flex-column align-items-center py-3">
                                <i class="fas fa-copyright fa-2x mb-2"></i>
                                <span>Add Brand</span>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100 d-flex flex-column align-items-center py-3">
                                <i class="fas fa-link fa-2x mb-2"></i>
                                <span>Manage Related Products</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Line Chart for Related Products
        const lineCtx = document.getElementById('relatedProductsLineChart').getContext('2d');
        
        // Get the current date and previous 6 days
        const dates = [];
        for (let i = 6; i >= 0; i--) {
            const date = new Date();
            date.setDate(date.getDate() - i);
            dates.push(date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
        }
        
        // Sample data for line chart - Related Products Added
        const lineChartData = {
            labels: dates,
            datasets: [
                {
                    label: 'Related Products Added',
                    data: [3, 7, 5, 9, 12, 8, 10],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        };
        
        // Create the line chart
        const lineChart = new Chart(lineCtx, {
            type: 'line',
            data: lineChartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Related Products Added (Last 7 Days)'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Bar Chart for Related Products by Category
        const barCtx = document.getElementById('relatedProductsBarChart').getContext('2d');
        
        // Sample data for bar chart - Related Products by Category
        const barChartData = {
            labels: ['Electronics', 'Clothing', 'Home & Kitchen', 'Books', 'Sports'],
            datasets: [{
                label: 'Related Products Count',
                data: [25, 18, 15, 8, 12],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.7)',
                    'rgba(54, 162, 235, 0.7)',
                    'rgba(255, 206, 86, 0.7)',
                    'rgba(75, 192, 192, 0.7)',
                    'rgba(153, 102, 255, 0.7)'
                ],
                borderColor: [
                    'rgb(255, 99, 132)',
                    'rgb(54, 162, 235)',
                    'rgb(255, 206, 86)',
                    'rgb(75, 192, 192)',
                    'rgb(153, 102, 255)'
                ],
                borderWidth: 1
            }]
        };
        
        // Create the bar chart
        const barChart = new Chart(barCtx, {
            type: 'bar',
            data: barChartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Related Products by Category'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>

<style>
    .card-stats {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .card-stats:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    }
    
    .icon-big i {
        font-size: 2.5rem;
        opacity: 0.8;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    /* Badge enhancements */
    .badge {
        font-size: 0.75em;
        padding: 0.5em 0.75em;
        border-radius: 0.5rem;
    }

    .text-wrap {
        white-space: normal;
        word-wrap: break-word;
    }

    .table td {
        vertical-align: middle;
    }
</style>
@endsection