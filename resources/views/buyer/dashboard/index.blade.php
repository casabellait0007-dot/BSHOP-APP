{{-- @extends('buyer.template.main')

@section('title', 'BShop - Online Shopping for Electronics, Fashion, Home & More')

@section('content')
    <!-- Hero Carousel -->
    <section class="hero-carousel mb-4">
        <div class="container-fluid px-0">
            <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>Summer Sale Up to 70% Off</h2>
                            <p>Don't miss our biggest sale of the season</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg">Shop Now</a>
                        </div>
                        <img src="{{ asset('usercss/assets/images/hero-1.jpg') }}" class="d-block w-100" alt="Summer Sale" style="height: 500px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>New Arrivals</h2>
                            <p>Discover the latest trends</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg">Explore</a>
                        </div>
                        <img src="{{ asset('usercss/assets/images/hero-2.jpg') }}" class="d-block w-100" alt="New Arrivals" style="height: 500px; object-fit: cover;">
                    </div>
                    <div class="carousel-item">
                        <div class="carousel-caption d-none d-md-block">
                            <h2>Free Shipping</h2>
                            <p>On orders over $50</p>
                            <a href="{{ route('shop.index') }}" class="btn btn-light btn-lg">Learn More</a>
                        </div>
                        <img src="{{ asset('usercss/assets/images/hero-3.jpg') }}" class="d-block w-100" alt="Free Shipping" style="height: 500px; object-fit: cover;">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

    <!-- Quick Categories -->
    <section class="quick-categories py-4 bg-light">
        <div class="container">
            <div class="row g-3">
                @if(isset($popularCategories) && $popularCategories->count() > 0)
                    @foreach($popularCategories as $category)
                    <div class="col-6 col-md-2">
                        <a href="{{ route('shop.index', ['category_id' => $category->id]) }}" class="category-card text-decoration-none">
                            <div class="card border-0 shadow-sm h-100 text-center">
                                <div class="card-body p-3">
                                    <div class="category-icon mb-2">
                                        <i class="fas fa-mobile-alt fa-2x text-primary"></i>
                                    </div>
                                    <h6 class="category-name mb-0 text-dark">{{ $category->name }}</h6>
                                    <small class="text-muted">{{ $category->products_count }} items</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                @else
                    <div class="col-12 text-center py-3">
                        <p class="text-muted">No categories available</p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Flash Sale -->
    <section class="flash-sale py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">🔥 Flash Sale</h2>
                    <p class="text-muted mb-0">Limited time offers. Don't miss out!</p>
                </div>
                <div class="sale-timer">
                    <div class="countdown-timer d-flex gap-2">
                        <div class="time-unit">
                            <span class="time-value bg-danger text-white px-2 py-1 rounded">02</span>
                            <small class="text-muted d-block">HRS</small>
                        </div>
                        <div class="time-unit">
                            <span class="time-value bg-danger text-white px-2 py-1 rounded">45</span>
                            <small class="text-muted d-block">MINS</small>
                        </div>
                        <div class="time-unit">
                            <span class="time-value bg-danger text-white px-2 py-1 rounded">30</span>
                            <small class="text-muted d-block">SECS</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row g-3">
                @foreach($featuredProducts->take(6) as $product)
                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="card product-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            @if($product->images->count() > 0)
                            <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                                 class="card-img-top" alt="{{ $product->name }}"
                                 style="height: 180px; object-fit: cover;">
                            @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center"
                                 style="height: 180px;">
                                <i class="fas fa-image fa-2x text-muted"></i>
                            </div>
                            @endif
                            
                            @if($product->sale_price && $product->sale_price < $product->regular_price)
                            <span class="position-absolute top-0 start-0 badge bg-danger m-2">
                                -{{ number_format((($product->regular_price - $product->sale_price) / $product->regular_price) * 100, 0) }}%
                            </span>
                            @endif

                            <button class="btn btn-light btn-sm position-absolute top-0 end-0 m-2 wishlist-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>

                        <div class="card-body">
                            <h6 class="card-title mb-2" style="font-size: 0.9rem; min-height: 2.5rem;">
                                {{ Str::limit($product->name, 40) }}
                            </h6>
                            
                            <div class="price-section mb-2">
                                @if($product->sale_price && $product->sale_price < $product->regular_price)
                                <span class="h6 text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                                <small class="text-muted text-decoration-line-through ms-1">
                                    ${{ number_format($product->regular_price, 2) }}
                                </small>
                                @else
                                <span class="h6 fw-bold text-dark">${{ number_format($product->regular_price, 2) }}</span>
                                @endif
                            </div>

                            <div class="sold-section mb-3">
                                <div class="progress mb-1" style="height: 4px;">
                                    <div class="progress-bar bg-warning" style="width: 75%"></div>
                                </div>
                                <small class="text-muted">Sold: {{ rand(50, 200) }}/{{ rand(200, 300) }}</small>
                            </div>

                            @if($product->stock > 0)
                            <button class="btn btn-primary w-100 add-to-cart" 
                                    data-product-id="{{ $product->id }}">
                                <i class="fas fa-shopping-cart me-1"></i>Add to Cart
                            </button>
                            @else
                            <button class="btn btn-outline-secondary w-100" disabled>
                                Out of Stock
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Category Sections -->
    <section class="category-sections py-5">
        <div class="container">
            <!-- Electronics -->
            <div class="category-section mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">📱 Electronics</h3>
                    <a href="#" class="btn btn-outline-primary btn-sm">View All <i class="fas fa-chevron-right ms-1"></i></a>
                </div>
                <div class="row g-3">
                    @foreach($featuredProducts->take(4) as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <div class="position-relative">
                                @if($product->images->count() > 0)
                                <img src="{{ asset('storage/' . $product->images->first()->image_url) }}" 
                                     class="card-img-top" alt="{{ $product->name }}"
                                     style="height: 200px; object-fit: cover;">
                                @endif
                                
                                @if($product->sale_price && $product->sale_price < $product->regular_price)
                                <span class="position-absolute top-0 start-0 badge bg-danger m-2">
                                    SALE
                                </span>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title">{{ Str::limit($product->name, 50) }}</h6>
                                <div class="price-section">
                                    @if($product->sale_price && $product->sale_price < $product->regular_price)
                                    <span class="h6 text-danger fw-bold">${{ number_format($product->sale_price, 2) }}</span>
                                    <small class="text-muted text-decoration-line-through ms-1">
                                        ${{ number_format($product->regular_price, 2) }}
                                    </small>
                                    @else
                                    <span class="h6 fw-bold text-dark">${{ number_format($product->regular_price, 2) }}</span>
                                    @endif
                                </div>
                                <div class="rating-section mt-2">
                                    <div class="stars text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <small class="text-muted">({{ rand(100, 500) }})</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Fashion -->
            <div class="category-section mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">👕 Fashion</h3>
                    <a href="#" class="btn btn-outline-primary btn-sm">View All <i class="fas fa-chevron-right ms-1"></i></a>
                </div>
                <div class="row g-3">
                    @foreach($featuredProducts->take(4) as $product)
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card product-card h-100 border-0 shadow-sm">
                            <!-- Similar product card structure -->
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Promotional Banner -->
    <section class="promo-banner py-5 bg-primary">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="text-white">
                        <h2 class="display-5 fw-bold mb-3">Big Summer Sale</h2>
                        <h3 class="display-4 fw-bold mb-3">UP TO 70% OFF</h3>
                        <p class="mb-4">Don't miss out on our biggest sale of the season. Limited time offer!</p>
                        <div class="promo-timer mb-4">
                            <div class="countdown d-flex gap-3">
                                <div class="countdown-item text-center">
                                    <div class="countdown-number bg-white text-dark rounded p-2 mb-1">02</div>
                                    <span class="countdown-label text-white">Days</span>
                                </div>
                                <div class="countdown-item text-center">
                                    <div class="countdown-number bg-white text-dark rounded p-2 mb-1">12</div>
                                    <span class="countdown-label text-white">Hours</span>
                                </div>
                                <div class="countdown-item text-center">
                                    <div class="countdown-number bg-white text-dark rounded p-2 mb-1">45</div>
                                    <span class="countdown-label text-white">Minutes</span>
                                </div>
                                <div class="countdown-item text-center">
                                    <div class="countdown-number bg-white text-dark rounded p-2 mb-1">30</div>
                                    <span class="countdown-label text-white">Seconds</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('shop.index') }}" class="btn btn-warning btn-lg px-4 py-2 fw-bold">
                            Shop Now <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('usercss/assets/images/promo-banner.png') }}" alt="Summer Sale" class="img-fluid" style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Brands -->
    <section class="featured-brands py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Featured Brands</h2>
                <p class="text-muted">Shop from trusted brands worldwide</p>
            </div>
            <div class="row g-4">
                @foreach($brands as $brand)
                <div class="col-6 col-md-3 col-lg-2">
                    <div class="brand-card text-center p-3 bg-white rounded shadow-sm">
                        @if($brand->image)
                        <img src="{{ asset('storage/' . $brand->image) }}" alt="{{ $brand->name }}" class="img-fluid mb-2" style="height: 60px; object-fit: contain;">
                        @else
                        <div class="brand-placeholder bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height: 60px;">
                            <i class="fas fa-crown fa-2x text-primary"></i>
                        </div>
                        @endif
                        <h6 class="brand-name mb-0">{{ $brand->name }}</h6>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-choose-us py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shipping-fast fa-2x text-primary"></i>
                    </div>
                    <h6>Free Shipping</h6>
                    <small class="text-muted">On orders over $50</small>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-shield-alt fa-2x text-primary"></i>
                    </div>
                    <h6>Secure Payment</h6>
                    <small class="text-muted">100% secure payment</small>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-headset fa-2x text-primary"></i>
                    </div>
                    <h6>24/7 Support</h6>
                    <small class="text-muted">Dedicated support</small>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-undo-alt fa-2x text-primary"></i>
                    </div>
                    <h6>Easy Returns</h6>
                    <small class="text-muted">30-day return policy</small>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
<style>
/* Hero Carousel */
.hero-carousel .carousel-item img {
    filter: brightness(0.8);
}

.hero-carousel .carousel-caption {
    bottom: 50%;
    transform: translateY(50%);
}

.hero-carousel .carousel-caption h2 {
    font-size: 3rem;
    font-weight: 700;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

/* Product Cards */
.product-card {
    transition: all 0.3s ease;
    border: 1px solid var(--border-color);
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: var(--primary-color);
}

/* Flash Sale */
.flash-sale {
    background: linear-gradient(135deg, #fff5f5 0%, #fff 100%);
}

.countdown-timer .time-value {
    font-size: 1.2rem;
    font-weight: 700;
    min-width: 50px;
    display: inline-block;
}

/* Category Cards */
.category-card:hover .card {
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.category-icon {
    transition: transform 0.3s ease;
}

.category-card:hover .category-icon {
    transform: scale(1.1);
}

/* Promo Banner */
.promo-banner {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
}

.countdown-number {
    font-size: 1.5rem;
    font-weight: 700;
    min-width: 60px;
}

/* Brands */
.brand-card {
    transition: all 0.3s ease;
}

.brand-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Features */
.feature-icon {
    transition: transform 0.3s ease;
}

.feature-icon:hover {
    transform: scale(1.1);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-carousel .carousel-caption h2 {
        font-size: 1.5rem;
    }
    
    .carousel-item img {
        height: 300px !important;
    }
    
    .countdown-number {
        font-size: 1rem;
        min-width: 40px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize carousel
    const carousel = new bootstrap.Carousel('#mainCarousel');
    
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            addToCart(productId, 1);
        });
    });

    // Wishlist functionality
    document.querySelectorAll('.wishlist-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const icon = this.querySelector('i');
            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-danger');
            } else {
                icon.classList.remove('fas', 'text-danger');
                icon.classList.add('far');
            }
        });
    });

    // Countdown timer for flash sale
    function updateFlashSaleTimer() {
        // Set end time (2 hours from now)
        const endTime = new Date();
        endTime.setHours(endTime.getHours() + 2);
        
        const now = new Date().getTime();
        const distance = endTime - now;
        
        if (distance < 0) {
            // Timer expired
            document.querySelector('.sale-timer').innerHTML = '<span class="text-danger fw-bold">Sale Ended</span>';
            return;
        }
        
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        const timerElement = document.querySelector('.countdown-timer');
        if (timerElement) {
            timerElement.innerHTML = `
                <div class="time-unit">
                    <span class="time-value bg-danger text-white px-2 py-1 rounded">${hours.toString().padStart(2, '0')}</span>
                    <small class="text-muted d-block">HRS</small>
                </div>
                <div class="time-unit">
                    <span class="time-value bg-danger text-white px-2 py-1 rounded">${minutes.toString().padStart(2, '0')}</span>
                    <small class="text-muted d-block">MINS</small>
                </div>
                <div class="time-unit">
                    <span class="time-value bg-danger text-white px-2 py-1 rounded">${seconds.toString().padStart(2, '0')}</span>
                    <small class="text-muted d-block">SECS</small>
                </div>
            `;
        }
    }

    // Update flash sale timer every second
    setInterval(updateFlashSaleTimer, 1000);
    updateFlashSaleTimer();

    // Promo countdown timer
    function updatePromoTimer() {
        const endTime = new Date();
        endTime.setDate(endTime.getDate() + 2); // 2 days from now
        
        const now = new Date().getTime();
        const distance = endTime - now;
        
        if (distance < 0) return;
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.querySelectorAll('.countdown-number').forEach((el, index) => {
            const values = [
                days.toString().padStart(2, '0'),
                hours.toString().padStart(2, '0'),
                minutes.toString().padStart(2, '0'),
                seconds.toString().padStart(2, '0')
            ];
            if (values[index]) {
                el.textContent = values[index];
            }
        });
    }

    // Update promo timer every second
    setInterval(updatePromoTimer, 1000);
    updatePromoTimer();

    // Cart functions
    function addToCart(productId, quantity = 1) {
        fetch(`/cart/add/${productId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ quantity: quantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Success!', 'Product added to cart', 'success');
                updateCartBadge(data.cart_total_items || data.total_items);
            } else {
                showToast('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error', 'Error adding product to cart', 'error');
        });
    }

    function updateCartBadge(totalItems) {
        const cartBadge = document.querySelector('.navbar-nav .badge');
        if (cartBadge) {
            cartBadge.textContent = totalItems;
            cartBadge.style.display = totalItems > 0 ? 'inline-block' : 'none';
        }
    }

    function showToast(title, message, type = 'info') {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0 position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 1055;';
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}</strong> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        document.body.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast);
        bsToast.show();
        
        // Remove toast after hide
        toast.addEventListener('hidden.bs.toast', () => {
            toast.remove();
        });
    }

    // Initialize cart badge
    fetch('/cart/summary')
        .then(response => response.json())
        .then(data => {
            updateCartBadge(data.total_items || 0);
        })
        .catch(error => console.error('Error loading cart summary:', error));
});
</script>
@endpush --}}





<H1 class="justify-content-center">Welcome To Buyer Dashboard</H1> 
<H3 class="justify-content-center">- Custom Template သည် Back-end codeရေးပီးသား(brand, categories, product)နဲ့ ချိတ်ထားသောကြောင့် Errorရှိတယ်။ ဒါကြောင့် html pageပဲ ပြထားတယ်  /  urlမှာပေါ်တာနဲ့တူမယ်။ login ဝင်တဲ့ buyer nameက login/registerနေမှာဝင်သွားမယ်။ </H3><br>
<p >-    You have arrived here because you have successfully registered.</p>


    <form method="POST" action="{{ route('buyer.logout') }}">
        @csrf
        <button type="submit" class="dropdown-item">
            <i class="fas fa-sign-out-alt me-2"></i>Logout
        </button>
    </form>
