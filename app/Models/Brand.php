<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brands';
    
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

    protected $appends = ['is_main_brand'];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Brand::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Brand::class, 'parent_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'brand_product');
    }

    // Accessors & Mutators
    public function getIsMainBrandAttribute()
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

        static::saving(function ($brand) {
            if (empty($brand->url)) {
                $brand->url = $brand->generateAutoUrl();
            }
        });

        static::deleting(function ($brand) {
            if ($brand->children()->count() > 0) {
                throw new \Exception('Cannot delete brand with sub-brands.');
            }
            
            if ($brand->products()->count() > 0) {
                throw new \Exception('Cannot delete brand with associated products.');
            }

            if ($brand->image) {
                \Storage::disk('storage_uploads')->delete($brand->image);
            }
        });
    }

    // Generate automatic URL for brand
    public function generateAutoUrl()
    {
        $baseUrl = 'https://bshop.com/brand/';
        
        if ($this->parent_id) {
            $parentBrand = Brand::find($this->parent_id);
            if ($parentBrand) {
                $baseUrl .= Str::slug($parentBrand->name) . '/';
            }
        }
        
        $slug = Str::slug($this->name);
        $url = $baseUrl . $slug;
        
        $counter = 1;
        $originalUrl = $url;
        
        while (Brand::where('url', $url)->where('id', '!=', $this->id)->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
        }
        
        return $url;
    }
}