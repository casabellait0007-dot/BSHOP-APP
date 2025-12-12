<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\ProductAttribute;
use App\Models\RelatedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['categories', 'brands', 'images'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        return view('merchant.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $brands = Brand::with('children')->whereNull('parent_id')->get();
        $allProducts = Product::all();
        return view('merchant.products.create', compact('categories', 'brands', 'allProducts'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'product_code' => 'required|unique:products',
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'weight_unit' => 'nullable|in:kg,g,lb,oz',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
            'brand_ids' => 'required|array|min:1',
            'brand_ids.*' => 'exists:brands,id',
            'related_products' => 'nullable|array',
            'related_products.*' => 'exists:products,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'product_attributes' => 'nullable|array', // Changed from 'attributes'
            'product_attributes.*.name' => 'sometimes|required_with:product_attributes.*.value|string|max:255',
            'product_attributes.*.value' => 'sometimes|required_with:product_attributes.*.name|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $product = Product::create([
                'name' => $request->name,
                'description' => $request->description,
                'stock' => $request->stock,
                'product_code' => $request->product_code,
                'regular_price' => $request->regular_price,
                'sale_price' => $request->sale_price,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'width' => $request->width,
                'height' => $request->height,
                'length' => $request->length,
            ]);

             // Attach categories and brands
            $product->categories()->attach($request->category_ids);
            $product->brands()->attach($request->brand_ids);

            // Handle product attributes
            if ($request->has('product_attributes') && is_array($request->product_attributes)) {
                foreach ($request->product_attributes as $attribute) {
                    $name = trim($attribute['name'] ?? '');
                    $value = trim($attribute['value'] ?? '');
                    
                    if (!empty($name) && !empty($value)) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'name' => $name,
                            'value' => $value
                        ]);
                    }
                }
            }

            // Handle images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('product_images', 'storage_uploads');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $path
                    ]);
                }
            }

            // Handle related products
            if ($request->has('related_products')) {
                foreach ($request->related_products as $relatedProductId) {
                    RelatedProduct::create([
                        'product_id' => $product->id,
                        'related_product_id' => $relatedProductId,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Product created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error creating product: ' . $e->getMessage())
                ->withInput();
        }
    }



    public function show(Product $product)
    {
        $product->load(['categories', 'brands', 'images', 'attributes', 'relatedProducts.relatedProduct']);
        return view('merchant.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::with('children')->whereNull('parent_id')->get();
        $brands = Brand::with('children')->whereNull('parent_id')->get();
        $allProducts = Product::where('id', '!=', $product->id)->get();
        $product->load(['images', 'attributes', 'relatedProducts', 'categories', 'brands']);
        
        return view('merchant.products.edit', compact('product', 'categories', 'brands', 'allProducts'));
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'product_code' => 'required|unique:products,product_code,' . $product->id,
            'regular_price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'weight_unit' => 'nullable|in:kg,g,lb,oz',
            'width' => 'nullable|numeric|min:0',
            'height' => 'nullable|numeric|min:0',
            'length' => 'nullable|numeric|min:0',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
            'brand_ids' => 'required|array|min:1',
            'brand_ids.*' => 'exists:brands,id',
            'related_products' => 'nullable|array',
            'related_products.*' => 'exists:products,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'product_attributes' => 'nullable|array', // Changed from 'attributes'
            'product_attributes.*.name' => 'sometimes|required_with:product_attributes.*.value|string|max:255',
            'product_attributes.*.value' => 'sometimes|required_with:product_attributes.*.name|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'stock' => $request->stock,
                'product_code' => $request->product_code,
                'regular_price' => $request->regular_price,
                'sale_price' => $request->sale_price,
                'weight' => $request->weight,
                'weight_unit' => $request->weight_unit,
                'width' => $request->width,
                'height' => $request->height,
                'length' => $request->length,
            ]);

            // Sync categories and brands
            $product->categories()->sync($request->category_ids);
            $product->brands()->sync($request->brand_ids);

            // Handle product attributes
            $product->attributes()->delete();
            
            if ($request->has('product_attributes') && is_array($request->product_attributes)) {
                foreach ($request->product_attributes as $attribute) {
                    $name = trim($attribute['name'] ?? '');
                    $value = trim($attribute['value'] ?? '');
                    
                    if (!empty($name) && !empty($value)) {
                        ProductAttribute::create([
                            'product_id' => $product->id,
                            'name' => $name,
                            'value' => $value
                        ]);
                    }
                }
            }

            // Handle image deletion
            if ($request->has('delete_images')) {
                $imagesToDelete = ProductImage::where('product_id', $product->id)
                    ->whereIn('id', $request->delete_images)
                    ->get();
                
                foreach ($imagesToDelete as $image) {
                    Storage::disk('storage_uploads')->delete($image->image_url);
                    $image->delete();
                }
            }

            // Handle new images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $path = $image->store('product_images', 'storage_uploads');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $path
                    ]);
                }
            }

            // Handle related products
            $product->relatedProducts()->delete();
            if ($request->has('related_products')) {
                foreach ($request->related_products as $relatedProductId) {
                    RelatedProduct::create([
                        'product_id' => $product->id,
                        'related_product_id' => $relatedProductId,
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('products.index')
                ->with('success', 'Product updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Error updating product: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            // Delete images from storage
            foreach ($product->images as $image) {
                if (Storage::disk('storage_uploads')->exists($image->image_url)) {
                    Storage::disk('storage_uploads')->delete($image->image_url);
                }
            }
            
            // Delete related records
            $product->images()->delete();
            $product->attributes()->delete();
            $product->relatedProducts()->delete();
            
            // Detach categories and brands
            $product->categories()->detach();
            $product->brands()->detach();
            
            // Delete the product
            $product->delete();
        });

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

}