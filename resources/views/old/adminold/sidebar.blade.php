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
                    <h4 class="text-section">Admin Dashboard</h4>
                </li>
                <li class="nav-item active">
                    <a href="{{ route('main.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- User Management Section -->
                <li class="nav-section">
                    <span class="sidebar-mini-icon">
                        <i class="fa fa-ellipsis-h"></i>
                    </span>
                    <h4 class="text-section">User Management</h4>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#userManagement">
                        <i class="fas fa-users-cog"></i>
                        <p>Admin Users</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="userManagement">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ url('users') }}">
                                    <span class="sub-item">Users</span>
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
                </li>

                <!-- In the Merchants Management section -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#merchantsManagement">
                        <i class="fas fa-store"></i>
                        <p>Merchants</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="merchantsManagement">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ route('main.merchants.index') }}"> <!-- CHANGED -->
                                    <span class="sub-item">Merchants List</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('main.merchants.create') }}"> <!-- CHANGED -->
                                    <span class="sub-item">Create Merchant</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- In the Buyers Management section -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#buyersManagement">
                        <i class="fas fa-shopping-cart"></i>
                        <p>Buyers (Shoppers)</p>
                        <span class="caret"></span>
                    </a>
                    <div class="collapse" id="buyersManagement">
                        <ul class="nav nav-collapse">
                            <li>
                                <a href="{{ route('main.buyers.index') }}"> <!-- CHANGED -->
                                    <span class="sub-item">Buyers List</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('main.buyers.create') }}"> <!-- CHANGED -->
                                    <span class="sub-item">Create Buyer</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->