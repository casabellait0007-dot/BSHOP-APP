<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
                <img
                    src="{{ asset('/admincsss/assets/img/download (3).svg') }}"
                    alt="navbar brand"
                    class="navbar-brand"
                    height="50" width="200"
                />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
        <!-- End Logo Header -->
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Merchant Dashboard</h4>
                </li>
                <li class="nav-item active">
                    <a href="{{ route('merchant.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Product Catalog Management -->
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Product Catalog</h4>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#productManagement">
                        <i class="fas fa-boxes"></i>
                        <p>Product Management</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="productManagement">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ route('merchant.products.index') }}">
                                    <span class="sub-item">Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('merchant.categories.index') }}">
                                    <span class="sub-item">Categories</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('merchant.brands.index') }}">
                                    <span class="sub-item">Brands</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Orders Management -->
                <li class="nav-item">
                    <a href="{{ route('merchant.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Orders</p>
                    </a>
                </li>

                <!-- Profile -->
                <li class="nav-item">
                    <a href="{{ route('merchant.profile') }}">
                        <i class="fas fa-user"></i>
                        <p>Profile</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->