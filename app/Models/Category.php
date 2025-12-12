<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    
    protected $fillable = [
        'name', 
        'description', 
        'url', 
        'image', 
        'parent_id',
        'status'
    ];

    protected $attributes = [
        'status' => 'active'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['is_main_category'];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product');
    }

    // Accessors & Mutators
    public function getIsMainCategoryAttribute()
    {
        return is_null($this->parent_id);
    }

     public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        return asset('storage_uploads/' . $this->image);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d M Y');
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at->format('d M Y');
    }

    // Helper methods
    public function getAllDescendants()
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        
        return $descendants;
    }

    public function hasProducts()
    {
        return $this->products()->count() > 0;
    }

    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // Scopes
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSub($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    // Boot method for model events
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if (empty($category->url)) {
                $category->url = $category->generateAutoUrl();
            }
        });

        static::deleting(function ($category) {
            if ($category->children()->count() > 0) {
                throw new \Exception('Cannot delete category with sub-categories.');
            }
            
            if ($category->products()->count() > 0) {
                throw new \Exception('Cannot delete category with associated products.');
            }

            if ($category->image) {
                \Storage::disk('storage_uploads')->delete($category->image);
            }
        });
    }

    // Generate automatic URL for category
    public function generateAutoUrl()
    {
        $baseUrl = 'https://bshop.com/category/';
        
        if ($this->parent_id) {
            $parentCategory = Category::find($this->parent_id);
            if ($parentCategory) {
                $baseUrl .= Str::slug($parentCategory->name) . '/';
            }
        }
        
        $slug = Str::slug($this->name);
        $url = $baseUrl . $slug;
        
        $counter = 1;
        $originalUrl = $url;
        
        while (Category::where('url', $url)->where('id', '!=', $this->id)->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
        }
        
        return $url;
    }
}