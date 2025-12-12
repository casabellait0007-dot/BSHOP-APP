<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\CartService;
use App\Models\Category;
use Exception;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        $this->app->singleton(CartService::class, function ($app) {
            return new CartService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap 5 pagination styles
        Paginator::useBootstrapFive();

        // Share cart data with all views with error handling
        View::composer('*', function ($view) {
            try {
                $cartService = app(CartService::class);
                $cart = $cartService->getCart();
                $view->with('cart', $cart);
            } catch (Exception $e) {
                // Log the error and provide a fallback
                \Log::error('Error sharing cart data: ' . $e->getMessage());
                
                // Create an empty cart object to prevent errors
                $view->with('cart', (object) [
                    'items' => collect(),
                    'total' => 0,
                    'total_items' => 0
                ]);
            }
        });

        // Share popular categories with all views
        View::composer('*', function ($view) {
            try {
                $popularCategories = Category::whereNull('parent_id')
                    ->where('status', 'active')
                    ->withCount(['products' => function ($query) {
                        $query->where('stock', '>', 0)
                              ->where('status', 'active');
                    }])
                    ->orderBy('products_count', 'desc')
                    ->take(8)
                    ->get();
                    
                $view->with('popularCategories', $popularCategories);
            } catch (Exception $e) {
                \Log::error('Error sharing categories: ' . $e->getMessage());
                $view->with('popularCategories', collect());
            }
        });
    }
}