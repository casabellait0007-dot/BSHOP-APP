<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // အခြား Seeder တွေကို ခေါ်ချင်ရင် ဒီမှာ ထည့်နိုင်မယ်/ ပုံ AZM
        $this->call([
            UserRolePermissionSeeder::class,
            MainCategoriesSeeder::class,
            SubcategoriesSeeder::class,
            MainBrandsSeeder::class,
            SubBrandsSeeder::class,
            ProductsSeeder::class,
            ProductAttributesSeeder::class,
            ProductImagesSeeder::class,
            RelatedProductsSeeder::class,
            ShippingsSeeder::class,
            UrlsSeeder::class,
        ]);
    }
}