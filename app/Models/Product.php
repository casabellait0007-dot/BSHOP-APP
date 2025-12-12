<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'stock', 'product_code', 
        'regular_price', 'sale_price', 'weight', 'weight_unit',
        'width', 'height', 'length', 'status', 'is_featured',
        'merchant_id', 'vendor_id', 'vendor_status', 'vendor_notes'
    ];

    protected $casts = [
        'regular_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'length' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // Merchant relationship
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    // Categories relationship (many-to-many)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    // Brands relationship (many-to-many)
    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'brand_product');
    }

    // Attributes relationship
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    // Images relationship
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Related products
    public function relatedProducts()
    {
        return $this->belongsToMany(Product::class, 'related_products', 'product_id', 'related_product_id');
    }

    // Get primary image
     public function getPrimaryImageAttribute()
    {
        $firstImage = $this->images->first();
        if ($firstImage) {
            return asset('storage_uploads/' . $firstImage->image_url);
        }
        return '/images/default-product.png';
    }

    // Check if product is on sale
    public function getIsOnSaleAttribute()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->regular_price;
    }

    // Get discount percentage
    public function getDiscountPercentageAttribute()
    {
        if (!$this->is_on_sale) return 0;
        
        return round((($this->regular_price - $this->sale_price) / $this->regular_price) * 100);
    }

    // Scope for merchant products
    public function scopeByMerchant($query, $merchantId)
    {
        return $query->where('merchant_id', $merchantId);
    }
}