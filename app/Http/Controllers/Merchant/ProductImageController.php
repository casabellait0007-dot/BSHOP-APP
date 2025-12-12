<?php

namespace App\Http\Controllers\Merchant;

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
}