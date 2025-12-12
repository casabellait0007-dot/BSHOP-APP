<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class UrlsSeeder extends Seeder
{
    public function run()
    {
        // Get category IDs
        $electronicsId = DB::table('categories')->where('name', 'Electronics')->value('id');
        $clothingId = DB::table('categories')->where('name', 'Clothing')->value('id');
        $smartphonesId = DB::table('categories')->where('name', 'Smartphones')->value('id');

        // Get brand IDs
        $samsungId = DB::table('brands')->where('name', 'Samsung')->value('id');
        $appleId = DB::table('brands')->where('name', 'Apple')->value('id');

        // Get product IDs
        $samsungPhoneId = DB::table('products')->where('name', 'Samsung Galaxy S23 Ultra')->value('id');
        $iphoneId = DB::table('products')->where('name', 'iPhone 15 Pro')->value('id');

        $urls = [
            // Category URLs
            [
                'name' => 'Electronics Category Page',
                'link' => 'https://example.com/categories/electronics',
                'category_id' => $electronicsId,
                'brand_id' => null,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Clothing Category Page',
                'link' => 'https://example.com/categories/clothing',
                'category_id' => $clothingId,
                'brand_id' => null,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Smartphones Category Page',
                'link' => 'https://example.com/categories/smartphones',
                'category_id' => $smartphonesId,
                'brand_id' => null,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Brand URLs
            [
                'name' => 'Samsung Official Website',
                'link' => 'https://www.samsung.com',
                'category_id' => null,
                'brand_id' => $samsungId,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Apple Official Website',
                'link' => 'https://www.apple.com',
                'category_id' => null,
                'brand_id' => $appleId,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Product URLs
            [
                'name' => 'Samsung Galaxy S23 Ultra Product Page',
                'link' => 'https://example.com/products/samsung-galaxy-s23-ultra',
                'category_id' => null,
                'brand_id' => null,
                'product_id' => $samsungPhoneId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'iPhone 15 Pro Product Page',
                'link' => 'https://example.com/products/iphone-15-pro',
                'category_id' => null,
                'brand_id' => null,
                'product_id' => $iphoneId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // External URLs
            [
                'name' => 'Product Reviews Blog',
                'link' => 'https://blog.example.com/reviews',
                'category_id' => null,
                'brand_id' => null,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Customer Support',
                'link' => 'https://support.example.com',
                'category_id' => null,
                'brand_id' => null,
                'product_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('urls')->insert($urls);
    }
}