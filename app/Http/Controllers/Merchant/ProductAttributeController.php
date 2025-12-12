<?php

namespace App\Http\Controllers\Merchant;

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
            'value' => 'required|string|max:255', // Changed from description to value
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
            'value' => 'required|string|max:255', // Changed from description to value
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
}