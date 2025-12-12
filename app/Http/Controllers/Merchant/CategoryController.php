<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'children')
                        ->latest()  // နောက်ဆုံး create တာကို အပေါ်ဆုံးမှာ ပြဖို့
                        ->paginate(5);
        return view('merchant.categories.index', compact('categories'));
    }

    public function create()
    {
        $parent_categories = Category::whereNull('parent_id')->get();
        return view('merchant.categories.create', compact('parent_categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Category store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:categories,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('categories', 'storage_uploads');
            }

            // Create the category
            Category::create($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully.');

        } catch (\Exception $e) {
            \Log::error('Category creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating category: ' . $e->getMessage());
        }
    }

    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        return view('merchant.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $parent_categories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        return view('merchant.categories.edit', compact('category', 'parent_categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if ($value) {
                        if ($value == $category->id) {
                            $fail('A category cannot be its own parent.');
                            return;
                        }
                        
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $category->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant category as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id, $category->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image) {
                    Storage::disk('storage_uploads')->delete($category->image);
                }
                $data['image'] = $request->file('image')->store('categories', 'storage_uploads');
            }

            $category->update($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Category update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }


     public function destroy(Category $category)
    {
        try {
            // Check if category has children
            if ($category->children()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->children()->count() . ' sub-category(s). Please delete sub-categories first.');
            }

            // Check if category has products
            if ($category->products()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($category->image) {
                Storage::disk('storage_uploads')->delete($category->image);
            }

            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Category deletion error: ' . $e->getMessage());
            return redirect()->route('categories.index')
                ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    /**
     * Handle category URL generation and validation
     */
    private function handleCategoryUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueCategoryUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomCategoryUrl($url, $parentId);
    }

    private function generateUniqueCategoryUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/category/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Category::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Category::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomCategoryUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/category/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/category/';
        
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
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