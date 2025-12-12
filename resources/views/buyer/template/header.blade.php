<!-- Top Bar -->
<div class="bg-dark py-2">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="text-white small">
                    <i class="fas fa-truck me-1"></i> Free shipping on orders over $50
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="text-white small">
                    <a href="#" class="text-white text-decoration-none me-3"><i class="fas fa-headset me-1"></i> Customer Support</a>
                    <a href="#" class="text-white text-decoration-none"><i class="fas fa-map-marker-alt me-1"></i> Store Locator</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold fs-3 text-primary" href="{{ url('/') }}">
            <i class="fas fa-shopping-bag me-2"></i>BShop
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Main Navigation -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <!-- Categories Menu -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-semibold" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-th-large me-1"></i>Categories
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg">
                        <div class="row p-3">
                            @if(isset($popularCategories) && $popularCategories->count() > 0)
                                @foreach($popularCategories as $category)
                                <div class="col-lg-3 col-md-6 mb-3">
                                    <a class="dropdown-item fw-semibold" href="{{ route('shop.index', ['category_id' => $category->id]) }}">
                                        <div class="d-flex align-items-center">
                                            <div class="category-icon-sm bg-light rounded p-2 me-2">
                                                <i class="fas fa-mobile-alt text-primary"></i>
                                            </div>
                                            {{ $category->name }}
                                        </div>
                                    </a>
                                </div>
                                @endforeach
                            @else
                                <div class="col-12 text-center py-3">
                                    <p class="text-muted mb-0">No categories available</p>
                                </div>
                            @endif
                        </div>
                    </ul>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('/') ? 'active text-primary' : '' }}" href="{{ url('/') }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold {{ request()->is('shop*') ? 'active text-primary' : '' }}" href="{{ route('shop.index') }}">
                        Shop
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link fw-semibold" href="#">
                        Deals
                    </a>
                </li> --}}
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ url('/404') }}">
                        New Arrivals
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ url('/404') }}">
                        ၄၀၄
                    </a>
                </li> --}}
            </ul>

            <!-- Search Bar -->
            <form class="d-flex me-3" style="min-width: 400px;">
                <div class="input-group">
                    <input type="text" class="form-control border-primary" placeholder="Search for products, brands and more..." aria-label="Search">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <!-- User Actions -->
            <ul class="navbar-nav">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i>{{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ url('/dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                        {{-- <li><a class="dropdown-item" href="{{ route('users.show', Auth::user()->id) }}"><i class="fas fa-user-edit me-2"></i>My Profile</a></li> --}}
                        <li><a class="dropdown-item" href="#"><i class="fas fa-shopping-bag me-2"></i>My Orders</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-heart me-2"></i>Wishlist</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('buyer.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('buyer.login') }}">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('buyer.register') }}">
                        <i class="fas fa-user-plus me-1"></i>Register
                    </a>
                </li>
                @endauth

                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ route('merchant.login') }}">
                       |Merchant
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold" href="{{ route('main.login') }}">
                        |Main
                    </a>
                </li>

                <!-- Wishlist -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="#">
                        <i class="far fa-heart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6em;">
                            0
                        </span>
                    </a>
                </li>

                <!-- Cart -->
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('buyer.cart.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        @if(isset($cart) && $cart->total_items > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $cart->total_items }}
                            </span>
                        @else
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="display: none;">0</span>
                        @endif
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.navbar-brand {
    color: var(--primary-color) !important;
}

.nav-link {
    color: var(--text-dark) !important;
    font-weight: 500;
    transition: color 0.3s ease;
}

.nav-link:hover {
    color: var(--primary-color) !important;
}

.nav-link.active {
    color: var(--primary-color) !important;
    font-weight: 600;
}

.dropdown-menu-lg {
    min-width: 800px;
}

.category-icon-sm {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.badge {
    font-size: 0.7em;
}

.input-group .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(238, 77, 45, 0.25);
}
</style>