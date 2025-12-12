<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductAttributesSeeder extends Seeder
{
    public function run()
    {
        // Get product IDs
        $samsungPhoneId = DB::table('products')->where('name', 'Samsung Galaxy S23 Ultra')->value('id');
        $iphoneId = DB::table('products')->where('name', 'iPhone 15 Pro')->value('id');
        $macbookId = DB::table('products')->where('name', 'MacBook Pro 16-inch')->value('id');
        $nikeShoesId = DB::table('products')->where('name', 'Nike Air Max 270')->value('id');
        $cookwareId = DB::table('products')->where('name', 'Stainless Steel Cookware Set')->value('id');
        $yogaMatId = DB::table('products')->where('name', 'Yoga Mat Premium')->value('id');
        $deskId = DB::table('products')->where('name', 'Office Desk Ergonomic')->value('id');

        $attributes = [
            // Samsung Galaxy S23 Ultra attributes
            [
                'product_id' => $samsungPhoneId,
                'name' => 'Color',
                'value' => 'Phantom Black',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $samsungPhoneId,
                'name' => 'Storage',
                'value' => '512GB',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $samsungPhoneId,
                'name' => 'RAM',
                'value' => '12GB',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $samsungPhoneId,
                'name' => 'Display',
                'value' => '6.8-inch Dynamic AMOLED',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // iPhone 15 Pro attributes
            [
                'product_id' => $iphoneId,
                'name' => 'Color',
                'value' => 'Titanium',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $iphoneId,
                'name' => 'Storage',
                'value' => '256GB',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $iphoneId,
                'name' => 'Camera',
                'value' => '48MP Main Camera',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $iphoneId,
                'name' => 'Chip',
                'value' => 'A17 Pro',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // MacBook Pro attributes
            [
                'product_id' => $macbookId,
                'name' => 'Color',
                'value' => 'Space Gray',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $macbookId,
                'name' => 'Storage',
                'value' => '1TB SSD',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $macbookId,
                'name' => 'RAM',
                'value' => '32GB',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $macbookId,
                'name' => 'Processor',
                'value' => 'M3 Pro',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Nike Shoes attributes
            [
                'product_id' => $nikeShoesId,
                'name' => 'Color',
                'value' => 'Black/White',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $nikeShoesId,
                'name' => 'Size',
                'value' => 'US 10',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $nikeShoesId,
                'name' => 'Material',
                'value' => 'Mesh and Synthetic',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Cookware Set attributes
            [
                'product_id' => $cookwareId,
                'name' => 'Material',
                'value' => 'Stainless Steel',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $cookwareId,
                'name' => 'Pieces',
                'value' => '10 pieces',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $cookwareId,
                'name' => 'Type',
                'value' => 'Non-stick',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Yoga Mat attributes
            [
                'product_id' => $yogaMatId,
                'name' => 'Color',
                'value' => 'Blue',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $yogaMatId,
                'name' => 'Thickness',
                'value' => '6mm',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $yogaMatId,
                'name' => 'Material',
                'value' => 'TPE',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Desk attributes
            [
                'product_id' => $deskId,
                'name' => 'Color',
                'value' => 'Brown',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $deskId,
                'name' => 'Material',
                'value' => 'Wood and Metal',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'product_id' => $deskId,
                'name' => 'Adjustable Height',
                'value' => 'Yes',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('product_attributes')->insert($attributes);
    }
}