<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubcategoriesSeeder extends Seeder
{
    public function run()
    {
        // Get parent category IDs
        $electronicsId = DB::table('categories')->where('name', 'Electronics')->value('id');
        $clothingId = DB::table('categories')->where('name', 'Clothing')->value('id');
        $homeKitchenId = DB::table('categories')->where('name', 'Home & Kitchen')->value('id');
        $sportsId = DB::table('categories')->where('name', 'Sports')->value('id');

        $subcategories = [
            // Electronics subcategories
            [
                'name' => 'Smartphones',
                'description' => 'Mobile phones and smartphones',
                'url' => 'https://example.com/categories/smartphones',
                'image' => null,
                'parent_id' => $electronicsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Laptops',
                'description' => 'Laptops and notebooks',
                'url' => 'https://example.com/categories/laptops',
                'image' => null,
                'parent_id' => $electronicsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Tablets',
                'description' => 'Tablets and iPads',
                'url' => 'https://example.com/categories/tablets',
                'image' => null,
                'parent_id' => $electronicsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'TVs',
                'description' => 'Televisions and home theater',
                'url' => 'https://example.com/categories/tvs',
                'image' => null,
                'parent_id' => $electronicsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Clothing subcategories
            [
                'name' => "Men's Fashion",
                'description' => "Men's clothing and accessories",
                'url' => 'https://example.com/categories/mens-fashion',
                'image' => null,
                'parent_id' => $clothingId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => "Women's Fashion",
                'description' => "Women's clothing and accessories",
                'url' => 'https://example.com/categories/womens-fashion',
                'image' => null,
                'parent_id' => $clothingId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => "Kids' Fashion",
                'description' => "Children's clothing and accessories",
                'url' => 'https://example.com/categories/kids-fashion',
                'image' => null,
                'parent_id' => $clothingId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Home & Kitchen subcategories
            [
                'name' => 'Kitchenware',
                'description' => 'Kitchen utensils and appliances',
                'url' => 'https://example.com/categories/kitchenware',
                'image' => null,
                'parent_id' => $homeKitchenId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Home Decor',
                'description' => 'Home decoration items',
                'url' => 'https://example.com/categories/home-decor',
                'image' => null,
                'parent_id' => $homeKitchenId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Bedding',
                'description' => 'Bed sheets, pillows, and blankets',
                'url' => 'https://example.com/categories/bedding',
                'image' => null,
                'parent_id' => $homeKitchenId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Sports subcategories
            [
                'name' => 'Fitness Equipment',
                'description' => 'Exercise and fitness equipment',
                'url' => 'https://example.com/categories/fitness-equipment',
                'image' => null,
                'parent_id' => $sportsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Outdoor Sports',
                'description' => 'Outdoor sports equipment',
                'url' => 'https://example.com/categories/outdoor-sports',
                'image' => null,
                'parent_id' => $sportsId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('categories')->insert($subcategories);
    }
}