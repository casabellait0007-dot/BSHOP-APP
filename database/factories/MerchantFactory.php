<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Merchant;

class MerchantFactory extends Factory
{
    // Remove static counter to prevent conflicts
    private $usedRegistrationIds = [];

    public function definition(): array
    {
        $businessName = $this->faker->company();
        
        // Generate unique registration ID
        do {
            $registrationId = 'REG' . $this->faker->unique()->numberBetween(200000, 999999);
        } while (in_array($registrationId, $this->usedRegistrationIds));
        
        $this->usedRegistrationIds[] = $registrationId;

        $nrcFormats = [
            '12/ABCNA(N)123456',
            '13/DEFNA(N)234567', 
            '14/GHINA(N)345678',
            '15/JKLNA(N)456789',
            '16/MNOBA(N)567890',
            '17/PQRMA(N)678901',
            '18/STUDA(N)789012',
            '19/VWXYA(N)890123',
            '20/ZABTA(N)901234',
            '21/BCDNA(N)012345'
        ];
        
        $productTypes = ['Electronics', 'Fashion', 'Home & Garden', 'Beauty & Health', 'Sports', 'Toys', 'Food', 'Books', 'Automotive', 'Other'];
        
        $targetAudienceOptions = [
            [Merchant::AUDIENCE_MALE],
            [Merchant::AUDIENCE_FEMALE],
            [Merchant::AUDIENCE_KIDS],
            [Merchant::AUDIENCE_MALE, Merchant::AUDIENCE_FEMALE],
            [Merchant::AUDIENCE_MALE, Merchant::AUDIENCE_FEMALE, Merchant::AUDIENCE_KIDS]
        ];
        
        $targetAgeOptions = [
            [Merchant::AGE_20_40, Merchant::AGE_40_60],
            [Merchant::AGE_10_20, Merchant::AGE_20_40],
            [Merchant::AGE_20_40],
            [Merchant::AGE_10_20, Merchant::AGE_20_40, Merchant::AGE_40_60],
            [Merchant::AGE_UNDER_10, Merchant::AGE_10_20]
        ];
        
        $revenueOptions = [
            [Merchant::REVENUE_2500000],
            [Merchant::REVENUE_5000000],
            [Merchant::REVENUE_7500000],
            [Merchant::REVENUE_10000000],
            [Merchant::REVENUE_ABOVE_10000000]
        ];

        // Generate unique NRC image paths
        $frontImage = 'merchants/nrc_images/nrc_front_' . time() . '_' . uniqid() . '.jpg';
        $backImage = 'merchants/nrc_images/nrc_back_' . time() . '_' . uniqid() . '.jpg';

        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->numerify('09########'),
            'phone_country_code' => '+95',
            'nrc' => $this->faker->randomElement($nrcFormats),
            'nrc_images' => [$frontImage, $backImage],
            'address' => $this->faker->address(),
            'age' => $this->faker->numberBetween(18, 65),
            'email_verified_at' => now(),
            'password' => Hash::make('Password123!@#'),
            'remember_token' => Str::random(10),
            
            // Business Information
            'business_name' => $businessName,
            'registration_id' => $registrationId,
            'business_owner_name' => $this->faker->name(),
            'business_address' => $this->faker->address(),
            'business_registration_file' => 'merchants/business_files/document_' . $this->faker->unique()->numberBetween(100000, 999999) . '.pdf',
            
            // Shop Information
            'shop_logo' => $this->faker->optional(0.7)->passthrough('merchants/shop_logos/logo_' . $this->faker->unique()->numberBetween(1000, 9999) . '.jpg'),
            'shop_banner' => $this->faker->optional(0.6)->passthrough('merchants/shop_banners/banner_' . $this->faker->unique()->numberBetween(1000, 9999) . '.jpg'),
            'shop_slug' => Str::slug($businessName) . '-' . $this->faker->unique()->numberBetween(10000, 99999),
            'shop_description' => $this->faker->paragraph(),
            'shop_phone' => $this->faker->numerify('09########'),
            'shop_email' => $this->faker->companyEmail(),
            
            // Product Information - Store as array
            'product_type' => $this->faker->randomElement($productTypes),
            'product_category' => [$this->faker->randomElement(array_keys(Merchant::getProductCategories()))],
            'target_audience' => $this->faker->randomElement($targetAudienceOptions),
            'target_age' => $this->faker->randomElement($targetAgeOptions),
            
            // Revenue Information
            'estimated_monthly_revenue' => $this->faker->randomElement($revenueOptions),
            'estimated_product_quantity' => $this->faker->numberBetween(10, 1000),
            
            // Status and Admin
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'suspended']),
            'is_featured' => $this->faker->boolean(20),
            'admin_notes' => $this->faker->boolean(30) ? $this->faker->sentence() : null,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'rejected',
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'suspended',
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
        ]);
    }

    public function withNrcImages(): static
    {
        return $this->state(fn (array $attributes) => [
            'nrc_images' => [
                'merchants/nrc_images/sample_front.jpg',
                'merchants/nrc_images/sample_back.jpg'
            ],
        ]);
    }

    public function withBusinessFile(): static
    {
        return $this->state(fn (array $attributes) => [
            'business_registration_file' => 'merchants/business_files/business_doc.pdf',
        ]);
    }

    public function withShopAssets(): static
    {
        return $this->state(fn (array $attributes) => [
            'shop_logo' => 'merchants/shop_logos/shop_logo.jpg',
            'shop_banner' => 'merchants/shop_banners/shop_banner.jpg',
        ]);
    }

    public function electronics(): static
    {
        return $this->state(fn (array $attributes) => [
            'product_type' => 'Electronics',
            'product_category' => [Merchant::CATEGORY_ELECTRONICS],
            'target_audience' => [Merchant::AUDIENCE_MALE, Merchant::AUDIENCE_FEMALE],
            'target_age' => [Merchant::AGE_20_40, Merchant::AGE_40_60],
        ]);
    }

    public function fashion(): static
    {
        return $this->state(fn (array $attributes) => [
            'product_type' => 'Fashion',
            'product_category' => [Merchant::CATEGORY_FASHION],
            'target_audience' => [Merchant::AUDIENCE_FEMALE],
            'target_age' => [Merchant::AGE_10_20, Merchant::AGE_20_40],
        ]);
    }

    public function food(): static
    {
        return $this->state(fn (array $attributes) => [
            'product_type' => 'Food & Beverages',
            'product_category' => ['food'],
            'target_audience' => [Merchant::AUDIENCE_MALE, Merchant::AUDIENCE_FEMALE],
            'target_age' => [Merchant::AGE_20_40, Merchant::AGE_40_60],
        ]);
    }

    public function highRevenue(): static
    {
        return $this->state(fn (array $attributes) => [
            'estimated_monthly_revenue' => [Merchant::REVENUE_10000000, Merchant::REVENUE_ABOVE_10000000],
            'estimated_product_quantity' => $this->faker->numberBetween(500, 2000),
        ]);
    }

    public function mediumRevenue(): static
    {
        return $this->state(fn (array $attributes) => [
            'estimated_monthly_revenue' => [Merchant::REVENUE_5000000, Merchant::REVENUE_7500000],
            'estimated_product_quantity' => $this->faker->numberBetween(100, 500),
        ]);
    }

    public function lowRevenue(): static
    {
        return $this->state(fn (array $attributes) => [
            'estimated_monthly_revenue' => [Merchant::REVENUE_2500000],
            'estimated_product_quantity' => $this->faker->numberBetween(10, 100),
        ]);
    }
}