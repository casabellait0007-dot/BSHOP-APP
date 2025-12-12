@extends('admin.template.main')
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
                                <p class="card-category text-muted">Users</p>
                                <h4 class="card-title text-dark">{{ \App\Models\Product::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="{{ route('products.index') }}" class="text-primary">View All</a>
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
                                <p class="card-category text-muted">Merchants</p>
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
                                <p class="card-category text-muted">Blah Blah</p>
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
                                <p class="card-category text-muted">Blah Blah</p>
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
                    <h5 class="mb-0">Merchants - Line Chart</h5>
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
                    <h5 class="mb-0">Merchants - Bar Chart</h5>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="relatedProductsBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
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