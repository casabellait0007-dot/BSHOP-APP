<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\RelatedProduct;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class RelatedProductController extends Controller
{
    public function index()
    {
        $relatedProducts = RelatedProduct::with(['product', 'relatedProduct', 'category'])->paginate(10);
        return view('merchant.related_products.index', compact('relatedProducts'));
    }

    public function create()
    {
        $products = Product::all();
        $categories = Category::whereNull('parent_id')->get(); // Only main categories (no parent)
        return view('merchant.related_products.create', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'related_product_id' => 'required|exists:products,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Check if relation already exists
        $existing = RelatedProduct::where('product_id', $request->product_id)
            ->where('related_product_id', $request->related_product_id)
            ->exists();

        if ($existing) {
            return redirect()->back()->with('error', 'This related product combination already exists.')->withInput();
        }

        RelatedProduct::create($request->all());

        return redirect()->route('related_products.index')
            ->with('success', 'Related Product created successfully.');
    }

    public function show(RelatedProduct $relatedProduct)
    {
        $relatedProduct->load(['product', 'relatedProduct', 'category']);
        return view('admin.related_products.show', compact('relatedProduct'));
    }

    public function edit(RelatedProduct $relatedProduct)
    {
        $products = Product::all();
        $categories = Category::whereNull('parent_id')->get(); // Only main categories
        return view('admin.related_products.edit', compact('relatedProduct', 'products', 'categories'));
    }

    public function update(Request $request, RelatedProduct $relatedProduct)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'related_product_id' => 'required|exists:products,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Check if relation already exists (excluding current record)
        $existing = RelatedProduct::where('product_id', $request->product_id)
            ->where('related_product_id', $request->related_product_id)
            ->where('id', '!=', $relatedProduct->id)
            ->exists();

        if ($existing) {
            return redirect()->back()->with('error', 'This related product combination already exists.')->withInput();
        }

        $relatedProduct->update($request->all());

        return redirect()->route('related_products.index')
            ->with('success', 'Related Product updated successfully.');
    }

    public function destroy(RelatedProduct $relatedProduct)
    {
        $relatedProduct->delete();

        return redirect()->route('related_products.index')
            ->with('success', 'Related Product deleted successfully.');
    }
}