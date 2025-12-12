<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['vendor', 'category'])
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Category filter
        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Price range filter
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Vendor filter
        if ($request->has('vendor') && $request->vendor) {
            $query->whereHas('vendor', function($q) use ($request) {
                $q->where('shop_slug', $request->vendor);
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('buyer.products.index', compact('products', 'categories', 'vendors'));
    }

    public function show(Product $product)
    {
        // Ensure product is active and approved
        if ($product->status !== 'active' || $product->vendor_status !== 'approved') {
            abort(404);
        }

        // Increment view count
        $product->increment('views');

        $relatedProducts = Product::with(['vendor', 'category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('user.products.show', compact('product', 'relatedProducts'));
    }

    public function byCategory(Category $category)
    {
        $products = Product::with(['vendor', 'category'])
            ->where(function($query) use ($category) {
                $query->where('category_id', $category->id)
                      ->orWhereHas('category', function($q) use ($category) {
                          $q->where('parent_id', $category->id);
                      });
            })
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('user.products.index', compact('products', 'categories', 'vendors', 'category'));
    }

    public function byVendor(Vendor $vendor)
    {
        $products = Product::with(['vendor', 'category'])
            ->where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('user.products.index', compact('products', 'categories', 'vendors', 'vendor'));
    }
}