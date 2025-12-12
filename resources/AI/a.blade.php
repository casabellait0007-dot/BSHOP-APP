(<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\admin\{
    MainCategoryController, MainBrandController, CategoryController, 
    BrandController, ProductController, ProductImageController,
    ProductAttributeController, ShippingController, RelatedProductController,
    UrlController
};
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Home route for regular users
Route::get('/', [HomeController::class, 'home'])->name('home');

// Auth routes
Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('admin/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

    // Categories Routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/show', [CategoryController::class, 'show'])->name('categories.show');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}/destroy', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Brands Routes
    Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('/brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('/brands/store', [BrandController::class, 'store'])->name('brands.store');
    Route::get('/brands/{brand}/show', [BrandController::class, 'show'])->name('brands.show');
    Route::get('/brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('/brands/{brand}/update', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('/brands/{brand}/destroy', [BrandController::class, 'destroy'])->name('brands.destroy');

    // Products Routes
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/show', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}/update', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}/destroy', [ProductController::class, 'destroy'])->name('products.destroy');

    // Product Images Routes
    Route::get('/product-images', [ProductImageController::class, 'index'])->name('product_images.index');
    Route::get('/product-images/create', [ProductImageController::class, 'create'])->name('product_images.create');
    Route::post('/product-images', [ProductImageController::class, 'store'])->name('product_images.store');
    Route::get('/product-images/{productImage}', [ProductImageController::class, 'show'])->name('product_images.show');
    Route::get('/product-images/{productImage}/edit', [ProductImageController::class, 'edit'])->name('product_images.edit');
    Route::put('/product-images/{productImage}', [ProductImageController::class, 'update'])->name('product_images.update');
    Route::delete('/product-images/{productImage}', [ProductImageController::class, 'destroy'])->name('product_images.destroy');

    // Product Attributes Routes
    Route::get('/product-attributes', [ProductAttributeController::class, 'index'])->name('product_attributes.index');
    Route::get('/product-attributes/create', [ProductAttributeController::class, 'create'])->name('product_attributes.create');
    Route::post('/product-attributes', [ProductAttributeController::class, 'store'])->name('product_attributes.store');
    Route::get('/product-attributes/{productAttribute}', [ProductAttributeController::class, 'show'])->name('product_attributes.show');
    Route::get('/product-attributes/{productAttribute}/edit', [ProductAttributeController::class, 'edit'])->name('product_attributes.edit');
    Route::put('/product-attributes/{productAttribute}', [ProductAttributeController::class, 'update'])->name('product_attributes.update');
    Route::delete('/product-attributes/{productAttribute}', [ProductAttributeController::class, 'destroy'])->name('product_attributes.destroy');

    // Shipping Routes
    Route::get('/shippings', [ShippingController::class, 'index'])->name('shippings.index');
    Route::get('/shippings/create', [ShippingController::class, 'create'])->name('shippings.create');
    Route::post('/shippings', [ShippingController::class, 'store'])->name('shippings.store');
    Route::get('/shippings/{shipping}', [ShippingController::class, 'show'])->name('shippings.show');
    Route::get('/shippings/{shipping}/edit', [ShippingController::class, 'edit'])->name('shippings.edit');
    Route::put('/shippings/{shipping}', [ShippingController::class, 'update'])->name('shippings.update');
    Route::delete('/shippings/{shipping}', [ShippingController::class, 'destroy'])->name('shippings.destroy');

    // Related Products Routes
    Route::get('/related-products', [RelatedProductController::class, 'index'])->name('related_products.index');
    Route::get('/related-products/create', [RelatedProductController::class, 'create'])->name('related_products.create');
    Route::post('/related-products/store', [RelatedProductController::class, 'store'])->name('related_products.store');
    Route::get('/related-products/{relatedProduct}/show', [RelatedProductController::class, 'show'])->name('related_products.show');
    Route::get('/related-products/{relatedProduct}/edit', [RelatedProductController::class, 'edit'])->name('related_products.edit');
    Route::put('/related-products/{relatedProduct}/update', [RelatedProductController::class, 'update'])->name('related_products.update');
    Route::delete('/related-products/{relatedProduct}/destroy', [RelatedProductController::class, 'destroy'])->name('related_products.destroy');
    
    // URLs Routes
    Route::get('/urls', [UrlController::class, 'index'])->name('urls.index');
    Route::get('/urls/create', [UrlController::class, 'create'])->name('urls.create');
    Route::post('/urls', [UrlController::class, 'store'])->name('urls.store');
    Route::get('/urls/{url}', [UrlController::class, 'show'])->name('urls.show');
    Route::get('/urls/{url}/edit', [UrlController::class, 'edit'])->name('urls.edit');
    Route::put('/urls/{url}', [UrlController::class, 'update'])->name('urls.update');
    Route::delete('/urls/{url}', [UrlController::class, 'destroy'])->name('urls.destroy');
});

// Permission and Role routes (existing)
Route::group(['middleware' => ['role:super-admin|admin']], function() {
    Route::resource('permissions',  App\Http\Controllers\PermissionController::class);
    Route::get('permissions/{permissionId}/delete', [App\Http\Controllers\PermissionController::class, 'destroy']);

    Route::resource('roles', App\Http\Controllers\RoleController::class);
    Route::get('roles/{roleId}/delete', [App\Http\Controllers\RoleController::class, 'destroy']);
    Route::get('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'addPermissionToRole']);
    Route::put('roles/{roleId}/give-permissions', [App\Http\Controllers\RoleController::class, 'givePermissionToRole']);

    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::get('users/{userId}/delete', [App\Http\Controllers\UserController::class, 'destroy']);
});

require __DIR__.'/auth.php';,<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <!-- Logo Header -->
        <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo">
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
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-section">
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
                </li>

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
                                <a href="{{ route('categories.index') }}">
                                    <span class="sub-item">All Categories</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('categories.create') }}">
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
                                <a href="{{ route('brands.index') }}">
                                    <span class="sub-item">All Brands</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('brands.create') }}">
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
                                <a href="{{ route('products.index') }}">
                                    <span class="sub-item">All Products</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('products.create') }}">
                                    <span class="sub-item">Create Product</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-section">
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
                                <a href="{{ route('shippings.index') }}">
                                    <span class="sub-item">All Shipping</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('shippings.create') }}">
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
                                <a href="{{ route('urls.index') }}">
                                    <span class="sub-item">All URLs</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('urls.create') }}">
                                    <span class="sub-item">Create URL</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>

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
<!-- End Sidebar -->,    <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
            <div class="container-fluid">
              <nav
                class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
              >
                <div class="input-group">
                  <div class="input-group-prepend">
                    <button type="submit" class="btn btn-search pe-1">
                      <i class="fa fa-search search-icon"></i>
                    </button>
                  </div>
                  <input
                    type="text"
                    placeholder="Search ..."
                    class="form-control"
                  />
                </div>
              </nav>

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li
                  class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
                >
                  <a
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                  >
                    <i class="fa fa-search"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                      <div class="input-group">
                        <input
                          type="text"
                          placeholder="Search ..."
                          class="form-control"
                        />
                      </div>
                    </form>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    id="messageDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    <i class="fa fa-envelope"></i>
                  </a>
                  <ul
                    class="dropdown-menu messages-notif-box animated fadeIn"
                    aria-labelledby="messageDropdown"
                  >
                    <li>
                      <div
                        class="dropdown-title d-flex justify-content-between align-items-center"
                      >
                        Messages
                        <a href="#" class="small">Mark all as read</a>
                      </div>
                    </li>
                    <li>
                      <div class="message-notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="{{ asset('admincsss/assets/img/jm_denis.jpg') }}"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Jimmy Denis</span>
                              <span class="block"> How are you ? </span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="{{ asset('admincsss/assets/img/chadengle.jpg') }}"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Chad</span>
                              <span class="block"> Ok, Thanks ! </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="{{ asset('admincsss/assets/img/mlane.jpg') }}"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Jhon Doe</span>
                              <span class="block">
                                Ready for the meeting today...
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="{{ asset('admincsss/assets/img/talha.jpg') }}"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Talha</span>
                              <span class="block"> Hi, Apa Kabar ? </span>
                              <span class="time">17 minutes ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);"
                        >See all messages<i class="fa fa-angle-right"></i>
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    id="notifDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    <i class="fa fa-bell"></i>
                    <span class="notification">4</span>
                  </a>
                  <ul
                    class="dropdown-menu notif-box animated fadeIn"
                    aria-labelledby="notifDropdown"
                  >
                    <li>
                      <div class="dropdown-title">
                        You have 4 new notification
                      </div>
                    </li>
                    <li>
                      <div class="notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-icon notif-primary">
                              <i class="fa fa-user-plus"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block"> New user registered </span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-success">
                              <i class="fa fa-comment"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block">
                                Rahmad commented on Admin
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="{{ asset('admincsss/assets/img/profile2.jpg') }}"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="block">
                                Reza send messages to you
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-danger">
                              <i class="fa fa-heart"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block"> Farrah liked Admin </span>
                              <span class="time">17 minutes ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);"
                        >See all notifications<i class="fa fa-angle-right"></i>
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a
                    class="nav-link"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <i class="fas fa-layer-group"></i>
                  </a>
                  <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                      <span class="title mb-1">Quick Actions</span>
                      <span class="subtitle op-7">Shortcuts</span>
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                      <div class="quick-actions-items">
                        <div class="row m-0">
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-danger rounded-circle">
                                <i class="far fa-calendar-alt"></i>
                              </div>
                              <span class="text">Calendar</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-warning rounded-circle"
                              >
                                <i class="fas fa-map"></i>
                              </div>
                              <span class="text">Maps</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-file-excel"></i>
                              </div>
                              <span class="text">Reports</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-success rounded-circle"
                              >
                                <i class="fas fa-envelope"></i>
                              </div>
                              <span class="text">Emails</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-primary rounded-circle"
                              >
                                <i class="fas fa-file-invoice-dollar"></i>
                              </div>
                              <span class="text">Invoice</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-secondary rounded-circle"
                              >
                                <i class="fas fa-credit-card"></i>
                              </div>
                              <span class="text">Payments</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="{{ asset ('admincsss/assets/img/profile.jpg') }}"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold">Aung Zaw Moe</span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="{{ asset('admincsss/assets/img/profile.jpg') }}"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
                          <div class="u-text">
                            <h4>Hizrian</h4>
                            <p class="text-muted">hello@example.com</p>
                            <a
                              href="profile.html"
                              class="btn btn-xs btn-secondary btn-sm"
                              >View Profile</a
                            >
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">My Profile</a>
                        <a class="dropdown-item" href="#">My Balance</a>
                        <a class="dropdown-item" href="#">Inbox</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Account Setting</a>
                        <div class="dropdown-divider"></div>
                          <form method="POST" action="{{ route('logout') }}">
                              @csrf
                              <button type="submit" class="dropdown-item">Logout</button>
                          </form>                        
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav> 
          <!-- End Navbar --> 
          
          ,@include('admin.header')
  <body>
    <div class="wrapper">
      {{-- sidebar --}}
      @include('admin.sidebar')
      {{-- End sideber --}}      
      <div class="main-panel">
        <div class="main-header">
          <!-- Navbar Header -->
              @include('admin.navbar')
          <!-- End Navbar -->
        </div>
        <div class="container">
          <div class="page-inner">      

            {{-- @include('admin.dashboard') --}}
            @yield('content')
         
    @include('admin.footer')
    </body>
</html>,<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>BShop</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="{{ asset('/admincsss/assets/img/images.jpg') }}"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="{{ asset('admincsss/assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["{{ asset ('admincsss/assets/css/fonts.min.css') }}"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    {{-- Fontawsome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset ('admincsss/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset ('admincsss/assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset ('admincsss/assets/css/kaiadmin.min.css') }}" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="{{ asset ('admincsss/assets/css/demo.css') }}" />
    <!-- ... other custom CSS files ... -->
    <link rel="stylesheet" href="{{ asset('/admincsss/assets/css/custom.css') }}">
  </head>, 
    
          </div>
        </div>
        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="http://www.themekita.com">
                    Reference page
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Help </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Licenses </a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              2025, made with <i class="fa fa-heart heart text-danger"></i> by
              <a href="http://www.themekita.com">Aung Zaw Moe</a>
            </div>
            <div>
              Distributed by
              <a target="_blank" href="https://themewagon.com/">Aung Zaw Moe</a>.
            </div>
          </div>
        </footer>
      </div>
      <!-- Custom template | don't include it in your project! -->
      <div class="custom-template">
        <div class="title">Settings</div>
        <div class="custom-content">
          <div class="switcher">
            <div class="switch-block">
              <h4>Logo Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="selected changeLogoHeaderColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Navbar Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="selected changeTopBarColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Sidebar</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="white"
                ></button>
                <button
                  type="button"
                  class="selected changeSideBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="dark2"
                ></button>
              </div>
            </div>
          </div>
        </div>
        <div class="custom-toggle">
          <i class="icon-settings"></i>
        </div>
      </div>
      <!-- End Custom template -->

    <!-- Bootstrap JS Bundle (Popper.js included) ကို နောက်ဆုံးနားတွင် Load လုပ်ပါ -->
    <script src="{{ asset ('admincsss/assets/js/core/bootstrap.bundle.min.js') }}"></script>
  
    </div><!--   Core JS Files   -->
    <script src="{{ asset ('admincsss/assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset ('admincsss/assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset ('admincsss/assets/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset ('admincsss/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset ('admincsss/assets/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset ('admincsss/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset ('admincsss/assets/js/plugin/chart-circle/circles.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset ('admincsss/assets/js/plugin/datatables/datatables.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset ('admincsss/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- jQuery Vector Maps -->
    <script src="{{ asset ('admincsss/assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset ('admincsss/assets/js/plugin/jsvectormap/world.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset ('admincsss/assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Kaiadmin JS -->
    <script src="{{ asset ('admincsss/assets/js/kaiadmin.min.js') }}"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="{{ asset ('admincsss/assets/js/setting-demo.js') }}"></script>
    <script src="{{ asset ('admincsss/assets/js/demo.js') }}"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
 
,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="row">
        <!-- Statistics Cards -->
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
                                <p class="card-category text-muted">Products</p>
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
                                <p class="card-category text-muted">Categories</p>
                                <h4 class="card-title text-dark">{{ \App\Models\Category::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="{{ route('categories.index') }}" class="text-primary">View All</a>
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
                        <a href="{{ route('brands.index') }}" class="text-primary">View All</a>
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
                                <i class="fas fa-users text-warning"></i>
                            </div>
                        </div>
                        <div class="col-7 d-flex align-items-center">
                            <div class="numbers">
                                <p class="card-category text-muted">Users</p>
                                <h4 class="card-title text-dark">{{ \App\Models\User::count() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background-color: #e9ecef;">
                    <div class="stats">
                        <i class="fas fa-sync text-muted"></i>
                        <a href="{{ url('users') }}" class="text-primary">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Products Table -->
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card shadow-sm" style="background-color: #f8f9fa; border: none;">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Recent Products</h5>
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
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Code</th>
                                    <th scope="col" class="px-3 py-2">Main Category</th>
                                    <th scope="col" class="px-3 py-2">Main Brand</th>
                                    <th scope="col" class="px-3 py-2">Price</th>
                                    <th scope="col" class="px-3 py-2">Stock</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $recentProducts = \App\Models\Product::with(['mainCategory', 'mainBrand'])
                                        ->orderBy('created_at', 'desc')
                                        ->take(5)
                                        ->get();
                                @endphp
                                
                                @forelse ($recentProducts as $product)
                                <tr>
                                    <td class="px-3 py-2">{{ $product->id }}</td>
                                    <td class="px-3 py-2 fw-bold">{{ $product->name }}</td>
                                    <td class="px-3 py-2">{{ $product->product_code }}</td>
                                    <td class="px-3 py-2">{{ $product->mainCategory->category_name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $product->mainBrand->brand_name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">${{ number_format($product->regular_price, 2) }}</td>
                                    <td class="px-3 py-2">{{ $product->stock }}</td>
                                    <td class="px-3 py-2">{{ $product->created_at->format('d M Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-5">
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
                            <a href="{{ route('categories.create') }}" class="btn btn-outline-warning w-100 d-flex flex-column align-items-center py-3">
                                <i class="fas fa-tags fa-2x mb-2"></i>
                                <span>Add  Category</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Bar Chart Data
        const barCtx = document.getElementById('productBarChart').getContext('2d');
        
        // Get the current date and previous 6 days
        const dates = [];
        for (let i = 6; i >= 0; i--) {
            const date = new Date();
            date.setDate(date.getDate() - i);
            dates.push(date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));
        }
        
        // Sample data for bar chart
        const barChartData = {
            labels: dates,
            datasets: [
                {
                    label: 'Products Added',
                    data: [5, 8, 12, 6, 9, 11, 7],
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgb(54, 162, 235)',
                    borderWidth: 1
                },
                {
                    label: 'Products in Stock',
                    data: [120, 115, 130, 125, 140, 135, 145],
                    backgroundColor: 'rgba(75, 192, 192, 0.7)',
                    borderColor: 'rgb(75, 192, 192)',
                    borderWidth: 1
                }
            ]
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
                        text: 'Product Performance (Last 7 Days)'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Pie Chart Data
        const pieCtx = document.getElementById('productPieChart').getContext('2d');
        
        // Sample data for pie chart - Product distribution by category
        const pieChartData = {
            labels: ['Electronics', 'Clothing', 'Home & Kitchen', 'Books', 'Sports'],
            datasets: [{
                data: [35, 25, 20, 15, 5],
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
        
        // Create the pie chart
        const pieChart = new Chart(pieCtx, {
            type: 'pie',
            data: pieChartData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Product Distribution by Category'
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
        height: 220px;
        width: 100%;
    }
</style>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create URL
                </h5>
                <a href="{{ route('urls.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('urls.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>URL Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Home Page Link" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="link" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>URL Link *
                            </label>
                            <input type="url" class="form-control @error('link') is-invalid @enderror" 
                                   id="link" name="link" value="{{ old('link') }}" 
                                   placeholder="e.g., https://example.com" required>
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-link text-primary me-1"></i>Link To Entity (Choose One)
                    </label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="brand_id" class="form-label">Brand</label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" 
                                        id="brand_id" name="brand_id">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="product_id" class="form-label">Product</label>
                                <select class="form-select @error('product_id') is-invalid @enderror" 
                                        id="product_id" name="product_id">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->product_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-text text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Note: You can only link to one entity (category, brand, or product) at a time.
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create URL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit URL
                </h5>
                <a href="{{ route('urls.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('urls.update', $url->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>URL Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $url->name) }}" 
                                   placeholder="e.g., Home Page Link" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="link" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>URL Link *
                            </label>
                            <input type="url" class="form-control @error('link') is-invalid @enderror" 
                                   id="link" name="link" value="{{ old('link', $url->link) }}" 
                                   placeholder="e.g., https://example.com" required>
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-link text-primary me-1"></i>Link To Entity (Choose One)
                    </label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $url->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="brand_id" class="form-label">Brand</label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" 
                                        id="brand_id" name="brand_id">
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id', $url->brand_id) == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="product_id" class="form-label">Product</label>
                                <select class="form-select @error('product_id') is-invalid @enderror" 
                                        id="product_id" name="product_id">
                                    <option value="">Select Product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('product_id', $url->product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} ({{ $product->product_code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-text text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Note: You can only link to one entity (category, brand, or product) at a time.
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update URL
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">URLs Management</h5>
                        <a href="{{ route('urls.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add URL
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Link</th>
                                    <th scope="col" class="px-3 py-2">Category</th>
                                    <th scope="col" class="px-3 py-2">Brand</th>
                                    <th scope="col" class="px-3 py-2">Product</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($urls as $url)
                                <tr>
                                    <td class="px-3 py-2">{{ $url->id }}</td>
                                    <td class="px-3 py-2 fw-bold">{{ $url->name }}</td>
                                    <td class="px-3 py-2">
                                        <a href="{{ $url->link }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 200px;">
                                            {{ $url->link }}
                                        </a>
                                    </td>
                                    <td class="px-3 py-2">{{ $url->category->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->brand->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->product->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $url->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('urls.show', $url->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('urls.edit', $url->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('urls.destroy', $url->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this URL?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">No URLs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($urls->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $urls->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>URL Details
                </h5>
                <a href="{{ route('urls.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>URL Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $url->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $url->name }}</p>
                        <p><strong><i class="fas fa-link text-secondary me-1"></i> Link:</strong> 
                            <a href="{{ $url->link }}" target="_blank">{{ $url->link }}</a>
                        </p>
                        <p><strong><i class="fas fa-folder text-secondary me-1"></i> Category:</strong> {{ $url->category->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-copyright text-secondary me-1"></i> Brand:</strong> {{ $url->brand->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-box text-secondary me-1"></i> Product:</strong> {{ $url->product->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $url->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $url->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('urls.edit', $url->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('urls.destroy', $url->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this URL?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Create Shipping Method
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fas fa-circle-left"></i></a>
            </h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-warning">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('shippings.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="class" class="form-label">Class</label>
                    <input type="text" class="form-control" id="class" name="class" 
                           value="{{ old('class') }}" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label for="api_token" class="form-label">API Token</label>
                    <input type="text" class="form-control" id="api_token" name="api_token" 
                           value="{{ old('api_token') }}">
                </div>

                <div class="mb-3">
                    <label for="api_link" class="form-label">API Link</label>
                    <input type="url" class="form-control" id="api_link" name="api_link" 
                           value="{{ old('api_link') }}">
                </div>

                <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Edit Shipping Method
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fa-solid fa-circle-arrow-left"></i></a>
            </h4>
        </div>
        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-warning">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('shippings.update', $shipping->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="class" class="form-label">Class</label>
                    <input type="text" class="form-control" id="class" name="class" 
                           value="{{ old('class', $shipping->class) }}" required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name', $shipping->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="api_token" class="form-label">API Token</label>
                    <input type="text" class="form-control" id="api_token" name="api_token" 
                           value="{{ old('api_token', $shipping->api_token) }}">
                    <small class="form-text text-muted">Leave empty if you don't want to change the token</small>
                </div>

                <div class="mb-3">
                    <label for="api_link" class="form-label">API Link</label>
                    <input type="url" class="form-control" id="api_link" name="api_link" 
                           value="{{ old('api_link', $shipping->api_link) }}">
                </div>

                <button type="submit" class="btn btn-outline-primary"><i class="fa-solid fa-arrows-rotate"></i> Update</button>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Shipping Methods
                <a href="{{ route('shippings.create') }}" class="btn btn-outline-primary float-end"><i class="fas fa-circle-plus"></i></a>
            </h4>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            
            <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="sticky-top">
                        <tr class="bg-light">
                            <th class="position-sticky top-0 bg-light">ID</th>
                            <th class="position-sticky top-0 bg-light">Class</th>
                            <th class="position-sticky top-0 bg-light">Name</th>
                            <th class="position-sticky top-0 bg-light">API Token</th>
                            <th class="position-sticky top-0 bg-light">API Link</th>
                            <th class="position-sticky top-0 bg-light">Created At</th>
                            <th class="position-sticky top-0 bg-light">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shippings as $shipping)
                        <tr>
                            <td>{{ $shipping->id }}</td>
                            <td>{{ $shipping->class }}</td>
                            <td>{{ $shipping->name }}</td>
                            <td>{{ $shipping->api_token ? '****' . substr($shipping->api_token, -4) : 'N/A' }}</td>
                            <td>{{ $shipping->api_link ? Str::limit($shipping->api_link, 30) : 'N/A' }}</td>
                            <td>{{ $shipping->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('shippings.show', $shipping->id) }}" class="btn btn-outline-info btn-sm me-2"><i class="fas fa-eye"></i></a>
                                    <a href="{{ route('shippings.edit', $shipping->id) }}" class="btn btn-outline-success btn-sm me-2"><i class="fas fa-edit"></i></a>
                                    <form action="{{ route('shippings.destroy', $shipping->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $shippings->links() }}
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <h4>Shipping Method Details
                <a href="{{ route('shippings.index') }}" class="btn btn-outline-danger float-end"><i class="fa-solid fa-circle-arrow-left"></i></a>
            </h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Shipping Information</h5>
                    <p><strong>ID:</strong> {{ $shipping->id }}</p>
                    <p><strong>Class:</strong> {{ $shipping->class }}</p>
                    <p><strong>Name:</strong> {{ $shipping->name }}</p>
                    <p><strong>API Token:</strong> {{ $shipping->api_token ? '****' . substr($shipping->api_token, -4) : 'N/A' }}</p>
                    <p><strong>API Link:</strong> {{ $shipping->api_link ?? 'N/A' }}</p>
                    <p><strong>Created At:</strong> {{ $shipping->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ $shipping->updated_at->format('d M Y, h:i A') }}</p>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('shippings.edit', $shipping->id) }}" class="btn btn-outline-success"><i class="fa-solid fa-pen-to-square"></i></a>
                <form action="{{ route('shippings.destroy', $shipping->id) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create Product
                </h5>
                <a href="{{ route('products.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Product Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., iPhone 17 Pro Max" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="product_code" class="form-label">
                                <i class="fas fa-barcode text-primary me-1"></i>Product Code *
                            </label>
                            <input type="text" class="form-control @error('product_code') is-invalid @enderror" 
                                   id="product_code" name="product_code" value="{{ old('product_code') }}" 
                                   placeholder="e.g., IP13PM-256-BLK" required>
                            @error('product_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                    id="category_id" name="category_id" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $relatedProduct->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="brand_id" class="form-label">
                                <i class="fas fa-copyright text-primary me-1"></i> Brand *
                            </label>
                            <select class="form-select @error('brand_id') is-invalid @enderror" 
                                    id="brand_id" name="brand_id" required>
                                <option value="">Select  Brand</option>
                                @foreach($mainbrands as $mainbrand)
                                    <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->brand_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="regular_price" class="form-label">
                                        <i class="fas fa-dollar-sign text-primary me-1"></i>Regular Price *
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('regular_price') is-invalid @enderror" 
                                           id="regular_price" name="regular_price" value="{{ old('regular_price') }}" 
                                           placeholder="0.00" required>
                                    @error('regular_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sale_price" class="form-label">
                                        <i class="fas fa-tag text-primary me-1"></i>Sale Price
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" 
                                           id="sale_price" name="sale_price" value="{{ old('sale_price') }}"
                                           placeholder="0.00">
                                    @error('sale_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="stock" class="form-label">
                                <i class="fas fa-cubes text-primary me-1"></i>Stock *
                            </label>
                            <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                   id="stock" name="stock" value="{{ old('stock', 0) }}" 
                                   placeholder="0" required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="weight" class="form-label">
                                        <i class="fas fa-weight text-primary me-1"></i>Weight
                                    </label>
                                    <input type="number" step="0.01" class="form-control @error('weight') is-invalid @enderror" 
                                           id="weight" name="weight" value="{{ old('weight') }}"
                                           placeholder="0.00">
                                    @error('weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="weight_unit" class="form-label">Unit</label>
                                    <select class="form-select @error('weight_unit') is-invalid @enderror" 
                                            id="weight_unit" name="weight_unit">
                                        <option value="kg" {{ old('weight_unit') == 'kg' ? 'selected' : '' }}>kg</option>
                                        <option value="g" {{ old('weight_unit') == 'g' ? 'selected' : '' }}>g</option>
                                        <option value="lb" {{ old('weight_unit') == 'lb' ? 'selected' : '' }}>lb</option>
                                        <option value="oz" {{ old('weight_unit') == 'oz' ? 'selected' : '' }}>oz</option>
                                    </select>
                                    @error('weight_unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Improved Image Upload Section -->
                        <div class="mb-3">
                            <label for="images" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Product Images
                            </label>
                            <div class="border rounded p-3 bg-light">
                                <div class="d-flex align-items-center justify-content-center border-dashed p-4 rounded bg-white" 
                                     id="drop-zone" 
                                     style="border: 2px dashed #ccc; cursor: pointer;">
                                    <div class="text-center">
                                        <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                        <p class="mb-1">Click to upload or drag and drop</p>
                                        <p class="small text-muted mb-0">Multiple images allowed (JPG, PNG, GIF, WEBP)</p>
                                        <p class="small text-muted">Max 2MB each</p>
                                    </div>
                                    <input type="file" class="form-control d-none @error('images') is-invalid @enderror" 
                                           id="images" name="images[]" multiple accept="image/*">
                                </div>
                                @error('images')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                
                                <div id="image-preview" class="mt-3 d-flex flex-wrap gap-2"></div>
                                
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Selected files: <span id="file-count">0</span>
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3" 
                              placeholder="Enter detailed product description here...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Product Attributes Section -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-list text-primary me-1"></i>Product Attributes
                    </label>
                    <div id="attributes-container">
                        <div class="attribute-row mb-2">
                            <div class="row">
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="attributes[0][name]" 
                                        placeholder="e.g., Color">
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" name="attributes[0][description]" 
                                        placeholder="e.g., Black">
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary mt-2" id="add-attribute">
                        <i class="fas fa-plus me-1"></i> Add Attribute
                    </button>
                </div>

                <!-- Related Products Section -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-link text-primary me-1"></i>Related Products
                    </label>
                    <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                        @foreach($allProducts as $relatedProduct)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="related_products[]" 
                                    value="{{ $relatedProduct->id }}" 
                                    id="related_product_{{ $relatedProduct->id }}"
                                    {{ in_array($relatedProduct->id, old('related_products', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="related_product_{{ $relatedProduct->id }}">
                                    {{ $relatedProduct->name }} ({{ $relatedProduct->product_code }}) - ${{ number_format($relatedProduct->regular_price, 2) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('related_products')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let attributeCount = 1;
    
    // Add attribute field
    document.getElementById('add-attribute').addEventListener('click', function() {
        const container = document.getElementById('attributes-container');
        const newRow = document.createElement('div');
        newRow.className = 'attribute-row mb-2';
        newRow.innerHTML = `
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="attributes[${attributeCount}][name]" 
                        placeholder="e.g., Size">
                </div>
                <div class="col-md-5">
                    <input type="text" class="form-control" name="attributes[${attributeCount}][description]" 
                        placeholder="e.g., Large">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                </div>
            </div>
        `;
        container.appendChild(newRow);
        attributeCount++;
    });
    
    // Remove attribute field
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-attribute')) {
            if (document.querySelectorAll('.attribute-row').length > 1) {
                e.target.closest('.attribute-row').remove();
            } else {
                alert('You need at least one attribute field.');
            }
        }
    });

    // Image upload functionality
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('images');
    const imagePreview = document.getElementById('image-preview');
    const fileCount = document.getElementById('file-count');

    dropZone.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function(e) {
        handleFiles(e.target.files);
    });

    dropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#007bff';
        dropZone.style.backgroundColor = '#f8f9fa';
    });

    dropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '#fff';
    });

    dropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropZone.style.borderColor = '#ccc';
        dropZone.style.backgroundColor = '#fff';
        
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            handleFiles(e.dataTransfer.files);
        }
    });

    function handleFiles(files) {
        imagePreview.innerHTML = '';
        fileCount.textContent = files.length;
        
        if (files.length > 0) {
            Array.from(files).forEach(file => {
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'position-relative';
                        previewDiv.style.width = '100px';
                        previewDiv.style.height = '100px';
                        
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'img-thumbnail h-100 w-100 object-fit-cover';
                        
                        const removeBtn = document.createElement('button');
                        removeBtn.type = 'button';
                        removeBtn.className = 'btn btn-danger btn-sm position-absolute top-0 end-0';
                        removeBtn.innerHTML = '<i class="fas fa-times"></i>';
                        removeBtn.onclick = function() {
                            previewDiv.remove();
                            updateFileCount();
                        };
                        
                        previewDiv.appendChild(img);
                        previewDiv.appendChild(removeBtn);
                        imagePreview.appendChild(previewDiv);
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    function updateFileCount() {
        const previews = imagePreview.querySelectorAll('.position-relative');
        fileCount.textContent = previews.length;
    }
});
</script>

<style>
.border-dashed {
    border-style: dashed !important;
}
.object-fit-cover {
    object-fit: cover;
}
#drop-zone:hover {
    border-color: #007bff !important;
    background-color: #f8f9fa !important;
}
</style>
@endsection,    @extends('admin.main')

    @section('content')
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-edit text-primary me-2"></i>Edit Product
                    </h5>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-danger">
                        <i class="fas fa-arrow-left me-1"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-tag text-primary me-1"></i>Product Name *
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name', $product->name) }}" 
                                    placeholder="e.g., iPhone 13 Pro Max" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="product_code" class="form-label">
                                    <i class="fas fa-barcode text-primary me-1"></i>Product Code *
                                </label>
                                <input type="text" class="form-control @error('product_code') is-invalid @enderror" 
                                    id="product_code" name="product_code" value="{{ old('product_code', $product->product_code) }}" 
                                    placeholder="e.g., IP13PM-256-BLK" required>
                                @error('product_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="category_id" class="form-label">
                                    <i class="fas fa-folder text-primary me-1"></i>Category *
                                </label>
                                <select class="form-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="brand_id" class="form-label">
                                    <i class="fas fa-copyright text-primary me-1"></i>Brand *
                                </label>
                                <select class="form-select @error('brand_id') is-invalid @enderror" 
                                        id="brand_id" name="brand_id" required>
                                    <option value="">Select Brand</option>
                                    @foreach($brands as $brand)
                                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                            {{ $brand->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="regular_price" class="form-label">
                                            <i class="fas fa-dollar-sign text-primary me-1"></i>Regular Price *
                                        </label>
                                        <input type="number" step="0.01" class="form-control @error('regular_price') is-invalid @enderror" 
                                            id="regular_price" name="regular_price" value="{{ old('regular_price', $product->regular_price) }}" 
                                            placeholder="0.00" required>
                                        @error('regular_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sale_price" class="form-label">
                                            <i class="fas fa-tag text-primary me-1"></i>Sale Price
                                        </label>
                                        <input type="number" step="0.01" class="form-control @error('sale_price') is-invalid @enderror" 
                                            id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}"
                                            placeholder="0.00">
                                        @error('sale_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stock" class="form-label">
                                    <i class="fas fa-cubes text-primary me-1"></i>Stock *
                                </label>
                                <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                                    id="stock" name="stock" value="{{ old('stock', $product->stock) }}" 
                                    placeholder="0" required>
                                @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            {{-- <div class="mb-3">
                                <label for="barcode" class="form-label">
                                    <i class="fas fa-barcode text-primary me-1"></i>Barcode
                                </label>
                                <input type="text" class="form-control @error('barcode') is-invalid @enderror" 
                                    id="barcode" name="barcode" value="{{ old('barcode', $product->barcode) }}"
                                    placeholder="e.g., 123456789012">
                                @error('barcode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div> --}}
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="weight" class="form-label">
                                            <i class="fas fa-weight text-primary me-1"></i>Weight
                                        </label>
                                        <input type="number" step="0.01" class="form-control @error('weight') is-invalid @enderror" 
                                            id="weight" name="weight" value="{{ old('weight', $product->weight) }}"
                                            placeholder="0.00">
                                        @error('weight')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label for="weight_unit" class="form-label">Unit</label>
                                        <select class="form-select @error('weight_unit') is-invalid @enderror" 
                                                id="weight_unit" name="weight_unit">
                                            <option value="kg" {{ old('weight_unit', $product->weight_unit) == 'kg' ? 'selected' : '' }}>kg</option>
                                            <option value="g" {{ old('weight_unit', $product->weight_unit) == 'g' ? 'selected' : '' }}>g</option>
                                            <option value="lb" {{ old('weight_unit', $product->weight_unit) == 'lb' ? 'selected' : '' }}>lb</option>
                                            <option value="oz" {{ old('weight_unit', $product->weight_unit) == 'oz' ? 'selected' : '' }}>oz</option>
                                        </select>
                                        @error('weight_unit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <!-- Improved Image Upload Section -->
                            <div class="mb-3">
                                <label for="images" class="form-label">
                                    <i class="fas fa-image text-primary me-1"></i>Product Images
                                </label>
                                <div class="border rounded p-3 bg-light">
                                    <div class="d-flex align-items-center justify-content-center border-dashed p-4 rounded bg-white" 
                                        id="drop-zone" 
                                        style="border: 2px dashed #ccc; cursor: pointer;">
                                        <div class="text-center">
                                            <i class="fas fa-cloud-upload-alt fa-2x text-muted mb-2"></i>
                                            <p class="mb-1">Click to upload or drag and drop</p>
                                            <p class="small text-muted mb-0">Multiple images allowed (JPG, PNG, GIF, WEBP)</p>
                                            <p class="small text-muted">Max 2MB each</p>
                                        </div>
                                        <input type="file" class="form-control d-none @error('images') is-invalid @enderror" 
                                            id="images" name="images[]" multiple accept="image/*">
                                    </div>
                                    @error('images')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    
                                    <div id="image-preview" class="mt-3 d-flex flex-wrap gap-2"></div>
                                    
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Selected files: <span id="file-count">0</span>
                                        </small>
                                    </div>
                                    
                                    @if($product->images->count() > 0)
                                        <div class="mt-4">
                                            <h6>Current Images:</h6>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($product->images as $image)
                                                    <div class="position-relative d-inline-block">
                                                        <img src="{{ asset('storage/' . $image->image_url) }}" 
                                                            alt="Product Image" class="img-thumbnail" width="100" height="100" style="object-fit: cover;">
                                                        <div class="form-check position-absolute top-0 end-0 m-1">
                                                            <input class="form-check-input" type="checkbox" 
                                                                name="delete_images[]" value="{{ $image->id }}" 
                                                                id="delete_image_{{ $image->id }}">
                                                            <label class="form-check-label" for="delete_image_{{ $image->id }}">
                                                                Delete
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left text-primary me-1"></i>Description
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                id="description" name="description" rows="3" 
                                placeholder="Enter detailed product description here...">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-list text-primary me-1"></i>Product Attributes
                        </label>
                        <div id="attributes-container">
                            @php
                                $attributeCount = 0;
                            @endphp
                            @foreach($product->attributes as $attribute)
                                <div class="attribute-row mb-2">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" 
                                                name="attributes[{{ $attributeCount }}][name]" 
                                                value="{{ $attribute->name }}" placeholder="e.g., Color">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" 
                                                name="attributes[{{ $attributeCount }}][description]" 
                                                value="{{ $attribute->description }}" placeholder="e.g., Black">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $attributeCount++;
                                @endphp
                            @endforeach
                            
                            @if($product->attributes->count() == 0)
                                <div class="attribute-row mb-2">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="attributes[0][name]" 
                                                placeholder="e.g., Color">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" class="form-control" name="attributes[0][description]" 
                                                placeholder="e.g., Black">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                                        </div>
                                    </div>
                                </div>
                                @php
                                    $attributeCount = 1;
                                @endphp
                            @endif
                        </div>
                        <button type="button" class="btn btn-secondary mt-2" id="add-attribute">
                            <i class="fas fa-plus me-1"></i> Add Attribute
                        </button>
                    </div>

                    <!-- Related Products Section -->
                    {{-- <div class="mb-3">
                        <label for="related_products" class="form-label">
                            <i class="fas fa-link text-primary me-1"></i>Related Products
                        </label>
                        <select class="form-select form-select-lg @error('related_products') is-invalid @enderror" 
                                id="related_products" name="related_products[]" multiple size="5">
                            @foreach($allProducts as $relatedProduct)
                                <option value="{{ $relatedProduct->id }}" 
                                    {{ in_array($relatedProduct->id, old('related_products', $product->relatedProducts->pluck('related_product_id')->toArray())) ? 'selected' : '' }}>
                                    {{ $relatedProduct->name }} ({{ $relatedProduct->product_code }}) - ${{ number_format($relatedProduct->regular_price, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('related_products')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Hold Ctrl/Cmd to select multiple products</div>
                    </div> --}}
                    
                    <!-- Related Products Section -->
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-link text-primary me-1"></i>Related Products
                        </label>
                        <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                            @foreach($allProducts as $relatedProduct)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="related_products[]" 
                                        value="{{ $relatedProduct->id }}" 
                                        id="related_product_{{ $relatedProduct->id }}"
                                        {{ in_array($relatedProduct->id, old('related_products', $product->relatedProducts->pluck('related_product_id')->toArray())) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="related_product_{{ $relatedProduct->id }}">
                                        {{ $relatedProduct->name }} ({{ $relatedProduct->product_code }}) - ${{ number_format($relatedProduct->regular_price, 2) }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('related_products')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-outline-secondary me-md-2">
                            <i class="fas fa-undo me-1"></i> Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let attributeCount = {{ $attributeCount }};
        
        // Add attribute field
        document.getElementById('add-attribute').addEventListener('click', function() {
            const container = document.getElementById('attributes-container');
            const newRow = document.createElement('div');
            newRow.className = 'attribute-row mb-2';
            newRow.innerHTML = `
                <div class="row">
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="attributes[${attributeCount}][name]" 
                            placeholder="e.g., Size">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" name="attributes[${attributeCount}][description]" 
                            placeholder="e.g., Large">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                    </div>
                </div>
            `;
            container.appendChild(newRow);
            attributeCount++;
        });
        
        // Remove attribute field
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('remove-attribute')) {
                e.target.closest('.attribute-row').remove();
            }
        });
    });
    </script>
    @endsection,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Products Management</h5>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Product
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Barcode</th>
                                    <th scope="col" class="px-3 py-2">Product Code(SKU)</th>
                                    <th scope="col" class="px-3 py-2">Main Category</th>
                                    <th scope="col" class="px-3 py-2">Main Brand</th>
                                    <th scope="col" class="px-3 py-2">Stock</th>
                                    <th scope="col" class="px-3 py-2">Price</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                <tr>
                                    <td class="px-3 py-2">{{ $product->id }}</td>
                                    <td class="px-3 py-2 fw-bold">{{ $product->name }}</td>
                                    <td class="px-3 py-2">
                                        @if($product->barcode && strlen($product->barcode) === 12)
                                            <div class="text-center">
                                                {!! $product->barcode_image !!}
                                                <div class="mt-1 small text-muted">{{ $product->barcode }}</div>
                                            </div>
                                        @else
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $product->product_code }}</td>
                                    <td class="px-3 py-2">{{ $product->mainCategory->category_name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $product->mainBrand->brand_name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">{{ $product->stock }}</td>
                                    <td class="px-3 py-2">${{ number_format($product->regular_price, 2) }}</td>
                                    <td class="px-3 py-2">{{ $product->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('products.show', $product->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('products.edit', $product->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this product?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4">No products found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $products->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')
@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>Product Details
                </h5>
                <a href="{{ route('products.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Product Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $product->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $product->name }}</p>
                        <p><strong><i class="fas fa-barcode text-secondary me-1"></i> Product Code:</strong> {{ $product->product_code }}</p>
                        <p><strong><i class="fas fa-folder text-secondary me-1"></i> Category:</strong> {{ $product->category->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-copyright text-secondary me-1"></i> Brand:</strong> {{ $product->brand->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-cubes text-secondary me-1"></i> Stock:</strong> {{ $product->stock }}</p>
                        <p><strong><i class="fas fa-dollar-sign text-secondary me-1"></i> Regular Price:</strong> ${{ number_format($product->regular_price, 2) }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Sale Price:</strong> 
                            @if($product->sale_price)
                                ${{ number_format($product->sale_price, 2) }}
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-weight text-secondary me-1"></i> Weight:</strong> 
                            @if($product->weight)
                                {{ $product->weight }} {{ $product->weight_unit }}
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-barcode text-secondary me-1"></i> Barcode:</strong> 
                            @if($product->barcode && strlen($product->barcode) === 12)
                                <div class="d-flex flex-column align-items-start mt-2">
                                    <div class="mb-1">
                                        {!! $product->barcode_image !!}
                                    </div>
                                    <small class="text-muted">{{ $product->barcode }}</small>
                                </div>
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $product->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $product->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    @if($product->images->count() > 0)
                        <h5 class="border-bottom pb-2">
                            <i class="fas fa-image text-primary me-2"></i>Product Images
                        </h5>
                        <div class="row">
                            @foreach($product->images as $image)
                                <div class="col-md-4 mb-3">
                                    <img src="{{ asset('storage/' . $image->image_url) }}" 
                                         alt="Product Image" class="img-fluid rounded shadow-sm">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="mb-3">
                <h5 class="border-bottom pb-2">
                    <i class="fas fa-align-left text-primary me-2"></i>Description
                </h5>
                <p>{{ $product->description ?? 'No description available.' }}</p>
            </div>
            
            @if($product->attributes->count() > 0)
                <div class="mb-3">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-list text-primary me-2"></i>Product Attributes
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Attribute Name</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->attributes as $attribute)
                                    <tr>
                                        <td>{{ $attribute->name }}</td>
                                        <td>{{ $attribute->description }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @if($product->relatedProducts->count() > 0)
                <div class="mb-3">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-link text-primary me-2"></i>Related Products
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th>Product Code</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->relatedProducts as $related)
                                    <tr>
                                        <td>{{ $related->relatedProduct->name }}</td>
                                        <td>{{ $related->relatedProduct->product_code }}</td>
                                        <td>${{ number_format($related->relatedProduct->regular_price, 2) }}</td>
                                    </tr>
                                @endforeach 
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this product?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create Category
                </h5>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Category Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Electronics" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Category
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Category) --</option>
                                @foreach($parent_categories as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Leave empty to create main category. Select parent to create subcategory.
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Category URL
                            </label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" 
                                   id="url" name="url" value="{{ old('url') }}" 
                                   placeholder="https://example.com/category">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Category Image
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Accepted formats: JPG, PNG, SVG, GIF, WEBP. Max size: 2MB</div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3" 
                              placeholder="Enter category description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Category
                </h5>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Category Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $category->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Category
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Category) --</option>
                                @foreach($parent_categories as $parent)
                                    <option value="{{ $parent->id }}" 
                                        {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                        {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Category URL
                            </label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" 
                                   id="url" name="url" value="{{ old('url', $category->url) }}">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Category Image
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($category->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                        alt="Category Image" class="img-fluid rounded shadow-sm" style="max-height:200px;">
                                    <p class="small text-muted mt-1">
                                        <i class="fas fa-info-circle me-1"></i> Current image
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-list-alt text-primary me-2"></i>Categories Management
                        </h5>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Category
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Image</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Type</th>
                                    <th scope="col" class="px-3 py-2">Parent</th>
                                    <th scope="col" class="px-3 py-2">Products</th>
                                    <th scope="col" class="px-3 py-2">Subcategories</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                <tr>
                                    <td class="px-3 py-2">{{ $category->id }}</td>
                                    <td class="px-3 py-2">
                                        @if($category->image)
                                            <img src="{{ asset('storage/' . $category->image) }}" 
                                                 alt="{{ $category->name }}" 
                                                 class="rounded" 
                                                 width="50" 
                                                 height="50" 
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-secondary"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 fw-bold">{{ $category->name }}</td>
                                    <td class="px-3 py-2">
                                        @if($category->parent_id)
                                            <span class="badge bg-info">Subcategory</span>
                                        @else
                                            <span class="badge bg-success">Main Category</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $category->parent->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-primary">{{ $category->products->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-secondary">{{ $category->children->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">{{ $category->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('categories.show', $category->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('categories.edit', $category->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this category?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">No categories found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($categories->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $categories->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>Category Details
                </h5>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Category Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $category->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $category->name }}</p>
                        <p><strong><i class="fas fa-sitemap text-secondary me-1"></i> Type:</strong> 
                            @if($category->parent_id)
                                <span class="badge bg-info">Subcategory</span>
                            @else
                                <span class="badge bg-success">Main Category</span>
                            @endif
                        </p>
                        <p><strong><i class="fas fa-level-up-alt text-secondary me-1"></i> Parent Category:</strong> {{ $category->parent->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-link text-secondary me-1"></i> URL:</strong> 
                            @if($category->url)
                                <a href="{{ $category->url }}" target="_blank">{{ $category->url }}</a>
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $category->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $category->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    @if($category->image)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . $category->image) }}" 
                                alt="Category Image" class="img-fluid rounded shadow" style="max-height:200px;">
                            <p class="small text-muted mt-1">
                                <i class="fas fa-image me-1"></i> Category Image
                            </p>
                        </div>
                    @endif        
                    
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-align-left text-primary me-2"></i>Description
                    </h5>
                    <p>{{ $category->description ?? 'No description available.' }}</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-code-branch text-primary me-2"></i>Subcategories ({{ $category->children->count() }})
                    </h5>
                    @if($category->children->count() > 0)
                        <div class="list-group">
                            @foreach($category->children as $child)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><i class="fas fa-tag me-1"></i> {{ $child->name }}</strong>
                                            @if($child->description)
                                                <br><small class="text-muted">{{ Str::limit($child->description, 50) }}</small>
                                            @endif
                                        </div>
                                        <a href="{{ route('categories.show', $child->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No subcategories found.
                        </div>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-box text-primary me-2"></i>Products ({{ $category->products->count() }})
                    </h5>
                    @if($category->products->count() > 0)
                        <div class="list-group">
                            @foreach($category->products as $product)
                                <div class="list-group-item">
                                    <strong><i class="fas fa-cube me-1"></i> {{ $product->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-barcode me-1"></i> Code: {{ $product->product_code }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-dollar-sign me-1"></i> Price: ${{ number_format($product->regular_price, 2) }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No products found for this category.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this category?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle text-primary me-2"></i>Create Brand
                </h5>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Brand Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., Samsung" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Brand
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Brand) --</option>
                                @foreach($parent_brands as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                Leave empty to create main brand. Select parent to create sub-brand.
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Brand URL
                            </label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" 
                                   id="url" name="url" value="{{ old('url') }}" 
                                   placeholder="https://example.com/brand">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Brand Image
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Accepted formats: JPG, PNG, SVG, GIF, WEBP. Max size: 2MB</div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3" 
                              placeholder="Enter brand description">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Create Brand
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>Edit Brand
                </h5>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <form action="{{ route('brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag text-primary me-1"></i>Brand Name *
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $brand->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="parent_id" class="form-label">
                                <i class="fas fa-sitemap text-primary me-1"></i>Parent Brand
                            </label>
                            <select class="form-select @error('parent_id') is-invalid @enderror" 
                                    id="parent_id" name="parent_id">
                                <option value="">-- No Parent (Main Brand) --</option>
                                @foreach($parent_brands as $parent)
                                    <option value="{{ $parent->id }}" 
                                        {{ old('parent_id', $brand->parent_id) == $parent->id ? 'selected' : '' }}
                                        {{ $parent->id == $brand->id ? 'disabled' : '' }}>
                                        {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="url" class="form-label">
                                <i class="fas fa-link text-primary me-1"></i>Brand URL
                            </label>
                            <input type="url" class="form-control @error('url') is-invalid @enderror" 
                                   id="url" name="url" value="{{ old('url', $brand->url) }}">
                            @error('url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="image" class="form-label">
                                <i class="fas fa-image text-primary me-1"></i>Brand Image
                            </label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                   id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            @if($brand->image)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $brand->image) }}" 
                                        alt="Brand Image" class="img-fluid rounded shadow-sm" style="max-height:200px;">
                                    <p class="small text-muted mt-1">
                                        <i class="fas fa-info-circle me-1"></i> Current image
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">
                        <i class="fas fa-align-left text-primary me-1"></i>Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $brand->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <button type="reset" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Brand
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-copyright text-primary me-2"></i>Brands Management
                        </h5>
                        <a href="{{ route('brands.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i> Add Brand
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="px-3 py-2">ID</th>
                                    <th scope="col" class="px-3 py-2">Image</th>
                                    <th scope="col" class="px-3 py-2">Name</th>
                                    <th scope="col" class="px-3 py-2">Type</th>
                                    <th scope="col" class="px-3 py-2">Parent</th>
                                    <th scope="col" class="px-3 py-2">Products</th>
                                    <th scope="col" class="px-3 py-2">Sub-brands</th>
                                    <th scope="col" class="px-3 py-2">Created At</th>
                                    <th scope="col" class="px-3 py-2 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($brands as $brand)
                                <tr>
                                    <td class="px-3 py-2">{{ $brand->id }}</td>
                                    <td class="px-3 py-2">
                                        @if($brand->image)
                                            <img src="{{ asset('storage/' . $brand->image) }}" 
                                                 alt="{{ $brand->name }}" 
                                                 class="rounded" 
                                                 width="50" 
                                                 height="50" 
                                                 style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-secondary"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2 fw-bold">{{ $brand->name }}</td>
                                    <td class="px-3 py-2">
                                        @if($brand->parent_id)
                                            <span class="badge bg-info">Sub-brand</span>
                                        @else
                                            <span class="badge bg-success">Main Brand</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-2">{{ $brand->parent->name ?? 'N/A' }}</td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-primary">{{ $brand->products->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge bg-secondary">{{ $brand->children->count() }}</span>
                                    </td>
                                    <td class="px-3 py-2">{{ $brand->created_at->format('d M Y') }}</td>
                                    <td class="px-3 py-2">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('brands.show', $brand->id) }}" 
                                               class="btn btn-sm btn-outline-info rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="View">
                                                <i class="fas fa-eye fa-xs"></i>
                                            </a>
                                            <a href="{{ route('brands.edit', $brand->id) }}" 
                                               class="btn btn-sm btn-outline-primary rounded-circle p-0 d-flex align-items-center justify-content-center"
                                               style="width: 32px; height: 32px;"
                                               title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <form action="{{ route('brands.destroy', $brand->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                                        style="width: 32px; height: 32px;"
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this brand?')">
                                                    <i class="fas fa-trash fa-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">No brands found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($brands->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        <nav>
                            {{ $brands->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection,@extends('admin.main')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-eye text-primary me-2"></i>Brand Details
                </h5>
                <a href="{{ route('brands.index') }}" class="btn btn-outline-danger">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-info-circle text-primary me-2"></i>Brand Information
                    </h5>
                    <div class="mb-3">
                        <p><strong><i class="fas fa-id-card text-secondary me-1"></i> ID:</strong> {{ $brand->id }}</p>
                        <p><strong><i class="fas fa-tag text-secondary me-1"></i> Name:</strong> {{ $brand->name }}</p>
                        <p><strong><i class="fas fa-sitemap text-secondary me-1"></i> Type:</strong> 
                            @if($brand->parent_id)
                                <span class="badge bg-info">Sub-brand</span>
                            @else
                                <span class="badge bg-success">Main Brand</span>
                            @endif
                        </p>
                        <p><strong><i class="fas fa-level-up-alt text-secondary me-1"></i> Parent Brand:</strong> {{ $brand->parent->name ?? 'N/A' }}</p>
                        <p><strong><i class="fas fa-link text-secondary me-1"></i> URL:</strong> 
                            @if($brand->url)
                                <a href="{{ $brand->url }}" target="_blank">{{ $brand->url }}</a>
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong><i class="fas fa-calendar-plus text-secondary me-1"></i> Created At:</strong> {{ $brand->created_at->format('d M Y, H:i') }}</p>
                        <p><strong><i class="fas fa-calendar-check text-secondary me-1"></i> Updated At:</strong> {{ $brand->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    @if($brand->image)
                        <div class="text-center mb-3">
                            <img src="{{ asset('storage/' . $brand->image) }}" 
                                alt="Brand Image" class="img-fluid rounded shadow" style="max-height:200px;">
                            <p class="small text-muted mt-1">
                                <i class="fas fa-image me-1"></i> Brand Image
                            </p>
                        </div>
                    @endif        
                    
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-align-left text-primary me-2"></i>Description
                    </h5>
                    <p>{{ $brand->description ?? 'No description available.' }}</p>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-code-branch text-primary me-2"></i>Sub-brands ({{ $brand->children->count() }})
                    </h5>
                    @if($brand->children->count() > 0)
                        <div class="list-group">
                            @foreach($brand->children as $child)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong><i class="fas fa-tag me-1"></i> {{ $child->name }}</strong>
                                            @if($child->description)
                                                <br><small class="text-muted">{{ Str::limit($child->description, 50) }}</small>
                                            @endif
                                        </div>
                                        <a href="{{ route('brands.show', $child->id) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No sub-brands found.
                        </div>
                    @endif
                </div>
                
                <div class="col-md-6">
                    <h5 class="border-bottom pb-2">
                        <i class="fas fa-box text-primary me-2"></i>Products ({{ $brand->products->count() }})
                    </h5>
                    @if($brand->products->count() > 0)
                        <div class="list-group">
                            @foreach($brand->products as $product)
                                <div class="list-group-item">
                                    <strong><i class="fas fa-cube me-1"></i> {{ $product->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-barcode me-1"></i> Code: {{ $product->product_code }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-dollar-sign me-1"></i> Price: ${{ number_format($product->regular_price, 2) }}
                                    </small>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-1"></i> No products found for this brand.
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="mt-4 border-top pt-3">
                <a href="{{ route('brands.edit', $brand->id) }}" class="btn btn-primary me-2">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('brands.destroy', $brand->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this brand?')">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('usertype')->default('user');
            $table->string('phone')->nullable();
            $table->string('phone_country_code')->nullable()->default('+95');
            $table->text('address')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            // $table->timestamp('phone_verified_at')->nullable();
            // $table->string('otp')->nullable();
            // $table->timestamp('otp_expires_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $teams = config('permission.teams');
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $pivotRole = $columnNames['role_pivot_key'] ?? 'role_id';
        $pivotPermission = $columnNames['permission_pivot_key'] ?? 'permission_id';

        throw_if(empty($tableNames), new Exception('Error: config/permission.php not loaded. Run [php artisan config:clear] and try again.'));
        throw_if($teams && empty($columnNames['team_foreign_key'] ?? null), new Exception('Error: team_foreign_key on config/permission.php not loaded. Run [php artisan config:clear] and try again.'));

        Schema::create($tableNames['permissions'], static function (Blueprint $table) {
            // $table->engine('InnoDB');
            $table->bigIncrements('id'); // permission id
            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create($tableNames['roles'], static function (Blueprint $table) use ($teams, $columnNames) {
            // $table->engine('InnoDB');
            $table->bigIncrements('id'); // role id
            if ($teams || config('permission.testing')) { // permission.testing is a fix for sqlite testing
                $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();
                $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');
            }
            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
            $table->timestamps();
            if ($teams || config('permission.testing')) {
                $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
            } else {
                $table->unique(['name', 'guard_name']);
            }
        });

        Schema::create($tableNames['model_has_permissions'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotPermission, $teams) {
            $table->unsignedBigInteger($pivotPermission);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            } else {
                $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            }

        });

        Schema::create($tableNames['model_has_roles'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotRole, $teams) {
            $table->unsignedBigInteger($pivotRole);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            } else {
                $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            }
        });

        Schema::create($tableNames['role_has_permissions'], static function (Blueprint $table) use ($tableNames, $pivotRole, $pivotPermission) {
            $table->unsignedBigInteger($pivotPermission);
            $table->unsignedBigInteger($pivotRole);

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');

            $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
        });

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not found and defaults could not be merged. Please publish the package configuration before proceeding, or drop the tables manually.');
        }

        Schema::drop($tableNames['role_has_permissions']);
        Schema::drop($tableNames['model_has_roles']);
        Schema::drop($tableNames['model_has_permissions']);
        Schema::drop($tableNames['roles']);
        Schema::drop($tableNames['permissions']);
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
,<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('url')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('url')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('brands')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('stock')->default(0);
            $table->string('product_code')->unique();
            $table->decimal('regular_price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('weight_unit')->default('kg');
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->string('barcode')->nullable();
            
            // Correct foreign keys
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('image_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('related_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->foreignId('related_product_id')->constrained('products');
            $table->foreignId('category_id')->constrained();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('related_products');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->string('class');
            $table->string('name');
            $table->text('api_token')->nullable();
            $table->text('api_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('link');
            $table->foreignId('category_id')->nullable()->constrained();
            $table->foreignId('brand_id')->nullable()->constrained();
            $table->foreignId('product_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('urls');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->text('url')->nullable()->change();
        });
        
        Schema::table('brands', function (Blueprint $table) {
            $table->text('url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('url', 255)->nullable()->change();
        });
        
        Schema::table('brands', function (Blueprint $table) {
            $table->string('url', 255)->nullable()->change();
        });
    }
};,<?php

namespace Database\Seeders;


use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // အခြား Seeder တွေကို ခေါ်ချင်ရင် ဒီမှာ ထည့်နိုင်မယ်/ ပုံ AZM
        $this->call(UserRolePermissionSeeder::class);
    }
}



,<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserRolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Permissions
        Permission::create(['name' => 'view role']);
        Permission::create(['name' => 'create role']);
        Permission::create(['name' => 'update role']);
        Permission::create(['name' => 'delete role']);

        Permission::create(['name' => 'view permission']);
        Permission::create(['name' => 'create permission']);
        Permission::create(['name' => 'update permission']);
        Permission::create(['name' => 'delete permission']);

        Permission::create(['name' => 'view user']);
        Permission::create(['name' => 'create user']);
        Permission::create(['name' => 'update user']);
        Permission::create(['name' => 'delete user']);

        Permission::create(['name' => 'view product']);
        Permission::create(['name' => 'create product']);
        Permission::create(['name' => 'update product']);
        Permission::create(['name' => 'delete product']);

        // Create Roles
        $superAdminRole = Role::create(['name' => 'super-admin']); //as super-admin
        $adminRole = Role::create(['name' => 'admin']);
        $staffRole = Role::create(['name' => 'staff']);
        $userRole = Role::create(['name' => 'user']);

        // Lets give all permission to super-admin role.
        $allPermissionNames = Permission::pluck('name')->toArray();
        $superAdminRole->givePermissionTo($allPermissionNames);

        // Let's give few permissions to admin role.
        $adminRole->givePermissionTo(['create role', 'view role', 'update role']);
        $adminRole->givePermissionTo(['create permission', 'view permission']);
        $adminRole->givePermissionTo(['create user', 'view user', 'update user']);
        $adminRole->givePermissionTo(['create product', 'view product', 'update product']);

        // Let's give some permissions to staff role
        $staffRole->givePermissionTo(['view user', 'view product']);
        
        // Let's Create User and assign Role to it.

        $superAdminUser = User::firstOrCreate([
            'email' => 'casabellait0007@gmail.com',
        ], [
            'name' => 'Super Admin',
            'email' => 'casabellait0007@gmail.com',
            'usertype' => 'admin',
            'phone' => '9769000788',
            'address' => '123 Admin Street, New York City',
            'password' => Hash::make('password123!@#'),
        ]);

        $superAdminUser->assignRole($superAdminRole);

        $adminUser = User::firstOrCreate([
            'email' => 'admin@gmail.com'
        ], [
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'usertype' => 'admin',
            'phone' => '9769000888',
            'address' => '456 Admin Avenue, Admin Town',
            'password' => Hash::make('password'),
        ]);

        $adminUser->assignRole($adminRole);

        $staffUser = User::firstOrCreate([
            'email' => 'staff@gmail.com',
        ], [
            'name' => 'Staff User',
            'email' => 'staff@gmail.com',
            'usertype' => 'staff',
            'phone' => '9769000777',
            'address' => '789 Staff Road, Staff City',
            'password' => Hash::make('password'),
        ]);

        $staffUser->assignRole($staffRole);

        // Create a regular user
        $regularUser = User::firstOrCreate([
            'email' => 'user@gmail.com',
        ], [
            'name' => 'Regular User',
            'email' => 'user@gmail.com',
            'usertype' => 'user',
            'phone' => '9769000555',
            'address' => '321 User Lane, User Town',
            'password' => Hash::make('password'),
        ]);

        $regularUser->assignRole($userRole);

        // Create additional test users
        $testUsers = [
            [
                'name' => 'Mg Mg',
                'email' => 'mgmg@example.com',
                'usertype' => 'user',
                'phone' => '9769000444',
                'address' => '100 Main Street, Anytown',
                'password' => Hash::make('password123'),
                'role' => $userRole
            ],
            [
                'name' => 'Kg Kg',
                'email' => 'kgkg@example.com',
                'usertype' => 'staff',
                'phone' => '9769000333',
                'address' => '200 Oak Avenue, Somecity',
                'password' => Hash::make('password123'),
                'role' => $staffRole
            ],
            [
                'name' => 'Alene Kyi',
                'email' => 'alenekyi@example.com',
                'usertype' => 'admin',
                'phone' => '9769000222',
                'address' => '300 Pine Road, Othercity',
                'password' => Hash::make('password123'),    
                'role' => $adminRole
            ],
        ];

        foreach ($testUsers as $userData) {
            $role = $userData['role'];
            unset($userData['role']);
            
            $user = User::firstOrCreate(['email' => $userData['email']], $userData);
            $user->assignRole($role);
        }
    }
},    <?php

    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            web: __DIR__.'/../routes/web.php',
            commands: __DIR__.'/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'admin' => \App\Http\Middleware\Admin::class,
                'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
                'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
                'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class, 
                'verified.phone' => \App\Http\Middleware\EnsurePhoneIsVerified::class,
                'DNS1D' => Milon\Barcode\Facades\DNS1DFacade::class,
                'DNS2D' => Milon\Barcode\Facades\DNS2DFacade::class,   
            ]);
        })
        ->withExceptions(function (Exceptions $exceptions) {
            //
        })->create();
,<?php

return [
    App\Providers\AppServiceProvider::class,
    Spatie\Permission\PermissionServiceProvider::class,
    Milon\Barcode\BarcodeServiceProvider::class,
];
,<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check() && Auth::user()->usertype != 'admin')
        {
            return redirect()->route('home');
        }
        return $next($request);
    }
}
,<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'brands';
    protected $fillable = ['name', 'description', 'url', 'image', 'parent_id'];

    public function parent()
    {
        return $this->belongsTo(Brand::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Brand::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Check if brand is main brand (no parent)
    public function getIsMainBrandAttribute()
    {
        return is_null($this->parent_id);
    }
},<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'description', 'url', 'image', 'parent_id'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Check if category is main category (no parent)
    public function getIsMainCategoryAttribute()
    {
        return is_null($this->parent_id);
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Milon\Barcode\Facades\DNS1DFacade;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $fillable = [
        'name', 'description', 'stock', 'product_code', 'regular_price', 
        'sale_price', 'weight', 'weight_unit', 'width', 'height', 'length', 
        'barcode','category_id', 'brand_id'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->barcode)) {
                $product->barcode = static::generateValidUPCA();
            }
        });
    }

    protected static function generateValidUPCA()
    {
        $digits = '';
        for ($i = 0; $i < 11; $i++) {
            $digits .= rand(0, 9);
        }
        
        $checkDigit = static::calculateUPCACheckDigit($digits);
        return $digits . $checkDigit;
    }

    protected static function calculateUPCACheckDigit($digits)
    {
        $sum = 0;
        for ($i = 0; $i < 11; $i += 2) {
            $sum += (int) $digits[$i];
        }
        $sum *= 3;
        for ($i = 1; $i < 11; $i += 2) {
            $sum += (int) $digits[$i];
        }
        $remainder = $sum % 10;
        return $remainder === 0 ? 0 : 10 - $remainder;
    }

    public function getBarcodeImageAttribute()
    {
        if (!$this->barcode || strlen($this->barcode) !== 12) {
            return null;
        }
        
        try {
            return DNS1DFacade::getBarcodeHTML($this->barcode, 'UPCA');
        } catch (\Exception $e) {
            return null;
        }
    }

    // Correct relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function relatedProducts()
    {
        return $this->hasMany(RelatedProduct::class, 'product_id');
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $table = 'product_attributes';
    protected $fillable = ['product_id', 'name', 'description'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}

,<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';
    protected $fillable = ['product_id', 'image_url'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
,<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatedProduct extends Model
{
    protected $table = "related_products";
    protected $fillable = ['product_id', 'related_product_id', 'maincategory_id'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function relatedProduct()
    {
        return $this->belongsTo(Product::class, 'related_product_id');
    }

    public function Category()
    {
        return $this->belongsTo(Category::class, 'maincategory_id');
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';
    protected $fillable = ['class', 'name', 'api_token', 'api_link'];

}
,<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $table = 'urls';
    protected $fillable = ['name', 'link', 'category_id', 'brand_id', 'product_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
,<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    
    protected $fillable = [
        'name',
        'email',
        'usertype',
        'phone',
        'phone_country_code',
        'address',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

   
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::with('parent', 'children')->paginate(5);
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        $parent_brands = Brand::whereNull('parent_id')->get();
        return view('admin.brands.create', compact('parent_brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        Brand::create($data);

        return redirect()->route('brands.index')
            ->with('success', 'Brand created successfully.');
    }

    public function show(Brand $brand)
    {
        $brand->load('parent', 'children', 'products');
        return view('admin.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $parent_brands = Brand::whereNull('parent_id')
            ->where('id', '!=', $brand->id)
            ->get();
        return view('admin.brands.edit', compact('brand', 'parent_brands'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:brands,id',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }
            $data['image'] = $request->file('image')->store('brands', 'public');
        }

        $brand->update($data);

        return redirect()->route('brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        // Check if brand has children
        if ($brand->children()->count() > 0) {
            return redirect()->route('brands.index')
                ->with('error', 'Cannot delete brand with sub-brands.');
        }

        // Check if brand has products
        if ($brand->products()->count() > 0) {
            return redirect()->route('brands.index')
                ->with('error', 'Cannot delete brand with products.');
        }

        // Delete image if exists
        if ($brand->image) {
            Storage::disk('public')->delete($brand->image);
        }

        $brand->delete();

        return redirect()->route('brands.index')
            ->with('success', 'Brand deleted successfully.');
    }
},<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'children')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parent_categories = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parent_categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        Category::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $parent_categories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        return view('admin.categories.edit', compact('category', 'parent_categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'url' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->children()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete category with subcategories.');
        }

        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete category with products.');
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductAttribute;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductAttributeController extends Controller
{
    public function index()
    {
        $productAttributes = ProductAttribute::with('product')->get();
        return view('admin.product_attributes.index', compact('productAttributes'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.product_attributes.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ProductAttribute::create($request->all());

        return redirect()->route('product_attributes.index')
            ->with('success', 'Product Attribute created successfully.');
    }

    public function show(ProductAttribute $productAttribute)
    {
        $productAttribute->load('product');
        return view('admin.product_attributes.show', compact('productAttribute'));
    }

    public function edit(ProductAttribute $productAttribute)
    {
        $products = Product::all();
        return view('admin.product_attributes.edit', compact('productAttribute', 'products'));
    }

    public function update(Request $request, ProductAttribute $productAttribute)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $productAttribute->update($request->all());

        return redirect()->route('product_attributes.index')
            ->with('success', 'Product Attribute updated successfully.');
    }

    public function destroy(ProductAttribute $productAttribute)
    {
        $productAttribute->delete();

        return redirect()->route('product_attributes.index')
            ->with('success', 'Product Attribute deleted successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\MainBrand;
use App\Models\Category;    
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\ProductAttribute;
use App\Models\RelatedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['mainCategory', 'mainBrand'])->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $maincategories = MainCategory::all();
        $mainbrands = MainBrand::all();
        $allProducts = Product::all();
        return view('admin.products.create', compact('maincategories', 'mainbrands', 'allProducts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'stock' => 'required|integer',
            'product_code' => 'required|unique:products',
            'regular_price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'weight_unit' => 'nullable|max:10',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'barcode' => 'nullable|digits:12',
            'maincategory_id' => 'required|exists:maincategories,id',
            'mainbrand_id' => 'required|exists:mainbrands,id',
            'related_products' => 'nullable|array',
            'related_products.*' => 'exists:products,id',
            'attributes' => 'nullable|array',
            'attributes.*.name' => 'required_with:attributes|string|max:255',
            'attributes.*.description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::create($validated);

            // Handle attributes
            if ($request->has('attributes')) {
                foreach ($request->attributes as $attribute) {
                    if (!empty($attribute['name'])) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'name' => $attribute['name'],
                            'description' => $attribute['description'] ?? null
                        ]);
                    }
                }
            }

            // Handle images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('product_images', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $path
                    ]);
                }
            }

            // Handle related products
            if ($request->has('related_products')) {
                foreach ($request->related_products as $relatedProductId) {
                    if (!empty($relatedProductId)) {
                        RelatedProduct::create([
                            'product_id' => $product->id,
                            'related_product_id' => $relatedProductId,
                            'maincategory_id' => $product->maincategory_id
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating product: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Product $product)
    {
        $product->load(['mainCategory', 'mainBrand', 'images', 'attributes', 'relatedProducts.relatedProduct']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $maincategories = MainCategory::all();
        $mainbrands = MainBrand::all();
        $allProducts = Product::where('id', '!=', $product->id)->get();
        $product->load(['images', 'attributes', 'relatedProducts']);
        return view('admin.products.edit', compact('product', 'maincategories', 'mainbrands', 'allProducts'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'stock' => 'required|integer',
            'product_code' => 'required|unique:products,product_code,' . $product->id,
            'regular_price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'weight' => 'nullable|numeric',
            'weight_unit' => 'nullable|max:10',
            'width' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'length' => 'nullable|numeric',
            'barcode' => 'nullable|digits:12',
            'maincategory_id' => 'required|exists:maincategories,id',
            'mainbrand_id' => 'required|exists:mainbrands,id',
            'related_products' => 'nullable|array',
            'related_products.*' => 'exists:products,id',
            'attributes' => 'nullable|array',
            'attributes.*.name' => 'required_with:attributes|string|max:255',
            'attributes.*.description' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $product->update($validated);

            // Handle attributes
            if ($request->has('attributes')) {
                ProductAttribute::where('product_id', $product->id)->delete();
                
                foreach ($request->attributes as $attribute) {
                    if (!empty($attribute['name'])) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'name' => $attribute['name'],
                            'description' => $attribute['description'] ?? null
                        ]);
                    }
                }
            } else {
                ProductAttribute::where('product_id', $product->id)->delete();
            }

            // Handle image deletion
            if ($request->has('delete_images')) {
                $imagesToDelete = ProductImage::where('product_id', $product->id)
                    ->whereIn('id', $request->delete_images)
                    ->get();
                
                foreach ($imagesToDelete as $image) {
                    Storage::disk('public')->delete($image->image_url);
                    $image->delete();
                }
            }

            // Handle new images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('product_images', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $path
                    ]);
                }
            }

            // Handle related products
            if ($request->has('related_products')) {
                RelatedProduct::where('product_id', $product->id)->delete();
                
                foreach ($request->related_products as $relatedProductId) {
                    if (!empty($relatedProductId)) {
                        RelatedProduct::create([
                            'product_id' => $product->id,
                            'related_product_id' => $relatedProductId,
                            'maincategory_id' => $product->maincategory_id
                        ]);
                    }
                }
            } else {
                RelatedProduct::where('product_id', $product->id)->delete();
            }

            DB::commit();

            return redirect()->route('products.index')->with('success', 'Product updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating product: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            // Delete related records
            $product->images()->delete();
            $product->attributes()->delete();
            $product->relatedProducts()->delete();
            $product->relatedToProducts()->delete();
            
            // Delete the product
            $product->delete();
        });

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function index()
    {
        $productImages = ProductImage::with('product')->get();
        return view('admin.product_images.index', compact('productImages'));
    }

    public function create()
    {
        $products = Product::all();
        return view('admin.product_images.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'image_url' => 'required|url',
        ]);

        ProductImage::create($request->all());

        return redirect()->route('product_images.index')
            ->with('success', 'Product Image created successfully.');
    }

    public function show(ProductImage $productImage)
    {
        $productImage->load('product');
        return view('admin.product_images.show', compact('productImage'));
    }

    public function edit(ProductImage $productImage)
    {
        $products = Product::all();
        return view('admin.product_images.edit', compact('productImage', 'products'));
    }

    public function update(Request $request, ProductImage $productImage)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'image_url' => 'required|url',
        ]);

        $productImage->update($request->all());

        return redirect()->route('product_images.index')
            ->with('success', 'Product Image updated successfully.');
    }

    public function destroy(ProductImage $productImage)
    {
        $productImage->delete();

        return redirect()->route('product_images.index')
            ->with('success', 'Product Image deleted successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::paginate(10);
        return view('admin.shippings.index', compact('shippings'));
    }

    public function create()
    {
        return view('admin.shippings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'api_token' => 'nullable|string',
            'api_link' => 'nullable|url',
        ]);

        Shipping::create($request->all());

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping created successfully.');
    }

    public function show(Shipping $shipping)
    {
        return view('admin.shippings.show', compact('shipping'));
    }

    public function edit(Shipping $shipping)
    {
        return view('admin.shippings.edit', compact('shipping'));
    }

    public function update(Request $request, Shipping $shipping)
    {
        $request->validate([
            'class' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'api_token' => 'nullable|string',
            'api_link' => 'nullable|url',
        ]);

        $shipping->update($request->all());

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping updated successfully.');
    }

    public function destroy(Shipping $shipping)
    {
        $shipping->delete();

        return redirect()->route('shippings.index')
            ->with('success', 'Shipping deleted successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Url;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;

class UrlController extends Controller
{
    public function index()
    {
        $urls = Url::with(['category', 'brand', 'product'])->paginate(10);
        return view('admin.urls.index', compact('urls'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        $products = Product::all();
        return view('admin.urls.create', compact('categories', 'brands', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'link' => 'required|url',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'product_id' => 'nullable|exists:products,id',
        ], [
            'name.required' => 'The URL name field is required.',
            'name.max' => 'The URL name may not be greater than 255 characters.',
            'link.required' => 'The URL link field is required.',
            'link.url' => 'The URL link format is invalid.',
            'category_id.exists' => 'The selected category does not exist.',
            'brand_id.exists' => 'The selected brand does not exist.',
            'product_id.exists' => 'The selected product does not exist.',
        ]);

        // Ensure only one relation is set
        $relationsSet = 0;
        if ($request->filled('category_id')) $relationsSet++;
        if ($request->filled('brand_id')) $relationsSet++;
        if ($request->filled('product_id')) $relationsSet++;

        if ($relationsSet > 1) {
            return back()->withErrors(['error' => 'You can only link to one entity (category, brand, or product) at a time.'])->withInput();
        }

        Url::create($validated);

        return redirect()->route('urls.index')->with('success', 'URL created successfully.');
    }

    public function show(Url $url)
    {
        $url->load(['category', 'brand', 'product']);
        return view('admin.urls.show', compact('url'));
    }

    public function edit(Url $url)
    {
        $categories = Category::all();
        $brands = Brand::all();
        $products = Product::all();
        $url->load(['category', 'brand', 'product']);
        return view('admin.urls.edit', compact('url', 'categories', 'brands', 'products'));
    }

    public function update(Request $request, Url $url)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'link' => 'required|url',
            'category_id' => 'nullable|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'product_id' => 'nullable|exists:products,id',
        ], [
            'name.required' => 'The URL name field is required.',
            'name.max' => 'The URL name may not be greater than 255 characters.',
            'link.required' => 'The URL link field is required.',
            'link.url' => 'The URL link format is invalid.',
            'category_id.exists' => 'The selected category does not exist.',
            'brand_id.exists' => 'The selected brand does not exist.',
            'product_id.exists' => 'The selected product does not exist.',
        ]);

        // Ensure only one relation is set
        $relationsSet = 0;
        if ($request->filled('category_id')) $relationsSet++;
        if ($request->filled('brand_id')) $relationsSet++;
        if ($request->filled('product_id')) $relationsSet++;

        if ($relationsSet > 1) {
            return back()->withErrors(['error' => 'You can only link to one entity (category, brand, or product) at a time.'])->withInput();
        }

        $url->update($validated);

        return redirect()->route('urls.index')->with('success', 'URL updated successfully.');
    }

    public function destroy(Url $url)
    {
        $url->delete();
        return redirect()->route('urls.index')->with('success', 'URL deleted successfully.');
    }
},)ဒီ Laravel project ရဲ့ routes, controllers, models, migrations, middleware, config files, view blade တွေကို ကြည့်ပြီး
Online ပစ္စည်းအရောင်းဆိုင်  တခုမှာသုံးပြီး  categories, brands, products, product_attributes, 
product_images, related_products, shippings, urls တွေကို  Eletronic, Clothing, Home & Kitchen, Book, Sports, Furniture  တွေရောင်းမယ်ဆိုရင် Input Dataတွေကို တခုချင်းစီးကို တဆင့်ချင်းစီ တဆင့်ပြီးတဆင့် ထည့်ပေးပါ။ အဓိကရောင်းတာက  eg- Electronic ဆိုရင် Phones, Laptop,etc... and etc..