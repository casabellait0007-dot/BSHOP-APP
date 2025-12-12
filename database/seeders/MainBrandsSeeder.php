<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MainBrandsSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            [
                'name' => 'Samsung',
                'description' => 'Samsung Electronics - Global technology leader',
                'url' => 'https://www.samsung.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Apple',
                'description' => 'Apple Inc. - Innovative technology products',
                'url' => 'https://www.apple.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Nike',
                'description' => 'Nike - Just Do It. Athletic footwear and apparel',
                'url' => 'https://www.nike.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'IKEA',
                'description' => 'IKEA - Affordable home furniture and accessories',
                'url' => 'https://www.ikea.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sony',
                'description' => 'Sony Corporation - Electronics, gaming, and entertainment',
                'url' => 'https://www.sony.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Adidas',
                'description' => 'Adidas - Sportswear and footwear',
                'url' => 'https://www.adidas.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'LG',
                'description' => 'LG Electronics - Home appliances and electronics',
                'url' => 'https://www.lg.com',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('brands')->insert($brands);
    }
}