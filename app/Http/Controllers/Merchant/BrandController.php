<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
   public function index()
    {
        $brands = Brand::with('parent', 'children', 'products')
                ->latest()
                ->paginate(5);
        return view('merchant.brands.index', compact('brands'));
    }

    public function create()
    {
        $parent_brands = Brand::whereNull('parent_id')->get();
        return view('merchant.brands.create', compact('parent_brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Brand store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:brands,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:brands,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('brands', 'storage_uploads');
            }

            // Create the brand
            Brand::create($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand created successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating brand: ' . $e->getMessage());
        }
    }

    public function show(Brand $brand)
    {
        $brand->load('parent', 'children', 'products');
        return view('merchant.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $parent_brands = Brand::whereNull('parent_id')
            ->where('id', '!=', $brand->id)
            ->get();
        return view('merchant.brands.edit', compact('brand', 'parent_brands'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($brand) {
                    if ($value) {
                        if ($value == $brand->id) {
                            $fail('A brand cannot be its own parent.');
                            return;
                        }
                        
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $brand->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant brand as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

       try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id, $brand->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($brand->image) {
                    Storage::disk('storage_uploads')->delete($brand->image);
                }
                $data['image'] = $request->file('image')->store('brands', 'storage_uploads');
            }

            $brand->update($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating brand: ' . $e->getMessage());
        }
    }

    public function destroy(Brand $brand)
    {
        try {
            // Check if brand has children
            if ($brand->children()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->children()->count() . ' sub-brand(s). Please delete sub-brands first.');
            }

            // Check if brand has products
            if ($brand->products()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($brand->image) {
                Storage::disk('storage_uploads')->delete($brand->image);
            }

            $brand->delete();

            return redirect()->route('brands.index')
                ->with('success', 'Brand deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand deletion error: ' . $e->getMessage());
            return redirect()->route('brands.index')
                ->with('error', 'Error deleting brand: ' . $e->getMessage());
        }
    }


    /**
     * Handle brand URL generation and validation
     */
   private function handleBrandUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomUrl($url, $parentId);
    }

    private function generateUniqueUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/brand/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Brand::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Brand::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/brand/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/brand/';
        
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        return $baseUrl . $this->slugify($url);
    }

    /**
     * Slugify text for URLs
     */
    private function slugify($text)
    {
        return Str::slug($text);
    }
    
}