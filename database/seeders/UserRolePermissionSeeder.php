<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Merchant;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;

class UserRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Clear cached permissions and roles
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createPermissions();
        $this->createRoles();
        $this->assignPermissionsToRoles();
        $this->createUsers();
        $this->createMerchants();
    }

    private function createPermissions(): void
    {
        // Admin guard permissions
        $adminPermissions = [
            'view role', 'create role', 'update role', 'delete role',
            'view permission', 'create permission', 'update permission', 'delete permission',
            'view user', 'create user', 'update user', 'delete user',
            'view merchant', 'create merchant', 'update merchant', 'delete merchant', 'approve merchant',
            'view seller', 'create seller', 'update seller', 'delete seller',
            'view shopper', 'create shopper', 'update shopper', 'delete shopper',
            'view product', 'create product', 'update product', 'delete product',
            'view category', 'create category', 'update category', 'delete category',
            'view brand', 'create brand', 'update brand', 'delete brand',
            'view order', 'update order', 'delete order',
            'view dashboard', 'manage settings',
        ];

        foreach ($adminPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin'
            ]);
        }

        // Merchant guard permissions
        $merchantPermissions = [
            'view merchant dashboard',
            'manage merchant products',
            'manage merchant orders',
            'manage merchant profile',
            'view merchant analytics',
            'manage merchant categories',
            'manage merchant brands',
        ];

        foreach ($merchantPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'merchant'
            ]);
        }

        // Web guard permissions
        $webPermissions = [
            'view products',
            'purchase products',
            'view orders',
            'manage profile',
            'add to cart',
            'checkout',
            'view shop',
            'manage wishlist',
        ];

        foreach ($webPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }
    }

    private function createRoles(): void
    {
        // Admin guard roles
        Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'admin']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'admin']);
        Role::firstOrCreate(['name' => 'support', 'guard_name' => 'admin']);

        // Merchant guard roles
        Role::firstOrCreate(['name' => 'merchant', 'guard_name' => 'merchant']);
        Role::firstOrCreate(['name' => 'merchant-staff', 'guard_name' => 'merchant']);

        // Web guard roles
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'premium-user', 'guard_name' => 'web']);
    }

    private function assignPermissionsToRoles(): void
    {
        // Super Admin - All permissions
        $superAdminRole = Role::where('name', 'super-admin')->where('guard_name', 'admin')->first();
        $allAdminPermissions = Permission::where('guard_name', 'admin')->get();
        $superAdminRole->givePermissionTo($allAdminPermissions);

        // Admin - Most permissions except some sensitive ones
        $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        $adminRole->givePermissionTo([
            'view role', 'create role', 'update role',
            'view permission', 'create permission', 'update permission',
            'view user', 'create user', 'update user', 'delete user',
            'view merchant', 'create merchant', 'update merchant', 'delete merchant', 'approve merchant',
            'view seller', 'create seller', 'update seller', 'delete seller',
            'view shopper', 'create shopper', 'update shopper', 'delete shopper',
            'view product', 'create product', 'update product', 'delete product',
            'view category', 'create category', 'update category', 'delete category',
            'view brand', 'create brand', 'update brand', 'delete brand',
            'view order', 'update order',
            'view dashboard', 'manage settings'
        ]);

        // Moderator - Limited permissions
        $moderatorRole = Role::where('name', 'moderator')->where('guard_name', 'admin')->first();
        $moderatorRole->givePermissionTo([
            'view user', 'view merchant', 'view seller', 'view shopper',
            'view product', 'update product',
            'view category', 'view brand',
            'view order', 'update order',
            'view dashboard'
        ]);

        // Support - Basic view permissions
        $supportRole = Role::where('name', 'support')->where('guard_name', 'admin')->first();
        $supportRole->givePermissionTo([
            'view user', 'view merchant', 'view seller', 'view shopper',
            'view product', 'view order',
            'view dashboard'
        ]);

        // Merchant - Full merchant permissions
        $merchantRole = Role::where('name', 'merchant')->where('guard_name', 'merchant')->first();
        $merchantRole->givePermissionTo([
            'view merchant dashboard', 
            'manage merchant products',
            'manage merchant orders',
            'manage merchant profile',
            'view merchant analytics',
            'manage merchant categories',
            'manage merchant brands'
        ]);

        // Merchant Staff - Limited merchant permissions
        $merchantStaffRole = Role::where('name', 'merchant-staff')->where('guard_name', 'merchant')->first();
        $merchantStaffRole->givePermissionTo([
            'view merchant dashboard',
            'manage merchant products',
            'manage merchant orders',
            'view merchant analytics'
        ]);

        // User - Basic shopping permissions
        $userRole = Role::where('name', 'user')->where('guard_name', 'web')->first();
        $userRole->givePermissionTo([
            'view products', 'purchase products', 'view orders', 
            'manage profile', 'add to cart', 'checkout', 'view shop'
        ]);

        // Seller - User permissions plus selling
        $sellerRole = Role::where('name', 'seller')->where('guard_name', 'web')->first();
        $sellerRole->givePermissionTo([
            'view products', 'purchase products', 'view orders', 
            'manage profile', 'add to cart', 'checkout', 'view shop'
        ]);

        // Premium User - Enhanced permissions
        $premiumUserRole = Role::where('name', 'premium-user')->where('guard_name', 'web')->first();
        $premiumUserRole->givePermissionTo([
            'view products', 'purchase products', 'view orders', 
            'manage profile', 'add to cart', 'checkout', 'view shop', 'manage wishlist'
        ]);
    }

    private function createUsers(): void
    {
        // Create Super Admin
        $superAdmin = Admin::firstOrCreate([
            'email' => 'casabellait0007@gmail.com'
        ], [
            'name' => 'Super Admin',
            'email' => 'casabellait0007@gmail.com',
            'password' => Hash::make('Password123!@#'),
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');

        // Create Admin Users
        $adminUser = Admin::firstOrCreate([
            'email' => 'admin@bshop.com'
        ], [
            'name' => 'Admin User',
            'email' => 'admin@bshop.com',
            'password' => Hash::make('Password123!@#'),
        ]);
        $adminUser->assignRole('admin');

        // Create your specific admin
        $yourAdmin = Admin::firstOrCreate([
            'email' => 'admin3@gmial.com'
        ], [
            'name' => 'Admin User',
            'email' => 'admin3@gmial.com',
            'password' => Hash::make('Password123!@#'),
        ]);
        $yourAdmin->assignRole('admin');

        // Create Moderator
        $moderator = Admin::firstOrCreate([
            'email' => 'moderator@bshop.com'
        ], [
            'name' => 'Moderator User',
            'email' => 'moderator@bshop.com',
            'password' => Hash::make('Password123!@#'),
        ]);
        $moderator->assignRole('moderator');

        // Create Support
        $support = Admin::firstOrCreate([
            'email' => 'support@bshop.com'
        ], [
            'name' => 'Support User',
            'email' => 'support@bshop.com',
            'password' => Hash::make('Password123!@#'),
        ]);
        $support->assignRole('support');

        // Create Seller Users
        $sellerUser = User::firstOrCreate([
            'email' => 'seller@example.com',
        ], [
            'name' => 'Seller User',
            'email' => 'seller@example.com',
            'phone' => '09768900111',
            'phone_country_code' => '+95',
            'address' => '123 Seller Street, Yangon',
            'password' => Hash::make('Password123!@#'),
            'email_verified_at' => now(),
        ]);
        $sellerUser->assignRole('seller');

        // Create Shopper Users
        $shopperUser = User::firstOrCreate([
            'email' => 'alibabatop75@gmail.com',
        ], [
            'name' => 'Shopper User',
            'email' => 'alibabatop75@gmail.com',
            'phone' => '09768900222',
            'phone_country_code' => '+95',
            'address' => '456 Shopper Lane, Mandalay',
            'password' => Hash::make('Password123!@#'),
            'email_verified_at' => now(),
        ]);
        $shopperUser->assignRole('user');

        // Create Premium User
        $premiumUser = User::firstOrCreate([
            'email' => 'premium@example.com',
        ], [
            'name' => 'Premium User',
            'email' => 'premium@example.com',
            'phone' => '09768900333',
            'phone_country_code' => '+95',
            'address' => '789 Premium Road, Naypyidaw',
            'password' => Hash::make('Password123!@#'),
            'email_verified_at' => now(),
        ]);
        $premiumUser->assignRole('premium-user');
    }

    private function createMerchants(): void
    {
        // Start from a higher number to avoid conflicts
        $registrationIdCounter = 100050;

        // Create your specific merchant with complete details
        $yourMerchant = Merchant::firstOrCreate([
            'email' => 'aungzawmoe933788@gmail.com',
        ], [
            'name' => 'Aung Zaw Moe',
            'email' => 'aungzawmoe933788@gmail.com',
            'phone' => '09768900077',
            'phone_country_code' => '+95',
            'nrc' => '12/YGNMA(N)123456',
            'nrc_images' => ['merchants/nrc_images/aungzawmoe_front.jpg', 'merchants/nrc_images/aungzawmoe_back.jpg'],
            'address' => '123 Merchant Street, Yangon',
            'age' => 30,
            'password' => Hash::make('Password123!@#'),
            'business_name' => 'Borazi Technology',
            'registration_id' => 'REG100001',
            'business_owner_name' => 'Aung Zaw Moe',
            'business_address' => '123 Merchant Street, Yangon',
            'business_registration_file' => 'merchants/business_files/borazi_tech.pdf',
            'shop_name' => 'Borazi Technology',
            'shop_logo' => 'merchants/shop_logos/borazi_logo.jpg',
            'shop_banner' => 'merchants/shop_banners/borazi_banner.jpg',
            'shop_slug' => 'borazi-technology',
            'shop_description' => 'Leading technology company in Myanmar specializing in software development and IT solutions.',
            'shop_phone' => '09768900077',
            'shop_email' => 'contact@borazitech.com',
            'product_type' => 'Electronics',
            'product_category' => ['electronics'],
            'target_audience' => ['male', 'female'],
            'target_age' => ['20-40', '40-60'],
            'estimated_monthly_revenue' => ['10000000', 'above_10m'],
            'estimated_product_quantity' => 500,
            'status' => 'approved',
            'is_featured' => true,
            'email_verified_at' => now(),
        ]);
        $yourMerchant->assignRole('merchant');

        // Create approved merchant with electronics products
        $approvedMerchant = Merchant::firstOrCreate([
            'email' => 'merchant@example.com',
        ], [
            'name' => 'John Merchant',
            'email' => 'merchant@example.com',
            'phone' => '09123456789',
            'phone_country_code' => '+95',
            'nrc' => '13/MGAMA(N)234567',
            'nrc_images' => ['merchants/nrc_images/john_front.jpg', 'merchants/nrc_images/john_back.jpg'],
            'address' => '456 Business Road, Mandalay',
            'age' => 35,
            'password' => Hash::make('Password123!@#'),
            'business_name' => 'ABC Trading Co., Ltd.',
            'registration_id' => 'REG100002',
            'business_owner_name' => 'John Merchant',
            'business_address' => 'No. 123, Merchant Street, Yangon',
            'business_registration_file' => 'merchants/business_files/abc_trading.pdf',
            'shop_name' => 'ABC Trading',
            'shop_logo' => 'merchants/shop_logos/abc_logo.jpg',
            'shop_banner' => 'merchants/shop_banners/abc_banner.jpg',
            'shop_slug' => 'abc-trading',
            'shop_description' => 'Leading trading company in Myanmar specializing in electronics and home appliances.',
            'shop_phone' => '09123456789',
            'shop_email' => 'shop@abctrading.com',
            'product_type' => 'Electronics & Appliances',
            'product_category' => ['electronics'],
            'target_audience' => ['male', 'female'],
            'target_age' => ['25-34', '35-44', '45-60'],
            'estimated_monthly_revenue' => ['7500000', '10000000'],
            'estimated_product_quantity' => 300,
            'status' => 'approved',
            'is_featured' => true,
            'email_verified_at' => now(),
        ]);
        $approvedMerchant->assignRole('merchant');

        // Create pending merchant with fashion products
        $pendingMerchant = Merchant::firstOrCreate([
            'email' => 'pending@example.com',
        ], [
            'name' => 'Jane Pending',
            'email' => 'pending@example.com',
            'phone' => '09234567890',
            'phone_country_code' => '+95',
            'nrc' => '14/BAGNA(N)345678',
            'nrc_images' => ['merchants/nrc_images/jane_front.jpg', 'merchants/nrc_images/jane_back.jpg'],
            'address' => '789 Pending Avenue, Bago',
            'age' => 28,
            'password' => Hash::make('Password123!@#'),
            'business_name' => 'Fashion Trends MM',
            'registration_id' => 'REG100003',
            'business_owner_name' => 'Jane Pending',
            'business_address' => 'No. 456, Pending Road, Mandalay',
            'business_registration_file' => 'merchants/business_files/fashion_trends.pdf',
            'shop_name' => 'Fashion Trends',
            'shop_logo' => 'merchants/shop_logos/fashion_logo.jpg',
            'shop_banner' => null,
            'shop_slug' => 'fashion-trends-mm',
            'shop_description' => 'Latest fashion trends and clothing for modern Myanmar.',
            'shop_phone' => '09234567890',
            'shop_email' => 'info@fashiontrendsmm.com',
            'product_type' => 'Fashion & Clothing',
            'product_category' => ['fashion'],
            'target_audience' => ['female'],
            'target_age' => ['18-24', '25-34'],
            'estimated_monthly_revenue' => ['2500000', '5000000'],
            'estimated_product_quantity' => 200,
            'status' => 'pending',
            'is_featured' => false,
            'email_verified_at' => null,
        ]);
        $pendingMerchant->assignRole('merchant');

        // Create suspended merchant
        $suspendedMerchant = Merchant::firstOrCreate([
            'email' => 'suspended@example.com',
        ], [
            'name' => 'Bob Suspended',
            'email' => 'suspended@example.com',
            'phone' => '09345678901',
            'phone_country_code' => '+95',
            'nrc' => '15/SHWA(N)456789',
            'nrc_images' => ['merchants/nrc_images/bob_front.jpg'],
            'address' => '321 Suspended Lane, Yangon',
            'age' => 42,
            'password' => Hash::make('Password123!@#'),
            'business_name' => 'Suspended Supplies',
            'registration_id' => 'REG100004',
            'business_owner_name' => 'Bob Suspended',
            'business_address' => 'No. 789, Suspended Avenue, Bago',
            'business_registration_file' => 'merchants/business_files/suspended_supplies.pdf',
            'shop_name' => 'Suspended Supplies',
            'shop_logo' => null,
            'shop_banner' => null,
            'shop_slug' => 'suspended-supplies',
            'shop_description' => 'Currently suspended due to policy violations.',
            'shop_phone' => '09345678901',
            'shop_email' => 'contact@suspended.com',
            'product_type' => 'General Goods',
            'product_category' => ['other'],
            'target_audience' => ['male', 'female'],
            'target_age' => ['25-34', '35-44'],
            'estimated_monthly_revenue' => ['1500000'],
            'estimated_product_quantity' => 100,
            'status' => 'suspended',
            'is_featured' => false,
            'admin_notes' => 'Suspended for violating terms of service. Review required.',
            'email_verified_at' => now(),
        ]);
        $suspendedMerchant->assignRole('merchant');

        // Create featured food merchant
        $featuredMerchant = Merchant::firstOrCreate([
            'email' => 'featured@example.com',
        ], [
            'name' => 'Alice Featured',
            'email' => 'featured@example.com',
            'phone' => '09456789012',
            'phone_country_code' => '+95',
            'nrc' => '16/YGNMA(N)567890',
            'nrc_images' => ['merchants/nrc_images/alice_front.jpg', 'merchants/nrc_images/alice_back.jpg'],
            'address' => '654 Featured Road, Naypyidaw',
            'age' => 31,
            'password' => Hash::make('Password123!@#'),
            'business_name' => 'Myanmar Delights',
            'registration_id' => 'REG100005',
            'business_owner_name' => 'Alice Featured',
            'business_address' => 'No. 321, Food Street, Yangon',
            'business_registration_file' => 'merchants/business_files/myanmar_delights.pdf',
            'shop_name' => 'Myanmar Delights',
            'shop_logo' => 'merchants/shop_logos/delights_logo.jpg',
            'shop_banner' => 'merchants/shop_banners/delights_banner.jpg',
            'shop_slug' => 'myanmar-delights',
            'shop_description' => 'Authentic Myanmar traditional food and snacks delivered fresh.',
            'shop_phone' => '09456789012',
            'shop_email' => 'orders@myanmardelights.com',
            'product_type' => 'Food & Beverages',
            'product_category' => ['food'],
            'target_audience' => ['male', 'female'],
            'target_age' => ['18-24', '25-34', '35-44', '45-60'],
            'estimated_monthly_revenue' => ['8000000', '12000000'],
            'estimated_product_quantity' => 800,
            'status' => 'approved',
            'is_featured' => true,
            'admin_notes' => 'High-quality products and excellent customer service.',
            'email_verified_at' => now(),
        ]);
        $featuredMerchant->assignRole('merchant');

        // Create additional merchants with unique registration IDs
        $this->createFactoryMerchants($registrationIdCounter);
    }

    private function createFactoryMerchants(int &$counter): void
    {
        // Create fewer additional merchants to avoid uniqueness conflicts
        for ($i = 0; $i < 8; $i++) {
            $this->createFactoryMerchant($counter);
        }

        // Create specific category merchants with reduced counts
        for ($i = 0; $i < 2; $i++) {
            $this->createFactoryMerchant($counter, 'electronics');
        }

        for ($i = 0; $i < 1; $i++) {
            $this->createFactoryMerchant($counter, 'fashion');
        }

        for ($i = 0; $i < 1; $i++) {
            $this->createFactoryMerchant($counter, 'food');
        }

        for ($i = 0; $i < 1; $i++) {
            $this->createFactoryMerchant($counter, 'highRevenue');
        }

        for ($i = 0; $i < 3; $i++) {
            $this->createFactoryMerchant($counter, 'pending');
        }
    }

    private function createFactoryMerchant(int &$counter, string $type = null): void
    {
        $registrationId = 'REG' . $counter++;
        
        $faker = \Faker\Factory::create();
        
        $merchantData = [
            'name' => $faker->name(),
            'email' => $faker->unique()->safeEmail(),
            'phone' => $faker->numerify('09########'),
            'phone_country_code' => '+95',
            'nrc' => $faker->randomElement([
                '12/ABCNA(N)123456', '13/DEFNA(N)234567', '14/GHINA(N)345678',
                '15/JKLNA(N)456789', '16/MNOBA(N)567890', '17/PQRMA(N)678901'
            ]),
            'nrc_images' => [
                'merchants/nrc_images/nrc_front_' . time() . '_' . uniqid() . '.jpg',
                'merchants/nrc_images/nrc_back_' . time() . '_' . uniqid() . '.jpg'
            ],
            'address' => $faker->address(),
            'age' => $faker->numberBetween(18, 65),
            'email_verified_at' => now(),
            'password' => Hash::make('Password123!@#'),
            'business_name' => $faker->company(),
            'registration_id' => $registrationId,
            'business_owner_name' => $faker->name(),
            'business_address' => $faker->address(),
            'business_registration_file' => 'merchants/business_files/document_' . $faker->unique()->numberBetween(10000, 99999) . '.pdf',
            'shop_name' => $faker->company(),
            'shop_logo' => $faker->optional(0.7)->passthrough('merchants/shop_logos/logo_' . $faker->unique()->numberBetween(100, 200) . '.jpg'),
            'shop_banner' => $faker->optional(0.6)->passthrough('merchants/shop_banners/banner_' . $faker->unique()->numberBetween(100, 200) . '.jpg'),
            'shop_slug' => Str::slug($faker->company()) . '-' . $faker->unique()->numberBetween(10000, 99999),
            'shop_description' => $faker->paragraph(),
            'shop_phone' => $faker->numerify('09########'),
            'shop_email' => $faker->companyEmail(),
            'product_type' => $faker->randomElement(['Electronics', 'Fashion', 'Home & Garden', 'Beauty & Health', 'Sports', 'Toys', 'Food', 'Books', 'Automotive', 'Other']),
            'product_category' => [$faker->randomElement(['electronics', 'fashion', 'home', 'beauty', 'sports', 'toys', 'food', 'books', 'automotive', 'other'])],
            'target_audience' => $faker->randomElement([
                ['male'],
                ['female'],
                ['kids'],
                ['male', 'female'],
            ]),
            'target_age' => $faker->randomElement([
                ['20-40', '40-60'],
                ['10-20', '20-40'],
                ['20-40'],
            ]),
            'estimated_monthly_revenue' => $faker->randomElement([
                ['2500000'],
                ['5000000'],
                ['7500000'],
                ['10000000'],
            ]),
            'estimated_product_quantity' => $faker->numberBetween(10, 1000),
            'status' => 'approved',
            'is_featured' => $faker->boolean(20),
        ];

        // Apply type-specific modifications
        if ($type === 'electronics') {
            $merchantData['product_type'] = 'Electronics';
            $merchantData['product_category'] = ['electronics'];
        } elseif ($type === 'fashion') {
            $merchantData['product_type'] = 'Fashion';
            $merchantData['product_category'] = ['fashion'];
            $merchantData['target_audience'] = ['female'];
        } elseif ($type === 'food') {
            $merchantData['product_type'] = 'Food & Beverages';
            $merchantData['product_category'] = ['food'];
        } elseif ($type === 'highRevenue') {
            $merchantData['estimated_monthly_revenue'] = ['10000000', 'above_10m'];
            $merchantData['estimated_product_quantity'] = $faker->numberBetween(500, 2000);
        } elseif ($type === 'pending') {
            $merchantData['status'] = 'pending';
            $merchantData['email_verified_at'] = null;
        }

        $merchant = Merchant::create($merchantData);
        $merchant->assignRole('merchant');
    }
}