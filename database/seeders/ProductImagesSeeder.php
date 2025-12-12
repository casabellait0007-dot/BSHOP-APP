<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductImagesSeeder extends Seeder
{
    public function run()
    {
        // Get product IDs
        $samsungPhoneId = DB::table('products')->where('name', 'Samsung Galaxy S23 Ultra')->value('id');
        $iphoneId = DB::table('products')->where('name', 'iPhone 15 Pro')->value('id');
        $macbookId = DB::table('products')->where('name', 'MacBook Pro 16-inch')->value('id');
        $nikeShoesId = DB::table('products')->where('name', 'Nike Air Max 270')->value('id');

        $images = [
            // Samsung Galaxy S23 Ultra images
            [
                'product_id' => $samsungPhoneId,
                'image_url' => 'product_images/samsung-s23-front.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $samsungPhoneId,
                'image_url' => 'product_images/samsung-s23-back.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $samsungPhoneId,
                'image_url' => 'product_images/samsung-s23-side.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // iPhone 15 Pro images
            [
                'product_id' => $iphoneId,
                'image_url' => 'product_images/iphone15-front.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $iphoneId,
                'image_url' => 'product_images/iphone15-back.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // MacBook Pro images
            [
                'product_id' => $macbookId,
                'image_url' => 'product_images/macbook-pro-open.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $macbookId,
                'image_url' => 'product_images/macbook-pro-closed.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Nike Shoes images
            [
                'product_id' => $nikeShoesId,
                'image_url' => 'product_images/nike-airmax-side.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $nikeShoesId,
                'image_url' => 'product_images/nike-airmax-top.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('product_images')->insert($images);
    }
}