<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RelatedProductsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing related products first
        DB::table('related_products')->delete();

        // Get product IDs
        $samsungPhoneId = DB::table('products')->where('name', 'Samsung Galaxy S23 Ultra')->value('id');
        $iphoneId = DB::table('products')->where('name', 'iPhone 15 Pro')->value('id');
        $macbookId = DB::table('products')->where('name', 'MacBook Pro 16-inch')->value('id');
        $nikeShoesId = DB::table('products')->where('name', 'Nike Air Max 270')->value('id');
        $cookwareId = DB::table('products')->where('name', 'Stainless Steel Cookware Set')->value('id');
        $yogaMatId = DB::table('products')->where('name', 'Yoga Mat Premium')->value('id');

        $relatedProducts = [
            // Samsung phone related to iPhone (both smartphones)
            [
                'product_id' => $samsungPhoneId,
                'related_product_id' => $iphoneId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // iPhone related to Samsung phone
            [
                'product_id' => $iphoneId,
                'related_product_id' => $samsungPhoneId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // MacBook related to other Apple products
            [
                'product_id' => $macbookId,
                'related_product_id' => $iphoneId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // Nike shoes related to yoga mat (both sports/fitness)
            [
                'product_id' => $nikeShoesId,
                'related_product_id' => $yogaMatId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            // Yoga mat related to Nike shoes
            [
                'product_id' => $yogaMatId,
                'related_product_id' => $nikeShoesId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('related_products')->insert($relatedProducts);
    }
}