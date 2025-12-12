<?php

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
}