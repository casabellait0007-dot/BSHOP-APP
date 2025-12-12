<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // public function index()
    // {
    //     return view('buyer.dashboard.index');
    // }

    /**
     * Display the buyer dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Check if email is verified
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('buyer.verification.notice')
                ->with('warning', 'Please verify your email address first.');
        }

        return view('buyer.template.home', [
            'user' => $user
        ]);
    }

    public function home()
    {
        try {
            // Get featured products
            $featuredProducts = Product::with(['images', 'categories', 'brands'])
                ->where('stock', '>', 0)
                ->where('status', 'active')
                ->orderBy('created_at', 'desc')
                ->take(12)
                ->get()
                ->map(function ($product) {
                    $product->discount_percentage = $product->sale_price && $product->sale_price < $product->regular_price 
                        ? number_format((($product->regular_price - $product->sale_price) / $product->regular_price) * 100, 0)
                        : 0;
                    $product->display_price = $product->sale_price ?: $product->regular_price;
                    return $product;
                });

            // Get trending products
            $trendingProducts = Product::with(['images', 'categories', 'brands'])
                ->where('stock', '>', 0)
                ->where('status', 'active')
                ->inRandomOrder()
                ->take(8)
                ->get()
                ->map(function ($product) {
                    $product->display_price = $product->sale_price ?: $product->regular_price;
                    return $product;
                });

            // Get featured brands
            $brands = Brand::whereNull('parent_id')
                ->where('status', 'active')
                ->withCount(['products' => function ($query) {
                    $query->where('stock', '>', 0)
                          ->where('status', 'active');
                }])
                ->orderBy('products_count', 'desc')
                ->take(12)
                ->get();

            return view('buyer.template.home', compact(
                'featuredProducts', 
                'trendingProducts', 
                'brands'
            ));

        } catch (\Exception $e) {
            \Log::error('HomeController error: ' . $e->getMessage());
            
            return view('buyer.template.home', [
                'featuredProducts' => collect(),
                'trendingProducts' => collect(),
                'brands' => collect()
            ]);
        }
    }
}