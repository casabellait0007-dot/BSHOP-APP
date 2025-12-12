<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SubBrandsSeeder extends Seeder
{
    public function run()
    {
        // Get parent brand IDs
        $samsungId = DB::table('brands')->where('name', 'Samsung')->value('id');
        $appleId = DB::table('brands')->where('name', 'Apple')->value('id');
        $nikeId = DB::table('brands')->where('name', 'Nike')->value('id');
        $sonyId = DB::table('brands')->where('name', 'Sony')->value('id');

        $subbrands = [
            // Samsung sub-brands
            [
                'name' => 'Samsung Mobile',
                'description' => 'Samsung Mobile Division - Smartphones and tablets',
                'url' => 'https://www.samsung.com/global/galaxy/',
                'image' => null,
                'parent_id' => $samsungId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Samsung Electronics',
                'description' => 'Samsung Home Appliances',
                'url' => 'https://www.samsung.com/home-appliances/',
                'image' => null,
                'parent_id' => $samsungId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Apple sub-brands
            [
                'name' => 'Apple iPhone',
                'description' => 'Apple iPhone series',
                'url' => 'https://www.apple.com/iphone/',
                'image' => null,
                'parent_id' => $appleId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Apple Mac',
                'description' => 'Apple Mac computers',
                'url' => 'https://www.apple.com/mac/',
                'image' => null,
                'parent_id' => $appleId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Nike sub-brands
            [
                'name' => 'Nike Running',
                'description' => 'Nike Running shoes and apparel',
                'url' => 'https://www.nike.com/running',
                'image' => null,
                'parent_id' => $nikeId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Nike Basketball',
                'description' => 'Nike Basketball shoes and apparel',
                'url' => 'https://www.nike.com/basketball',
                'image' => null,
                'parent_id' => $nikeId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],

            // Sony sub-brands
            [
                'name' => 'Sony Bravia',
                'description' => 'Sony Bravia TVs',
                'url' => 'https://www.sony.com/bravia',
                'image' => null,
                'parent_id' => $sonyId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sony PlayStation',
                'description' => 'Sony PlayStation gaming consoles',
                'url' => 'https://www.playstation.com',
                'image' => null,
                'parent_id' => $sonyId,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('brands')->insert($subbrands);
    }
}