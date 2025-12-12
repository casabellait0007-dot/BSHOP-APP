<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing products first to avoid duplicates
        DB::table('products')->delete();

        // Get category IDs by name
        $smartphonesCategory = Category::where('name', 'Smartphones')->first();
        $laptopsCategory = Category::where('name', 'Laptops')->first();
        $mensFashionCategory = Category::where('name', "Men's Fashion")->first();
        $kitchenwareCategory = Category::where('name', 'Kitchenware')->first();
        $fitnessCategory = Category::where('name', 'Fitness Equipment')->first();
        $furnitureCategory = Category::where('name', 'Furniture')->first();

        // Get brand IDs by name
        $samsungMobileBrand = Brand::where('name', 'Samsung Mobile')->first();
        $appleIphoneBrand = Brand::where('name', 'Apple iPhone')->first();
        $appleMacBrand = Brand::where('name', 'Apple Mac')->first();
        $nikeRunningBrand = Brand::where('name', 'Nike Running')->first();
        $ikeaBrand = Brand::where('name', 'IKEA')->first();

        $products = [
            [
                'name' => 'Samsung Galaxy S23 Ultra',
                'slug' => 'samsung-galaxy-s23-ultra',
                'description' => 'Latest Samsung flagship smartphone with S Pen and advanced camera system',
                'stock' => 50,
                'product_code' => 'SGS23U-512-BLK',
                'regular_price' => 1199.99,
                'sale_price' => 1099.99,
                'weight' => 0.234,
                'weight_unit' => 'kg',
                'width' => 7.8,
                'height' => 16.3,
                'length' => 0.9,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'Apple iPhone 15 Pro with titanium design and A17 Pro chip',
                'stock' => 75,
                'product_code' => 'IP15P-256-TIT',
                'regular_price' => 999.99,
                'sale_price' => 949.99,
                'weight' => 0.187,
                'weight_unit' => 'kg',
                'width' => 7.1,
                'height' => 14.8,
                'length' => 0.8,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'MacBook Pro 16-inch',
                'slug' => 'macbook-pro-16-inch',
                'description' => 'Apple MacBook Pro with M3 Pro chip for professional work',
                'stock' => 25,
                'product_code' => 'MBP16-1TB-SLV',
                'regular_price' => 2499.99,
                'sale_price' => 2399.99,
                'weight' => 2.15,
                'weight_unit' => 'kg',
                'width' => 35.8,
                'height' => 24.6,
                'length' => 1.7,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Nike Air Max 270',
                'slug' => 'nike-air-max-270',
                'description' => 'Comfortable running shoes with Air Max technology',
                'stock' => 100,
                'product_code' => 'NAM270-BLK-10',
                'regular_price' => 150.00,
                'sale_price' => 129.99,
                'weight' => 0.8,
                'weight_unit' => 'kg',
                'width' => 25.0,
                'height' => 10.0,
                'length' => 15.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Stainless Steel Cookware Set',
                'slug' => 'stainless-steel-cookware-set',
                'description' => '10-piece stainless steel cookware set for professional cooking',
                'stock' => 30,
                'product_code' => 'CKWSET-10-SS',
                'regular_price' => 299.99,
                'sale_price' => 249.99,
                'weight' => 8.5,
                'weight_unit' => 'kg',
                'width' => 40.0,
                'height' => 30.0,
                'length' => 35.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Yoga Mat Premium',
                'slug' => 'yoga-mat-premium',
                'description' => 'High-quality non-slip yoga mat for exercise and meditation',
                'stock' => 80,
                'product_code' => 'YOGAMAT-P-BLU',
                'regular_price' => 49.99,
                'sale_price' => 39.99,
                'weight' => 1.2,
                'weight_unit' => 'kg',
                'width' => 60.0,
                'height' => 180.0,
                'length' => 0.6,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Office Desk Ergonomic',
                'slug' => 'office-desk-ergonomic',
                'description' => 'Adjustable height office desk for comfortable working',
                'stock' => 15,
                'product_code' => 'DESK-ERG-BRN',
                'regular_price' => 399.99,
                'sale_price' => 349.99,
                'weight' => 25.0,
                'weight_unit' => 'kg',
                'width' => 120.0,
                'height' => 75.0,
                'length' => 60.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Create products first
        foreach ($products as $productData) {
            // Create the product
            $product = Product::create($productData);

            // Attach categories and brands based on product type
            switch ($productData['name']) {
                case 'Samsung Galaxy S23 Ultra':
                    $product->categories()->attach($smartphonesCategory->id);
                    $product->brands()->attach($samsungMobileBrand->id);
                    break;
                case 'iPhone 15 Pro':
                    $product->categories()->attach($smartphonesCategory->id);
                    $product->brands()->attach($appleIphoneBrand->id);
                    break;
                case 'MacBook Pro 16-inch':
                    $product->categories()->attach($laptopsCategory->id);
                    $product->brands()->attach($appleMacBrand->id);
                    break;
                case 'Nike Air Max 270':
                    $product->categories()->attach($mensFashionCategory->id);
                    $product->brands()->attach($nikeRunningBrand->id);
                    break;
                case 'Stainless Steel Cookware Set':
                    $product->categories()->attach($kitchenwareCategory->id);
                    $product->brands()->attach($ikeaBrand->id);
                    break;
                case 'Yoga Mat Premium':
                    $product->categories()->attach($fitnessCategory->id);
                    $product->brands()->attach($nikeRunningBrand->id);
                    break;
                case 'Office Desk Ergonomic':
                    $product->categories()->attach($furnitureCategory->id);
                    $product->brands()->attach($ikeaBrand->id);
                    break;
            }
        }
    }
}