<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ShippingsSeeder extends Seeder
{
    public function run()
    {
        $shippings = [
            [
                'class' => 'StandardShipping',
                'name' => 'Standard Delivery',
                'api_token' => 'std_token_12345',
                'api_link' => 'https://api.shipping.com/standard',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'class' => 'ExpressShipping',
                'name' => 'Express Delivery',
                'api_token' => 'exp_token_67890',
                'api_link' => 'https://api.shipping.com/express',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'class' => 'OvernightShipping',
                'name' => 'Overnight Delivery',
                'api_token' => 'ovn_token_54321',
                'api_link' => 'https://api.shipping.com/overnight',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'class' => 'InternationalShipping',
                'name' => 'International Delivery',
                'api_token' => 'int_token_98765',
                'api_link' => 'https://api.shipping.com/international',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'class' => 'FreeShipping',
                'name' => 'Free Shipping',
                'api_token' => 'free_token_11111',
                'api_link' => 'https://api.shipping.com/free',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('shippings')->insert($shippings);
    }
}