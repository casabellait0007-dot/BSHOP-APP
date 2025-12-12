<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SocialAuthController;

// ==================== AUTH CONTROLLERS ====================
// Main Auth (Buyer/Shopper)
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;

// Buyer Auth
use App\Http\Controllers\Buyer\Auth\BuyerAuthController;
use App\Http\Controllers\Buyer\Auth\BuyerEmailVerificationPromptController;
use App\Http\Controllers\Buyer\Auth\BuyerPasswordResetLinkController;
use App\Http\Controllers\Buyer\Auth\BuyerNewPasswordController;
use App\Http\Controllers\Buyer\Auth\BuyerConfirmablePasswordController;
use App\Http\Controllers\Buyer\Auth\BuyerEmailVerificationNotificationController;
use App\Http\Controllers\Buyer\Auth\BuyerVerifyEmailController;

// Admin Auth
use App\Http\Controllers\Admin\Auth\AdminAuthController;
use App\Http\Controllers\Admin\Auth\AdminEmailVerificationPromptController;
use App\Http\Controllers\Admin\Auth\AdminPasswordResetLinkController;
use App\Http\Controllers\Admin\Auth\AdminNewPasswordController;
use App\Http\Controllers\Admin\Auth\AdminConfirmablePasswordController;
use App\Http\Controllers\Admin\Auth\AdminEmailVerificationNotificationController;
use App\Http\Controllers\Admin\Auth\AdminVerifyEmailController;

// Merchant Auth
use App\Http\Controllers\Merchant\Auth\MerchantAuthController;
use App\Http\Controllers\Merchant\Auth\MerchantEmailVerificationPromptController;
use App\Http\Controllers\Merchant\Auth\MerchantPasswordResetLinkController;
use App\Http\Controllers\Merchant\Auth\MerchantNewPasswordController;
use App\Http\Controllers\Merchant\Auth\MerchantConfirmablePasswordController;
use App\Http\Controllers\Merchant\Auth\MerchantEmailVerificationNotificationController;
use App\Http\Controllers\Merchant\Auth\MerchantVerifyEmailController;
use App\Http\Controllers\Merchant\Auth\MerchantForgotPasswordController;
use App\Http\Controllers\Merchant\Auth\MerchantResetPasswordController;

// ==================== BUYER CONTROLLERS ====================
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\ProfileController as BuyerProfileController;
use App\Http\Controllers\Buyer\CartController as BuyerCartController;
use App\Http\Controllers\Buyer\ProductController as BuyerProductController;
use App\Http\Controllers\Buyer\ShopController as BuyerShopController;

// ==================== MERCHANT CONTROLLERS ====================
use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\ProductController as MerchantProductController;
use App\Http\Controllers\Merchant\CategoryController as MerchantCategoryController;
use App\Http\Controllers\Merchant\BrandController as MerchantBrandController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;

// ==================== ADMIN CONTROLLERS ====================
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\PermissionController as AdminPermissionController;
use App\Http\Controllers\Admin\MerchantController as AdminMerchantController;
use App\Http\Controllers\Admin\BuyerController as AdminBuyerController;
use App\Http\Controllers\Admin\SellerController as AdminSellerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/404', [HomeController::class, 'err'])->name('err_404');

// Social Authentication Routes
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
Route::get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback']);

// Public Shop Routes (accessible to all)
Route::get('/shop', [BuyerShopController::class, 'index'])->name('shop.index');
Route::post('/shop/filter', [BuyerShopController::class, 'filterProducts'])->name('shop.filter');
Route::get('/products', [BuyerProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [BuyerProductController::class, 'show'])->name('products.show');
Route::get('/products/category/{category:slug}', [BuyerProductController::class, 'byCategory'])->name('products.byCategory');

// ==================== BUYER (SHOPPER) ROUTES ====================
Route::prefix('buyer')->group(function () {
    // Buyer Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('register', [BuyerAuthController::class, 'showRegistrationForm'])->name('buyer.register');
        Route::post('register', [BuyerAuthController::class, 'register']);
        Route::get('login', [BuyerAuthController::class, 'showLoginForm'])->name('buyer.login');
        Route::post('login', [BuyerAuthController::class, 'login']);
        
        // Password Reset
        Route::get('forgot-password', [BuyerPasswordResetLinkController::class, 'create'])->name('buyer.password.request');
        Route::post('forgot-password', [BuyerPasswordResetLinkController::class, 'store'])->name('buyer.password.email');
        Route::get('reset-password/{token}', [BuyerNewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [BuyerNewPasswordController::class, 'store'])->name('buyer.password.store');
    });

    // Success Page
    Route::get('success', [BuyerAuthController::class, 'success'])->name('buyer.success');

    // Email Verification Check Route
    Route::get('email-verification-check', [BuyerAuthController::class, 'checkEmailVerification'])
        ->name('buyer.verification.check');
        
    // Update Email Route
    Route::post('update-email', [BuyerAuthController::class, 'updateEmail'])
        ->name('buyer.verification.update-email');

    // Email Verification Routes
    Route::middleware(['auth'])->group(function () {
        // Email verification notice
        Route::get('verify-email', [BuyerEmailVerificationPromptController::class, '__invoke'])
            ->name('buyer.verification.notice');
            
        // Resend verification email
        Route::post('email/verification-notification', [BuyerEmailVerificationNotificationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('buyer.verification.send');
    });

    // Public verification route
    Route::get('verify-email/{id}/{hash}', [BuyerVerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('buyer.verification.verify');

    // Logout route
    Route::post('logout', [BuyerAuthController::class, 'logout'])->name('buyer.logout');

    // Password Confirmation
    Route::get('confirm-password', [BuyerConfirmablePasswordController::class, 'show'])->name('buyer.password.confirm');
    Route::post('confirm-password', [BuyerConfirmablePasswordController::class, 'store']);

    // Protected Buyer Routes (Verified Users Only)
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');
        Route::get('profile', [BuyerProfileController::class, 'edit'])->name('buyer.profile.edit');
        Route::patch('profile', [BuyerProfileController::class, 'update'])->name('buyer.profile.update');
        
        // Buyer Cart Routes
        Route::prefix('cart')->name('buyer.cart.')->group(function () {
            Route::get('/', [BuyerCartController::class, 'index'])->name('index');
            Route::post('/add/{product}', [BuyerCartController::class, 'add'])->name('add');
            Route::post('/update/{product}', [BuyerCartController::class, 'update'])->name('update');
            Route::post('/remove/{product}', [BuyerCartController::class, 'remove'])->name('remove');
            Route::post('/clear', [BuyerCartController::class, 'clear'])->name('clear');
            Route::get('/summary', [BuyerCartController::class, 'getCartSummary'])->name('summary');
        });
    });
});

// ==================== MERCHANT (SELLER) ROUTES ==================== 
Route::prefix('merchant')->group(function () {
    // Merchant Auth Routes
    Route::middleware('guest:merchant')->group(function () {
        // Step 1 Registration
        Route::get('register', [MerchantAuthController::class, 'showRegistrationForm'])->name('merchant.register');
        Route::post('register', [MerchantAuthController::class, 'registerStep1'])->name('merchant.register.step1');
        
        // Step 2 Registration
        Route::get('register/step2', [MerchantAuthController::class, 'showRegistrationStep2'])->name('merchant.register.step2');
        Route::post('register/step2', [MerchantAuthController::class, 'registerStep2'])->name('merchant.register.step2.submit');
        
        Route::get('login', [MerchantAuthController::class, 'showLoginForm'])->name('merchant.login');
        Route::post('login', [MerchantAuthController::class, 'login']);
        
        // Password Reset
        Route::get('forgot-password', [MerchantForgotPasswordController::class, 'create'])->name('merchant.password.request');
        Route::post('forgot-password', [MerchantForgotPasswordController::class, 'store'])->name('merchant.password.email');
        Route::get('reset-password/{token}', [MerchantResetPasswordController::class, 'create'])->name('merchant.password.reset');
        Route::post('reset-password', [MerchantResetPasswordController::class, 'store'])->name('merchant.password.store');
    });

    // Review Page
    Route::get('review', [MerchantAuthController::class, 'review'])->name('merchant.review');

    // Email Verification Route
    Route::get('verify-email/{id}/{hash}', [MerchantVerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('merchant.verification.verify');

    // Email Verification Routes (requires auth)
    Route::middleware(['auth:merchant'])->group(function () {
        // Email verification notice
        Route::get('verify-email', [MerchantEmailVerificationPromptController::class, '__invoke'])
            ->name('merchant.verification.notice');
            
        // Resend verification email
        Route::post('email/verification-notification', [MerchantEmailVerificationNotificationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('merchant.verification.send');

        // Check verification status
        Route::get('email-verification-check', [MerchantAuthController::class, 'checkEmailVerification'])
            ->name('merchant.verification.check');
            
        // Update email
        Route::post('update-email', [MerchantAuthController::class, 'updateEmail'])
            ->name('merchant.verification.update-email');

        // Password Confirmation
        Route::get('confirm-password', [MerchantConfirmablePasswordController::class, 'show'])->name('merchant.password.confirm');
        Route::post('confirm-password', [MerchantConfirmablePasswordController::class, 'store']);
        
        // Logout route
        Route::post('logout', [MerchantAuthController::class, 'logout'])->name('merchant.logout');
    });

    // Protected Merchant Routes - Only approved and verified merchants can access
    Route::middleware(['auth:merchant', 'merchant', 'verified'])->group(function () {
        Route::get('dashboard', [MerchantDashboardController::class, 'index'])->name('merchant.dashboard');
        Route::get('profile', [MerchantProfileController::class, 'edit'])->name('merchant.profile');
        Route::post('profile', [MerchantProfileController::class, 'update'])->name('merchant.profile.update');
        
        // Product Catalog Management
        Route::prefix('products')->name('merchant.')->group(function () {
            Route::get('/', [MerchantProductController::class, 'index'])->name('products.index');
            Route::get('/create', [MerchantProductController::class, 'create'])->name('products.create');
            Route::post('/', [MerchantProductController::class, 'store'])->name('products.store');
            Route::get('/{product}', [MerchantProductController::class, 'show'])->name('products.show');
            Route::get('/{product}/edit', [MerchantProductController::class, 'edit'])->name('products.edit');
            Route::put('/{product}', [MerchantProductController::class, 'update'])->name('products.update');
            Route::delete('/{product}', [MerchantProductController::class, 'destroy'])->name('products.destroy');
        });

        // Categories Management
        Route::prefix('categories')->name('merchant.')->group(function () {
            Route::get('/', [MerchantCategoryController::class, 'index'])->name('categories.index');
            Route::get('/create', [MerchantCategoryController::class, 'create'])->name('categories.create');
            Route::post('/', [MerchantCategoryController::class, 'store'])->name('categories.store');
            Route::get('/{category}', [MerchantCategoryController::class, 'show'])->name('categories.show');
            Route::get('/{category}/edit', [MerchantCategoryController::class, 'edit'])->name('categories.edit');
            Route::put('/{category}', [MerchantCategoryController::class, 'update'])->name('categories.update');
            Route::delete('/{category}', [MerchantCategoryController::class, 'destroy'])->name('categories.destroy');
        });

        // Brands Management
        Route::prefix('brands')->name('merchant.')->group(function () {
            Route::get('/', [MerchantBrandController::class, 'index'])->name('brands.index');
            Route::get('/create', [MerchantBrandController::class, 'create'])->name('brands.create');
            Route::post('/', [MerchantBrandController::class, 'store'])->name('brands.store');
            Route::get('/{brand}', [MerchantBrandController::class, 'show'])->name('brands.show');
            Route::get('/{brand}/edit', [MerchantBrandController::class, 'edit'])->name('brands.edit');
            Route::put('/{brand}', [MerchantBrandController::class, 'update'])->name('brands.update');
            Route::delete('/{brand}', [MerchantBrandController::class, 'destroy'])->name('brands.destroy');
        });
        
        // Orders
        Route::get('orders', [MerchantOrderController::class, 'index'])->name('merchant.orders.index');
        Route::get('orders/{order}', [MerchantOrderController::class, 'show'])->name('merchant.orders.show');
        Route::post('orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('merchant.orders.updateStatus');
    });
});

// ==================== MAIN (ADMIN) ROUTES ====================
Route::prefix('main')->group(function () {
    // Admin Auth Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('register', [AdminAuthController::class, 'showRegistrationForm'])->name('main.register');
        Route::post('register', [AdminAuthController::class, 'register']);
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('main.login');
        Route::post('login', [AdminAuthController::class, 'login']);

        // Password Reset
        Route::get('forgot-password', [AdminPasswordResetLinkController::class, 'create'])->name('main.password.request');
        Route::post('forgot-password', [AdminPasswordResetLinkController::class, 'store'])->name('main.password.email');
        Route::get('reset-password/{token}', [AdminNewPasswordController::class, 'create'])->name('main.password.reset');
        Route::post('reset-password', [AdminNewPasswordController::class, 'store'])->name('main.password.store');
    });

    // Success Page
    Route::get('success', [AdminAuthController::class, 'success'])->name('main.success');

    // Email verification handler
    Route::get('verify-email/{id}/{hash}', [AdminVerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('main.verification.verify');
    
    // Email Verification Routes
    Route::middleware(['auth:admin'])->group(function () {
        // Email verification notice
        Route::get('verify-email', [AdminEmailVerificationPromptController::class, '__invoke'])
            ->name('main.verification.notice');
            
        // Resend verification email
        Route::post('email/verification-notification', [AdminEmailVerificationNotificationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('main.verification.send');

        // Check verification status
        Route::get('email-verification-check', [AdminAuthController::class, 'checkEmailVerification'])
            ->name('main.verification.check');
            
        // Update email
        Route::post('update-email', [AdminAuthController::class, 'updateEmail'])
            ->name('main.verification.update-email');

        // Password Confirmation
        Route::get('confirm-password', [AdminConfirmablePasswordController::class, 'show'])->name('main.password.confirm');
        Route::post('confirm-password', [AdminConfirmablePasswordController::class, 'store']);
    });

    // Logout route (accessible to both guest and auth)
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('main.logout');

    // Protected Admin Routes
    Route::middleware(['auth:admin', 'verified'])->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('main.dashboard');
        
        // User Management
        Route::prefix('users')->name('main.users.')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::get('/create', [AdminUserController::class, 'create'])->name('create');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::get('/{user}', [AdminUserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [AdminUserController::class, 'update'])->name('update');
            Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
            
            // ✅ FIXED: Add this line for toggle-status route
            Route::post('/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('toggle-status');
        });
        
        // Role & Permission Management
        Route::prefix('roles')->name('main.roles.')->group(function () {
            Route::get('/', [AdminRoleController::class, 'index'])->name('index');
            Route::get('/create', [AdminRoleController::class, 'create'])->name('create');
            Route::post('/', [AdminRoleController::class, 'store'])->name('store');
            Route::get('/{role}/edit', [AdminRoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [AdminRoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [AdminRoleController::class, 'destroy'])->name('destroy');
            Route::get('/{role}/give-permissions', [AdminRoleController::class, 'addPermissionToRole'])->name('give-permissions');
            Route::put('/{role}/give-permissions', [AdminRoleController::class, 'givePermissionToRole'])->name('give-permissions-to-role');
        });
        
        Route::prefix('permissions')->name('main.permissions.')->group(function () {
            Route::get('/', [AdminPermissionController::class, 'index'])->name('index');
            Route::get('/create', [AdminPermissionController::class, 'create'])->name('create');
            Route::post('/', [AdminPermissionController::class, 'store'])->name('store');
            Route::get('/{permission}/edit', [AdminPermissionController::class, 'edit'])->name('edit');
            Route::put('/{permission}', [AdminPermissionController::class, 'update'])->name('update');
            Route::delete('/{permission}', [AdminPermissionController::class, 'destroy'])->name('destroy');
        });
        
        // Merchants Management
        Route::prefix('merchants')->name('main.merchants.')->group(function () {
            Route::get('/', [AdminMerchantController::class, 'index'])->name('index');
            Route::get('/create', [AdminMerchantController::class, 'create'])->name('create');
            Route::post('/', [AdminMerchantController::class, 'store'])->name('store');
            Route::get('/{merchant}', [AdminMerchantController::class, 'show'])->name('show');
            Route::get('/{merchant}/edit', [AdminMerchantController::class, 'edit'])->name('edit');
            Route::put('/{merchant}', [AdminMerchantController::class, 'update'])->name('update');
            Route::delete('/{merchant}', [AdminMerchantController::class, 'destroy'])->name('destroy');
            Route::post('/{merchant}/status', [AdminMerchantController::class, 'updateStatus'])->name('status');
            Route::post('/{merchant}/toggle-featured', [AdminMerchantController::class, 'toggleFeatured'])->name('toggle-featured');
        });
        
        // Buyers Management
        Route::prefix('buyers')->name('main.buyers.')->group(function () {
            Route::get('/', [AdminBuyerController::class, 'index'])->name('index');
            Route::get('/create', [AdminBuyerController::class, 'create'])->name('create');
            Route::post('/', [AdminBuyerController::class, 'store'])->name('store');
            Route::get('/{buyer}', [AdminBuyerController::class, 'show'])->name('show');
            Route::get('/{buyer}/edit', [AdminBuyerController::class, 'edit'])->name('edit');
            Route::put('/{buyer}', [AdminBuyerController::class, 'update'])->name('update');
            Route::delete('/{buyer}', [AdminBuyerController::class, 'destroy'])->name('destroy');
            Route::post('/{buyer}/toggle-status', [AdminBuyerController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/{buyer}/verify-email', [AdminBuyerController::class, 'verifyEmail'])->name('verify-email');
        });

        // Sellers Management
        Route::prefix('sellers')->name('main.sellers.')->group(function () {
            Route::get('/', [AdminSellerController::class, 'index'])->name('index');
            Route::get('/create', [AdminSellerController::class, 'create'])->name('create');
            Route::post('/', [AdminSellerController::class, 'store'])->name('store');
            Route::get('/{seller}', [AdminSellerController::class, 'show'])->name('show');
            Route::get('/{seller}/edit', [AdminSellerController::class, 'edit'])->name('edit');
            Route::put('/{seller}', [AdminSellerController::class, 'update'])->name('update');
            Route::delete('/{seller}', [AdminSellerController::class, 'destroy'])->name('destroy');
        });

        // Product Management
        Route::prefix('products')->name('main.products.')->group(function () {
            Route::get('/', [AdminProductController::class, 'index'])->name('index');
            Route::get('/create', [AdminProductController::class, 'create'])->name('create');
            Route::post('/', [AdminProductController::class, 'store'])->name('store');
            Route::get('/{product}', [AdminProductController::class, 'show'])->name('show');
            Route::get('/{product}/edit', [AdminProductController::class, 'edit'])->name('edit');
            Route::put('/{product}', [AdminProductController::class, 'update'])->name('update');
            Route::delete('/{product}', [AdminProductController::class, 'destroy'])->name('destroy');
        });
        
        // Categories Management
        Route::prefix('categories')->name('main.categories.')->group(function () {
            Route::get('/', [AdminCategoryController::class, 'index'])->name('index');
            Route::get('/create', [AdminCategoryController::class, 'create'])->name('create');
            Route::post('/', [AdminCategoryController::class, 'store'])->name('store');
            Route::get('/{category}', [AdminCategoryController::class, 'show'])->name('show');
            Route::get('/{category}/edit', [AdminCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [AdminCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [AdminCategoryController::class, 'destroy'])->name('destroy');
        });
        
        // Brands Management
        Route::prefix('brands')->name('main.brands.')->group(function () {
            Route::get('/', [AdminBrandController::class, 'index'])->name('index');
            Route::get('/create', [AdminBrandController::class, 'create'])->name('create');
            Route::post('/', [AdminBrandController::class, 'store'])->name('store');
            Route::get('/{brand}', [AdminBrandController::class, 'show'])->name('show');
            Route::get('/{brand}/edit', [AdminBrandController::class, 'edit'])->name('edit');
            Route::put('/{brand}', [AdminBrandController::class, 'update'])->name('update');
            Route::delete('/{brand}', [AdminBrandController::class, 'destroy'])->name('destroy');
        });
    });
});