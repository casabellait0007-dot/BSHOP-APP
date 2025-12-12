<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['categories', 'brands', 'images', 'attributes'])
            ->where('stock', '>', 0)
            ->where('status', 'active');

        // Apply filters from URL
        if ($request->has('category_id') && $request->category_id) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        
        if ($request->has('brand_id') && $request->brand_id) {
            $query->whereHas('brands', function($q) use ($request) {
                $q->where('brands.id', $request->brand_id);
            });
        }
        
        if ($request->has('attribute_name') && $request->has('attribute_value')) {
            $query->whereHas('attributes', function($q) use ($request) {
                $q->where('name', $request->attribute_name)
                  ->where('value', $request->attribute_value);
            });
        }

        // Sort products
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('regular_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('regular_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(8);
        
        // Get categories and brands for filters
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with(['children' => function($query) {
                $query->where('status', 'active');
            }])
            ->get();
            
        $brands = Brand::whereNull('parent_id')
            ->where('status', 'active')
            ->with(['children' => function($query) {
                $query->where('status', 'active');
            }])
            ->get();
        
        $attributes = ProductAttribute::select('name', 'value')
            ->distinct()
            ->get()
            ->groupBy('name');
        
        return view('home.shop.index', compact('products', 'categories', 'brands', 'attributes'));
    }
    
    public function filterProducts(Request $request)
    {
        $query = Product::with(['categories', 'brands', 'images', 'attributes'])
            ->where('stock', '>', 0)
            ->where('status', 'active');

        if ($request->category_id) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        
        if ($request->brand_id) {
            $query->whereHas('brands', function($q) use ($request) {
                $q->where('brands.id', $request->brand_id);
            });
        }
        
        if ($request->attribute_name && $request->attribute_value) {
            $query->whereHas('attributes', function($q) use ($request) {
                $q->where('name', $request->attribute_name)
                  ->where('value', $request->attribute_value);
            });
        }

        // Sort products
        if ($request->sort) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('regular_price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('regular_price', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        
        $productsHtml = view('home.shop.products-grid', compact('products'))->render();
        $paginationHtml = view('home.shop.pagination', compact('products'))->render();
        
        return response()->json([
            'success' => true,
            'products_html' => $productsHtml,
            'pagination' => $paginationHtml,
            'total' => $products->total()
        ]);
    }
}