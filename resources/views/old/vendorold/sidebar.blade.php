<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="{{ url('/') }}" class="logo">
                <img
                    src="{{ asset('/vendorcsss/assets/img/download (3).svg') }}"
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
                    <h4 class="text-section">Seller Dashboard</h4>
                </li>
                <li class="nav-item active">
                    <a href="#">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">User Managements</h4>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#base">
                        <i class="fas fa-layer-group"></i>
                        <p>Roles & Permissions</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="base">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ url('users') }}">
                                    <span class="sub-item">User</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('roles') }}">
                                    <span class="sub-item">Roles</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('permissions') }}">
                                    <span class="sub-item">Permissions</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Product Catalog Management</h4>
                </li>

                

                <!-- Categories -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#categoryMenu">
                        <i class="fas fa-list-alt"></i>
                        <p>Categories</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="categoryMenu">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="#">
                                    <span class="sub-item">All Categories</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Create Category</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                

                <!-- Brands -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#brandMenu">
                        <i class="fas fa-copyright"></i>
                        <p>Brands</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="brandMenu">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="#">
                                    <span class="sub-item">All Brands</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Create Brand</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Products -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#productMenu">
                        <i class="fas fa-box"></i>
                        <p>Products</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="productMenu">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="#">
                                    <span class="sub-item">All Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Create Product</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                {{-- <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Shipping Management</h4>
                </li>

                <!-- Shipping -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#shippingMenu">
                        <i class="fas fa-truck"></i>
                        <p>Shipping</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="shippingMenu">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="#">
                                    <span class="sub-item">All Shipping</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Create Shipping</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Content Management</h4>
                </li>

                <!-- URLs -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#urlMenu">
                        <i class="fas fa-link"></i>
                        <p>URLs</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="urlMenu">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="#">
                                    <span class="sub-item">All URLs</span>
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <span class="sub-item">Create URL</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li> --}}

                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">Auth Management</h4>
                </li>

                
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->