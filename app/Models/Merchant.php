<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage;

class Merchant extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles;
    
    // Status Constants
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';
    const STATUS_SUSPENDED = 'suspended';
    
    // Product Categories
    const CATEGORY_ELECTRONICS = 'electronics';
    const CATEGORY_FASHION = 'fashion';
    const CATEGORY_HOME_AND_LIVING = 'home';
    const CATEGORY_BEAUTY_AND_COSMETICS = 'beauty';
    const CATEGORY_SPORTS_AND_OUTDOORS = 'sports';
    const CATEGORY_TOYS_GAMES = 'toys';
    const CATEGORY_FOOD_BEVERAGES = 'food';
    const CATEGORY_BOOKS_STATIONERY = 'books';
    const CATEGORY_AUTOMOTIVE = 'automotive';
    const CATEGORY_OTHER = 'other';

    const AUDIENCE_MALE = 'male';
    const AUDIENCE_FEMALE = 'female';
    const AUDIENCE_KIDS = 'kids';

    const AGE_UNDER_10 = '<10';
    const AGE_10_20 = '10-20';
    const AGE_20_40 = '20-40';
    const AGE_40_60 = '40-60';
    const AGE_ABOVE_60 = '>60';

    const REVENUE_2500000 = '2500000';
    const REVENUE_5000000 = '5000000';
    const REVENUE_7500000 = '7500000';
    const REVENUE_10000000 = '10000000';
    const REVENUE_ABOVE_10000000 = 'above_10m';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'phone_country_code',
        'nrc',
        'nrc_images',
        'address',
        'age',
        'password',
        'business_name',
        'registration_id',
        'business_owner_name',
        'business_address',
        'business_registration_file',
        'shop_name',
        'shop_slug',
        'shop_description',
        'shop_phone_country_code',
        'shop_phone',
        'shop_email',
        'shop_logo',
        'shop_banner',
        'product_type',
        'product_category',
        'target_audience',
        'target_age',
        'estimated_monthly_revenue',
        'estimated_product_quantity',
        'status',
        'is_featured',
        'admin_notes',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'nrc_images' => 'array',
        'product_category' => 'array',
        'target_audience' => 'array',
        'target_age' => 'array',
        'estimated_monthly_revenue' => 'array',
        'is_featured' => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify(new \App\Notifications\MerchantVerifyEmail);
    }

    // Static methods for getting options
    public static function getProductCategories()
    {
        return [
            self::CATEGORY_ELECTRONICS => 'Electronics',
            self::CATEGORY_FASHION => 'Fashion',
            self::CATEGORY_HOME_AND_LIVING => 'Home & Garden',
            self::CATEGORY_BEAUTY_AND_COSMETICS => 'Beauty & Health',
            self::CATEGORY_SPORTS_AND_OUTDOORS => 'Sports & Outdoors',
            self::CATEGORY_TOYS_GAMES => 'Toys & Games',
            self::CATEGORY_FOOD_BEVERAGES => 'Food & Beverages',
            self::CATEGORY_BOOKS_STATIONERY => 'Books & Stationery',
            self::CATEGORY_AUTOMOTIVE => 'Automotive',
            self::CATEGORY_OTHER => 'Other',
        ];
    }

    public static function getRevenueOptions()
    {
        return [
            self::REVENUE_2500000 => '2,500,000 MMK',
            self::REVENUE_5000000 => '5,000,000 MMK',
            self::REVENUE_7500000 => '7,500,000 MMK',
            self::REVENUE_10000000 => '10,000,000 MMK',
            self::REVENUE_ABOVE_10000000 => 'Above 10,000,000 MMK',
        ];
    }

    public static function getTargetAudienceOptions()
    {
        return [
            self::AUDIENCE_MALE => 'Male',
            self::AUDIENCE_FEMALE => 'Female',
            self::AUDIENCE_KIDS => 'Kids',
        ];
    }

    public static function getTargetAgeOptions()
    {
        return [
            self::AGE_UNDER_10 => 'Under 10',
            self::AGE_10_20 => '10 to 20',
            self::AGE_20_40 => '20 to 40',
            self::AGE_40_60 => '40 to 60',
            self::AGE_ABOVE_60 => 'Above 60',
        ];
    }

    // Accessors for display
    public function getProductCategoryLabelAttribute()
    {
        if (empty($this->product_category)) {
            return 'Not specified';
        }
        
        $categories = self::getProductCategories();
        $labels = [];
        
        foreach ((array)$this->product_category as $category) {
            if (isset($categories[$category])) {
                $labels[] = $categories[$category];
            } else {
                $labels[] = ucfirst($category);
            }
        }
        
        return implode(', ', $labels);
    }

    public function getFormattedMonthlyRevenueAttribute()
    {
        if (empty($this->estimated_monthly_revenue)) {
            return 'Not specified';
        }
        
        $revenues = self::getRevenueOptions();
        $labels = [];
        
        foreach ((array)$this->estimated_monthly_revenue as $revenue) {
            if (isset($revenues[$revenue])) {
                $labels[] = $revenues[$revenue];
            }
        }
        
        return implode(', ', $labels);
    }

    public function getFormattedTargetAudienceAttribute()
    {
        if (empty($this->target_audience)) {
            return 'Not specified';
        }
        
        $audiences = self::getTargetAudienceOptions();
        $labels = [];
        
        foreach ((array)$this->target_audience as $audience) {
            if (isset($audiences[$audience])) {
                $labels[] = $audiences[$audience];
            }
        }
        
        return implode(', ', $labels);
    }

    public function getFormattedTargetAgeAttribute()
    {
        if (empty($this->target_age)) {
            return 'Not specified';
        }
        
        $ages = self::getTargetAgeOptions();
        $labels = [];
        
        foreach ((array)$this->target_age as $age) {
            if (isset($ages[$age])) {
                $labels[] = $ages[$age];
            }
        }
        
        return implode(', ', $labels);
    }

    public function getFormattedProductQuantityAttribute()
    {
        return $this->estimated_product_quantity ? number_format($this->estimated_product_quantity) : 'Not specified';
    }

    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Helper method to get image URLs
    public function getNrcImagesAttribute($value)
    {
        $images = json_decode($value, true) ?? [];
        
        // Convert storage paths to URLs
        return array_map(function($image) {
            if ($image && Storage::disk('storage_uploads')->exists($image)) {
                return asset('storage_uploads/' . $image);
            }
            return $image;
        }, $images);
    }

    public function getNrcImagesUrlsAttribute()
    {
        $images = json_decode($this->attributes['nrc_images'] ?? '[]', true) ?? [];
        $urls = [];
        
        foreach ($images as $image) {
            if ($image && Storage::disk('storage_uploads')->exists($image)) {
                $urls[] = asset('storage_uploads/' . $image);
            }
        }
        
        return $urls;
    }

    public function getShopLogoUrlAttribute()
    {
        if ($this->shop_logo && Storage::disk('storage_uploads')->exists($this->shop_logo)) {
            return asset('storage_uploads/' . $this->shop_logo);
        }
        return null;
    }

    public function getShopBannerUrlAttribute()
    {
        if ($this->shop_banner && Storage::disk('storage_uploads')->exists($this->shop_banner)) {
            return asset('storage_uploads/' . $this->shop_banner);
        }
        return null;
    }

    public function getBusinessRegistrationFileUrlAttribute()
    {
        if ($this->business_registration_file && Storage::disk('storage_uploads')->exists($this->business_registration_file)) {
            return asset('storage_uploads/' . $this->business_registration_file);
        }
        return null;
    }

    // Get products count
    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    // Status update methods
    public function approve()
    {
        $this->status = self::STATUS_APPROVED;
        $this->email_verified_at = now();
        $this->save();
    }

    public function reject()
    {
        $this->status = self::STATUS_REJECTED;
        $this->save();
    }

    public function suspend()
    {
        $this->status = self::STATUS_SUSPENDED;
        $this->save();
    }

    public function isApproved()
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isSuspended()
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    // Scope queries
    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', self::STATUS_SUSPENDED);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('business_name', 'like', "%{$search}%")
                    ->orWhere('shop_name', 'like', "%{$search}%");
    }
}