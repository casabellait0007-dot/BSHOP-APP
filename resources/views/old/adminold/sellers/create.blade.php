(<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('usertype')->default('user');
            $table->string('phone')->nullable();
            $table->string('phone_country_code')->nullable()->default('+95');
            $table->text('address')->nullable();
            $table->string('image')->nullable(); // Add this line
            $table->timestamp('email_verified_at')->nullable();
            // $table->timestamp('phone_verified_at')->nullable();
            // $table->string('otp')->nullable();
            // $table->timestamp('otp_expires_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedTinyInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->integer('total_jobs');
            $table->integer('pending_jobs');
            $table->integer('failed_jobs');
            $table->longText('failed_job_ids');
            $table->mediumText('options')->nullable();
            $table->integer('cancelled_at')->nullable();
            $table->integer('created_at');
            $table->integer('finished_at')->nullable();
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $teams = config('permission.teams');
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $pivotRole = $columnNames['role_pivot_key'] ?? 'role_id';
        $pivotPermission = $columnNames['permission_pivot_key'] ?? 'permission_id';

        throw_if(empty($tableNames), new Exception('Error: config/permission.php not loaded. Run [php artisan config:clear] and try again.'));
        throw_if($teams && empty($columnNames['team_foreign_key'] ?? null), new Exception('Error: team_foreign_key on config/permission.php not loaded. Run [php artisan config:clear] and try again.'));

        Schema::create($tableNames['permissions'], static function (Blueprint $table) {
            // $table->engine('InnoDB');
            $table->bigIncrements('id'); // permission id
            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
            $table->timestamps();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create($tableNames['roles'], static function (Blueprint $table) use ($teams, $columnNames) {
            // $table->engine('InnoDB');
            $table->bigIncrements('id'); // role id
            if ($teams || config('permission.testing')) { // permission.testing is a fix for sqlite testing
                $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();
                $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');
            }
            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)
            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);
            $table->timestamps();
            if ($teams || config('permission.testing')) {
                $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
            } else {
                $table->unique(['name', 'guard_name']);
            }
        });

        Schema::create($tableNames['model_has_permissions'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotPermission, $teams) {
            $table->unsignedBigInteger($pivotPermission);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            } else {
                $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            }

        });

        Schema::create($tableNames['model_has_roles'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotRole, $teams) {
            $table->unsignedBigInteger($pivotRole);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            } else {
                $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            }
        });

        Schema::create($tableNames['role_has_permissions'], static function (Blueprint $table) use ($tableNames, $pivotRole, $pivotPermission) {
            $table->unsignedBigInteger($pivotPermission);
            $table->unsignedBigInteger($pivotRole);

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');

            $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
        });

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not found and defaults could not be merged. Please publish the package configuration before proceeding, or drop the tables manually.');
        }

        Schema::drop($tableNames['role_has_permissions']);
        Schema::drop($tableNames['model_has_roles']);
        Schema::drop($tableNames['model_has_permissions']);
        Schema::drop($tableNames['roles']);
        Schema::drop($tableNames['permissions']);
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
    }
};
,<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('url')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('categories');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('url')->nullable();
            $table->string('image')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('brands')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('stock')->default(0);
            $table->string('product_code')->unique();
            $table->decimal('regular_price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('weight_unit')->default('kg');
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->decimal('length', 10, 2)->nullable();
            $table->string('barcode')->nullable();
            
            // Correct foreign keys
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('value'); // Changed from description to value
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('image_url');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('related_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('related_product_id')->constrained('products')->onDelete('cascade');
            $table->timestamps();
            
            // Remove the category_id foreign key
            // $table->foreignId('category_id')->constrained();
            
            // Add unique constraint to prevent duplicates
            $table->unique(['product_id', 'related_product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('related_products');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->string('class');
            $table->string('name');
            $table->text('api_token')->nullable();
            $table->text('api_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('link');
            $table->foreignId('category_id')->nullable()->constrained();
            $table->foreignId('brand_id')->nullable()->constrained();
            $table->foreignId('product_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('urls');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->text('url')->nullable()->change();
        });
        
        Schema::table('brands', function (Blueprint $table) {
            $table->text('url')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('url', 255)->nullable()->change();
        });
        
        Schema::table('brands', function (Blueprint $table) {
            $table->string('url', 255)->nullable()->change();
        });
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Create pivot tables for many-to-many relationships
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['product_id', 'category_id']);
        });

        Schema::create('brand_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['product_id', 'brand_id']);
        });

        // Migrate existing data
        $products = \App\Models\Product::all();
        foreach ($products as $product) {
            if ($product->category_id) {
                DB::table('category_product')->insert([
                    'product_id' => $product->id,
                    'category_id' => $product->category_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            if ($product->brand_id) {
                DB::table('brand_product')->insert([
                    'product_id' => $product->id,
                    'brand_id' => $product->brand_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Remove old columns after data migration
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['brand_id']);
            $table->dropColumn(['category_id', 'brand_id']);
        });
    }

    public function down()
    {
        // Add back old columns
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->nullable()->constrained()->onDelete('cascade');
        });

        // Migrate data back
        $categoryProducts = DB::table('category_product')->get()->groupBy('product_id');
        $brandProducts = DB::table('brand_product')->get()->groupBy('product_id');
        
        foreach ($categoryProducts as $productId => $categories) {
            if ($firstCategory = $categories->first()) {
                DB::table('products')->where('id', $productId)->update([
                    'category_id' => $firstCategory->category_id
                ]);
            }
        }
        
        foreach ($brandProducts as $productId => $brands) {
            if ($firstBrand = $brands->first()) {
                DB::table('products')->where('id', $productId)->update([
                    'brand_id' => $firstBrand->brand_id
                ]);
            }
        }

        // Drop pivot tables
        Schema::dropIfExists('brand_product');
        Schema::dropIfExists('category_product');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('session_id')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'session_id']);
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2);
            $table->json('attributes')->nullable();
            $table->timestamps();
            
            $table->unique(['cart_id', 'product_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive', 'draft'])->default('active');
            $table->boolean('is_featured')->default(false);
            $table->integer('view_count')->default(0);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->enum('status', ['active', 'inactive'])->default('active');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_featured', 'view_count']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable();
            $table->string('facebook_id')->nullable();
            $table->string('provider')->nullable(); // 'google', 'facebook'
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'facebook_id', 'provider']);
        });
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('usertype')->default('admin');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('shop_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('shop_slug')->unique();
            $table->text('shop_description')->nullable();
            $table->string('shop_logo')->nullable();
            $table->string('shop_banner')->nullable();
            $table->string('shop_address')->nullable();
            $table->string('shop_phone')->nullable();
            $table->string('shop_email')->nullable();
            $table->json('shop_social_links')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('total_products')->default(0);
            $table->integer('total_orders')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('vendor_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('vendor_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('vendor_notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);
            $table->dropColumn(['vendor_id', 'vendor_status', 'vendor_notes']);
        });
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
,	<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->unique()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};,<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('name')->after('shop_name')->nullable();
            $table->string('phone')->after('email')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn(['name', 'phone']);
        });
    }
};,<?php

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



,<?php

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
},<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MainCategoriesSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Electronics',
                'description' => 'Electronic devices and gadgets',
                'url' => 'https://example.com/categories/electronics',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Clothing',
                'description' => 'Fashion and apparel',
                'url' => 'https://example.com/categories/clothing',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Home & Kitchen',
                'description' => 'Home appliances and kitchenware',
                'url' => 'https://example.com/categories/home-kitchen',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Books',
                'description' => 'Books and educational materials',
                'url' => 'https://example.com/categories/books',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Sports',
                'description' => 'Sports equipment and accessories',
                'url' => 'https://example.com/categories/sports',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Furniture',
                'description' => 'Home and office furniture',
                'url' => 'https://example.com/categories/furniture',
                'image' => null,
                'parent_id' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        DB::table('categories')->insert($categories);
    }
},<?php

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
},<?php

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
},<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run()
    {
        // Clear existing products first to avoid duplicates
        DB::table('products')->delete();

        // Get category IDs by name
        $smartphonesCategory = Category::where('name', 'Smartphones')->first();
        $laptopsCategory = Category::where('name', 'Laptops')->first();
        $mensFashionCategory = Category::where('name', "Men's Fashion")->first();
        $kitchenwareCategory = Category::where('name', 'Kitchenware')->first();
        $fitnessCategory = Category::where('name', 'Fitness Equipment')->first();
        $furnitureCategory = Category::where('name', 'Furniture')->first();

        // Get brand IDs by name
        $samsungMobileBrand = Brand::where('name', 'Samsung Mobile')->first();
        $appleIphoneBrand = Brand::where('name', 'Apple iPhone')->first();
        $appleMacBrand = Brand::where('name', 'Apple Mac')->first();
        $nikeRunningBrand = Brand::where('name', 'Nike Running')->first();
        $ikeaBrand = Brand::where('name', 'IKEA')->first();

        $products = [
            [
                'name' => 'Samsung Galaxy S23 Ultra',
                'slug' => 'samsung-galaxy-s23-ultra',
                'description' => 'Latest Samsung flagship smartphone with S Pen and advanced camera system',
                'stock' => 50,
                'product_code' => 'SGS23U-512-BLK',
                'regular_price' => 1199.99,
                'sale_price' => 1099.99,
                'weight' => 0.234,
                'weight_unit' => 'kg',
                'width' => 7.8,
                'height' => 16.3,
                'length' => 0.9,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'iPhone 15 Pro',
                'slug' => 'iphone-15-pro',
                'description' => 'Apple iPhone 15 Pro with titanium design and A17 Pro chip',
                'stock' => 75,
                'product_code' => 'IP15P-256-TIT',
                'regular_price' => 999.99,
                'sale_price' => 949.99,
                'weight' => 0.187,
                'weight_unit' => 'kg',
                'width' => 7.1,
                'height' => 14.8,
                'length' => 0.8,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'MacBook Pro 16-inch',
                'slug' => 'macbook-pro-16-inch',
                'description' => 'Apple MacBook Pro with M3 Pro chip for professional work',
                'stock' => 25,
                'product_code' => 'MBP16-1TB-SLV',
                'regular_price' => 2499.99,
                'sale_price' => 2399.99,
                'weight' => 2.15,
                'weight_unit' => 'kg',
                'width' => 35.8,
                'height' => 24.6,
                'length' => 1.7,
                'status' => 'active',
                'is_featured' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Nike Air Max 270',
                'slug' => 'nike-air-max-270',
                'description' => 'Comfortable running shoes with Air Max technology',
                'stock' => 100,
                'product_code' => 'NAM270-BLK-10',
                'regular_price' => 150.00,
                'sale_price' => 129.99,
                'weight' => 0.8,
                'weight_unit' => 'kg',
                'width' => 25.0,
                'height' => 10.0,
                'length' => 15.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Stainless Steel Cookware Set',
                'slug' => 'stainless-steel-cookware-set',
                'description' => '10-piece stainless steel cookware set for professional cooking',
                'stock' => 30,
                'product_code' => 'CKWSET-10-SS',
                'regular_price' => 299.99,
                'sale_price' => 249.99,
                'weight' => 8.5,
                'weight_unit' => 'kg',
                'width' => 40.0,
                'height' => 30.0,
                'length' => 35.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Yoga Mat Premium',
                'slug' => 'yoga-mat-premium',
                'description' => 'High-quality non-slip yoga mat for exercise and meditation',
                'stock' => 80,
                'product_code' => 'YOGAMAT-P-BLU',
                'regular_price' => 49.99,
                'sale_price' => 39.99,
                'weight' => 1.2,
                'weight_unit' => 'kg',
                'width' => 60.0,
                'height' => 180.0,
                'length' => 0.6,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Office Desk Ergonomic',
                'slug' => 'office-desk-ergonomic',
                'description' => 'Adjustable height office desk for comfortable working',
                'stock' => 15,
                'product_code' => 'DESK-ERG-BRN',
                'regular_price' => 399.99,
                'sale_price' => 349.99,
                'weight' => 25.0,
                'weight_unit' => 'kg',
                'width' => 120.0,
                'height' => 75.0,
                'length' => 60.0,
                'status' => 'active',
                'is_featured' => false,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Create products first
        foreach ($products as $productData) {
            // Create the product
            $product = Product::create($productData);

            // Attach categories and brands based on product type
            switch ($productData['name']) {
                case 'Samsung Galaxy S23 Ultra':
                    $product->categories()->attach($smartphonesCategory->id);
                    $product->brands()->attach($samsungMobileBrand->id);
                    break;
                case 'iPhone 15 Pro':
                    $product->categories()->attach($smartphonesCategory->id);
                    $product->brands()->attach($appleIphoneBrand->id);
                    break;
                case 'MacBook Pro 16-inch':
                    $product->categories()->attach($laptopsCategory->id);
                    $product->brands()->attach($appleMacBrand->id);
                    break;
                case 'Nike Air Max 270':
                    $product->categories()->attach($mensFashionCategory->id);
                    $product->brands()->attach($nikeRunningBrand->id);
                    break;
                case 'Stainless Steel Cookware Set':
                    $product->categories()->attach($kitchenwareCategory->id);
                    $product->brands()->attach($ikeaBrand->id);
                    break;
                case 'Yoga Mat Premium':
                    $product->categories()->attach($fitnessCategory->id);
                    $product->brands()->attach($nikeRunningBrand->id);
                    break;
                case 'Office Desk Ergonomic':
                    $product->categories()->attach($furnitureCategory->id);
                    $product->brands()->attach($ikeaBrand->id);
                    break;
            }
        }
    }
},<?php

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
},<?php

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
},<?php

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
},<?php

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
},<?php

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
},<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Admin;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserRolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $this->createPermissions();
        $this->createRoles();
        $this->assignPermissionsToRoles();
        $this->createUsers();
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
        ];

        foreach ($adminPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin'
            ]);
        }

        // Vendor guard permissions
        $vendorPermissions = [
            'view vendor dashboard',
            'manage vendor products',
            'manage vendor profile',
        ];

        foreach ($vendorPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'vendor'
            ]);
        }

        // Web guard permissions
        $webPermissions = [
            'view products',
            'purchase products',
            'view orders',
            'manage seller profile',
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
        Role::firstOrCreate(['name' => 'staff', 'guard_name' => 'admin']);

        // Vendor guard roles
        Role::firstOrCreate(['name' => 'vendor', 'guard_name' => 'vendor']);

        // Web guard roles
        Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
    }

    private function assignPermissionsToRoles(): void
    {
        // Give all admin permissions to super-admin role
        $superAdminRole = Role::where('name', 'super-admin')->where('guard_name', 'admin')->first();
        $allAdminPermissions = Permission::where('guard_name', 'admin')->get();
        $superAdminRole->givePermissionTo($allAdminPermissions);

        // Give permissions to admin role
        $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        $adminRole->givePermissionTo([
            'create role', 'view role', 'update role',
            'create permission', 'view permission',
            'create user', 'view user', 'update user',
            'create merchant', 'view merchant', 'update merchant', 'delete merchant', 'approve merchant',
            'create seller', 'view seller', 'update seller', 'delete seller',
            'create shopper', 'view shopper', 'update shopper', 'delete shopper'
        ]);

        // Give permissions to staff role
        $staffRole = Role::where('name', 'staff')->where('guard_name', 'admin')->first();
        $staffRole->givePermissionTo(['view user', 'view merchant', 'view seller', 'view shopper']);

        // Give permissions to vendor role
        $vendorRole = Role::where('name', 'vendor')->where('guard_name', 'vendor')->first();
        $vendorRole->givePermissionTo([
            'view vendor dashboard', 
            'manage vendor products', 
            'manage vendor profile'
        ]);

        // Give permissions to user role
        $userRole = Role::where('name', 'user')->where('guard_name', 'web')->first();
        $userRole->givePermissionTo(['view products', 'purchase products', 'view orders']);

        // Give permissions to seller role
        $sellerRole = Role::where('name', 'seller')->where('guard_name', 'web')->first();
        $sellerRole->givePermissionTo(['view products', 'purchase products', 'view orders', 'manage seller profile']);
    }

    private function createUsers(): void
    {
        // Create Admin Users
        $adminUser = Admin::firstOrCreate([
            'email' => 'casabellait0007@gmail.com'
        ], [
            'name' => 'Admin User',
            'email' => 'casabellait0007@gmail.com',
            'password' => Hash::make('password123!@#'),
            'usertype' => 'admin',
        ]);
        $adminUser->assignRole('admin');

        // Create Vendor Users
        $approvedVendor = Vendor::firstOrCreate([
            'email' => 'aungzawmoe933788@gmail.com',
        ], [
            'shop_name' => 'Tech Store',
            'name' => 'Aung Zaw Moe',
            'email' => 'aungzawmoe933788@gmail.com',
            'phone' => '09768900077',
            'password' => Hash::make('password123!@#'),
            'shop_slug' => 'tech-store',
            'shop_phone' => '1234567890',
            'shop_address' => '123 Vendor Street, City',
            'status' => 'approved',
        ]);
        $approvedVendor->assignRole('vendor');

        // Create Seller Users
        $sellerUser = User::firstOrCreate([
            'email' => 'seller@example.com',
        ], [
            'name' => 'Seller User',
            'email' => 'seller@example.com',
            'phone' => '9769000888',
            'phone_country_code' => '+95',
            'address' => '123 Seller Street, Seller City',
            'usertype' => 'seller',
            'password' => Hash::make('password'),
        ]);
        $sellerUser->assignRole('seller');

        // Create Shopper Users
        $shopperUser = User::firstOrCreate([
            'email' => 'shopper@example.com',
        ], [
            'name' => 'Shopper User',
            'email' => 'shopper@example.com',
            'phone' => '9769000999',
            'phone_country_code' => '+95',
            'address' => '456 Shopper Lane, Shopper Town',
            'usertype' => 'user',
            'password' => Hash::make('password'),
        ]);
        $shopperUser->assignRole('user');
    }
},<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
,<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;

use App\Http\Controllers\Buyer\Auth\BuyerAuthController;
use App\Http\Controllers\Buyer\Auth\BuyerEmailVerificationPromptController;
use App\Http\Controllers\Buyer\Auth\BuyerPasswordResetLinkController;
use App\Http\Controllers\Buyer\Auth\BuyerNewPasswordController;
use App\Http\Controllers\Buyer\Auth\BuyerConfirmablePasswordController;
use App\Http\Controllers\Merchant\Auth\MerchantAuthController;
use App\Http\Controllers\Admin\Auth\AdminAuthController;

use App\Http\Controllers\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\Buyer\ProfileController as BuyerProfileController;
use App\Http\Controllers\Buyer\CartController as BuyerCartController;
use App\Http\Controllers\Buyer\ProductController as BuyerProductController;
use App\Http\Controllers\Buyer\ShopController as BuyerShopController;

use App\Http\Controllers\Merchant\DashboardController as MerchantDashboardController;
use App\Http\Controllers\Merchant\ProductController as MerchantProductController;
use App\Http\Controllers\Merchant\CategoryController as MerchantCategoryController;
use App\Http\Controllers\Merchant\BrandController as MerchantBrandController;
use App\Http\Controllers\Merchant\OrderController as MerchantOrderController;
use App\Http\Controllers\Merchant\ProfileController as MerchantProfileController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\PermissionController as AdminPermissionController;
use App\Http\Controllers\Admin\MerchantController as AdminMerchantController;
use App\Http\Controllers\Admin\BuyerController as AdminBuyerController;
use App\Http\Controllers\Admin\SellerController as AdminSellerController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'home'])->name('home');

// Social Authentication Routes
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);
Route::get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback']);

// ==================== BUYER (SHOPPER) ROUTES ====================
Route::prefix('buyer')->group(function () {
    // Buyer Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('register', [BuyerAuthController::class, 'showRegistrationForm'])->name('buyer.register');
        Route::post('register', [BuyerAuthController::class, 'register']);
        Route::get('login', [BuyerAuthController::class, 'showLoginForm'])->name('buyer.login');
        Route::post('login', [BuyerAuthController::class, 'login']);
        
        // Password Reset
        Route::get('forgot-password', [BuyerPasswordResetLinkController::class, 'create'])->name('buyer.password.request');
        Route::post('forgot-password', [BuyerPasswordResetLinkController::class, 'store'])->name('buyer.password.email');
        Route::get('reset-password/{token}', [BuyerNewPasswordController::class, 'create'])->name('buyer.password.reset');
        Route::post('reset-password', [BuyerNewPasswordController::class, 'store'])->name('buyer.password.store');
    });

    // Success Page
    Route::get('success', [BuyerAuthController::class, 'success'])->name('buyer.success');

    // Email Verification Check Route
    Route::get('email-verification-check', [BuyerAuthController::class, 'checkEmailVerification'])
        ->name('buyer.verification.check');
        
    // Update Email Route
    Route::post('update-email', [BuyerAuthController::class, 'updateEmail'])
        ->name('buyer.verification.update-email');

    // Email Verification Routes - FIXED: Use Laravel's default route names
    Route::middleware(['auth'])->group(function () {
        // Email verification notice - USING DEFAULT LARAVEL ROUTE NAME
        Route::get('verify-email', [BuyerEmailVerificationPromptController::class, '__invoke'])
            ->name('verification.notice'); // Laravel default name
            
        // Email verification handler - USING DEFAULT LARAVEL ROUTE NAME
        Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify'); // Laravel default name - THIS FIXES THE ERROR

        // Resend verification email - USING DEFAULT LARAVEL ROUTE NAME
        Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('verification.send'); // Laravel default name

        // Logout route
        Route::post('logout', [BuyerAuthController::class, 'logout'])->name('buyer.logout');

        // Password Confirmation
        Route::get('confirm-password', [BuyerConfirmablePasswordController::class, 'show'])->name('buyer.password.confirm');
        Route::post('confirm-password', [BuyerConfirmablePasswordController::class, 'store']);
        Route::put('password', [PasswordController::class, 'update'])->name('buyer.password.update');
    });

    // Protected Buyer Routes (Verified Users Only)
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('dashboard', [BuyerDashboardController::class, 'index'])->name('buyer.dashboard');
        Route::get('profile', [BuyerProfileController::class, 'edit'])->name('buyer.profile.edit');
        Route::patch('profile', [BuyerProfileController::class, 'update'])->name('buyer.profile.update');
        
        // Buyer Cart Routes
        Route::prefix('cart')->name('buyer.cart.')->group(function () {
            Route::get('/', [BuyerCartController::class, 'index'])->name('index');
            Route::post('/add/{product}', [BuyerCartController::class, 'add'])->name('add');
            Route::post('/update/{product}', [BuyerCartController::class, 'update'])->name('update');
            Route::post('/remove/{product}', [BuyerCartController::class, 'remove'])->name('remove');
            Route::post('/clear', [BuyerCartController::class, 'clear'])->name('clear');
            Route::get('/summary', [BuyerCartController::class, 'getCartSummary'])->name('summary');
        });
    });
});

// ==================== MERCHANT (SELLER) ROUTES ====================
Route::prefix('merchant')->group(function () {
    // Merchant Auth Routes
    Route::middleware('guest:merchant')->group(function () {
        Route::get('register', [MerchantAuthController::class, 'showRegistrationForm'])->name('merchant.register');
        Route::post('register', [MerchantAuthController::class, 'register']);
        Route::get('login', [MerchantAuthController::class, 'showLoginForm'])->name('merchant.login');
        Route::post('login', [MerchantAuthController::class, 'login']);
    });

    // Review Page
    Route::get('review', [MerchantAuthController::class, 'review'])->name('merchant.review');

    // Protected Merchant Routes
    Route::middleware(['auth:merchant', 'merchant'])->group(function () {
        Route::get('dashboard', [MerchantDashboardController::class, 'index'])->name('merchant.dashboard');
        Route::get('profile', [MerchantProfileController::class, 'edit'])->name('merchant.profile');
        Route::post('profile', [MerchantProfileController::class, 'update'])->name('merchant.profile.update');
        
        // Product Catalog Management
        Route::resource('products', MerchantProductController::class);
        Route::resource('categories', MerchantCategoryController::class);
        Route::resource('brands', MerchantBrandController::class);
        
        // Orders
        Route::get('orders', [MerchantOrderController::class, 'index'])->name('merchant.orders.index');
        Route::get('orders/{order}', [MerchantOrderController::class, 'show'])->name('merchant.orders.show');
        Route::post('orders/{order}/status', [MerchantOrderController::class, 'updateStatus'])->name('merchant.orders.updateStatus');

        // Logout
        Route::post('logout', [MerchantAuthController::class, 'logout'])->name('merchant.logout');
    });
});

// ==================== MAIN (ADMIN) ROUTES ====================
Route::prefix('main')->group(function () {
    // Admin Auth Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('register', [AdminAuthController::class, 'showRegistrationForm'])->name('main.register');
        Route::post('register', [AdminAuthController::class, 'register']);
        Route::get('login', [AdminAuthController::class, 'showLoginForm'])->name('main.login');
        Route::post('login', [AdminAuthController::class, 'login']);
    });

    // Success Page
    Route::get('success', [AdminAuthController::class, 'success'])->name('main.success');

    // Protected Admin Routes
    Route::middleware(['auth:admin', 'admin'])->group(function () {
        Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('main.dashboard');
        
        // User Management
        Route::prefix('users')->name('main.users.')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::get('/create', [AdminUserController::class, 'create'])->name('create');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::get('/{user}', [AdminUserController::class, 'show'])->name('show');
            Route::get('/{user}/edit', [AdminUserController::class, 'edit'])->name('edit');
            Route::put('/{user}', [AdminUserController::class, 'update'])->name('update');
            Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
        });
        
        // Role & Permission Management
        Route::prefix('roles')->name('main.roles.')->group(function () {
            Route::get('/', [AdminRoleController::class, 'index'])->name('index');
            Route::get('/create', [AdminRoleController::class, 'create'])->name('create');
            Route::post('/', [AdminRoleController::class, 'store'])->name('store');
            Route::get('/{role}/edit', [AdminRoleController::class, 'edit'])->name('edit');
            Route::put('/{role}', [AdminRoleController::class, 'update'])->name('update');
            Route::delete('/{role}', [AdminRoleController::class, 'destroy'])->name('destroy');
            Route::get('/{role}/give-permissions', [AdminRoleController::class, 'addPermissionToRole'])->name('give-permissions');
            Route::put('/{role}/give-permissions', [AdminRoleController::class, 'givePermissionToRole'])->name('give-permissions-to-role');
        });
        
        Route::prefix('permissions')->name('main.permissions.')->group(function () {
            Route::get('/', [AdminPermissionController::class, 'index'])->name('index');
            Route::get('/create', [AdminPermissionController::class, 'create'])->name('create');
            Route::post('/', [AdminPermissionController::class, 'store'])->name('store');
            Route::get('/{permission}/edit', [AdminPermissionController::class, 'edit'])->name('edit');
            Route::put('/{permission}', [AdminPermissionController::class, 'update'])->name('update');
            Route::delete('/{permission}', [AdminPermissionController::class, 'destroy'])->name('destroy');
        });
        
        // Merchants Management
        Route::prefix('merchants')->name('main.merchants.')->group(function () {
            Route::get('/', [AdminMerchantController::class, 'index'])->name('index');
            Route::get('/create', [AdminMerchantController::class, 'create'])->name('create');
            Route::post('/', [AdminMerchantController::class, 'store'])->name('store');
            Route::get('/{merchant}', [AdminMerchantController::class, 'show'])->name('show');
            Route::get('/{merchant}/edit', [AdminMerchantController::class, 'edit'])->name('edit');
            Route::put('/{merchant}', [AdminMerchantController::class, 'update'])->name('update');
            Route::delete('/{merchant}', [AdminMerchantController::class, 'destroy'])->name('destroy');
            Route::post('/{merchant}/status', [AdminMerchantController::class, 'updateStatus'])->name('status');
        });
        
        // Buyers Management
        Route::prefix('buyers')->name('main.buyers.')->group(function () {
            Route::get('/', [AdminBuyerController::class, 'index'])->name('index');
            Route::get('/create', [AdminBuyerController::class, 'create'])->name('create');
            Route::post('/', [AdminBuyerController::class, 'store'])->name('store');
            Route::get('/{buyer}', [AdminBuyerController::class, 'show'])->name('show');
            Route::get('/{buyer}/edit', [AdminBuyerController::class, 'edit'])->name('edit');
            Route::put('/{buyer}', [AdminBuyerController::class, 'update'])->name('update');
            Route::delete('/{buyer}', [AdminBuyerController::class, 'destroy'])->name('destroy');
        });

        // Sellers Management
        Route::prefix('sellers')->name('main.sellers.')->group(function () {
            Route::get('/', [AdminSellerController::class, 'index'])->name('index');
            Route::get('/create', [AdminSellerController::class, 'create'])->name('create');
            Route::post('/', [AdminSellerController::class, 'store'])->name('store');
            Route::get('/{seller}', [AdminSellerController::class, 'show'])->name('show');
            Route::get('/{seller}/edit', [AdminSellerController::class, 'edit'])->name('edit');
            Route::put('/{seller}', [AdminSellerController::class, 'update'])->name('update');
            Route::delete('/{seller}', [AdminSellerController::class, 'destroy'])->name('destroy');
        });

        // Product Management
        Route::resource('products', AdminProductController::class);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('brands', AdminBrandController::class);

        // Logout
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('main.logout');
    });
});

// Public Shop Routes (accessible to all)
Route::get('/shop', [BuyerShopController::class, 'index'])->name('shop.index');
Route::post('/shop/filter', [BuyerShopController::class, 'filterProducts'])->name('shop.filter');
Route::get('/products', [BuyerProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [BuyerProductController::class, 'show'])->name('products.show');
Route::get('/products/category/{category:slug}', [BuyerProductController::class, 'byCategory'])->name('products.byCategory');,<?php

return [
    'defaults' => [
        'guard' => 'web',
        'passwords' => 'users',
    ],

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
        'merchant' => [
            'driver' => 'session',
            'provider' => 'merchants',
        ],
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class,
        ],
        'merchants' => [
            'driver' => 'eloquent',
            'model' => App\Models\Vendor::class,
        ],
        'admins' => [
            'driver' => 'eloquent',
            'model' => App\Models\Admin::class,
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'merchants' => [
            'provider' => 'merchants',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,
];,    <?php

    use Illuminate\Foundation\Application;
    use Illuminate\Foundation\Configuration\Exceptions;
    use Illuminate\Foundation\Configuration\Middleware;

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            web: __DIR__.'/../routes/web.php',
            commands: __DIR__.'/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'admin' => \App\Http\Middleware\AdminMiddleware::class,
                'merchant' => \App\Http\Middleware\MerchantMiddleware::class,
                // 'vendor' => \App\Http\Middleware\VendorMiddleware::class,
                'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
                'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
                'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class, 
                'verified.phone' => \App\Http\Middleware\EnsurePhoneIsVerified::class,
                'DNS1D' => Milon\Barcode\Facades\DNS1DFacade::class,
                'DNS2D' => Milon\Barcode\Facades\DNS2DFacade::class,   
            ]);
        })
        ->withExceptions(function (Exceptions $exceptions) {
            //
        })->create();
,<?php

return [
    App\Providers\AppServiceProvider::class,
    Spatie\Permission\PermissionServiceProvider::class,
    Milon\Barcode\BarcodeServiceProvider::class,

    // Add these if not exists
    Intervention\Image\ImageServiceProvider::class,
    Laravel\Socialite\SocialiteServiceProvider::class,
];
,<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use HasRoles;

    protected $guard = 'admin';

    protected $fillable = [
        'name', 'email', 'password', 'usertype'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $table = 'brands';
    
    protected $fillable = [
        'name', 
        'description', 
        'url', 
        'image', 
        'parent_id',
        'status'
    ];

    protected $attributes = [
        'status' => 'active'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['is_main_brand'];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Brand::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Brand::class, 'parent_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'brand_product');
    }

    // Accessors & Mutators
    public function getIsMainBrandAttribute()
    {
        return is_null($this->parent_id);
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        return asset('storage/' . $this->image);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d M Y');
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at->format('d M Y');
    }

    // Helper methods
    public function getAllDescendants()
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        
        return $descendants;
    }

    public function hasProducts()
    {
        return $this->products()->count() > 0;
    }

    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // Scopes
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSub($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    // Boot method for model events
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($brand) {
            if (empty($brand->url)) {
                $brand->url = $brand->generateAutoUrl();
            }
        });

        static::deleting(function ($brand) {
            if ($brand->children()->count() > 0) {
                throw new \Exception('Cannot delete brand with sub-brands.');
            }
            
            if ($brand->products()->count() > 0) {
                throw new \Exception('Cannot delete brand with associated products.');
            }

            if ($brand->image) {
                \Storage::disk('public')->delete($brand->image);
            }
        });
    }

    // Generate automatic URL for brand
    public function generateAutoUrl()
    {
        $baseUrl = 'https://bshop.com/brand/';
        
        if ($this->parent_id) {
            $parentBrand = Brand::find($this->parent_id);
            if ($parentBrand) {
                $baseUrl .= Str::slug($parentBrand->name) . '/';
            }
        }
        
        $slug = Str::slug($this->name);
        $url = $baseUrl . $slug;
        
        $counter = 1;
        $originalUrl = $url;
        
        while (Brand::where('url', $url)->where('id', '!=', $this->id)->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
        }
        
        return $url;
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    public function getTotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }

    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }

    // New method to calculate percentage changes
    public function getPercentageChange($oldTotal, $newTotal)
    {
        if ($oldTotal == 0) return 0;
        
        return (($newTotal - $oldTotal) / $oldTotal) * 100;
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = ['cart_id', 'product_id', 'quantity', 'price', 'attributes'];

    protected $casts = [
        'attributes' => 'array',
        'price' => 'decimal:2',
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categories';
    
    protected $fillable = [
        'name', 
        'description', 
        'url', 
        'image', 
        'parent_id',
        'status'
    ];

    protected $attributes = [
        'status' => 'active'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = ['is_main_category'];

    // Relationships
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'category_product');
    }

    // Accessors & Mutators
    public function getIsMainCategoryAttribute()
    {
        return is_null($this->parent_id);
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        return asset('storage/' . $this->image);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d M Y');
    }

    public function getFormattedUpdatedAtAttribute()
    {
        return $this->updated_at->format('d M Y');
    }

    // Helper methods
    public function getAllDescendants()
    {
        $descendants = collect();
        
        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getAllDescendants());
        }
        
        return $descendants;
    }

    public function hasProducts()
    {
        return $this->products()->count() > 0;
    }

    public function hasChildren()
    {
        return $this->children()->count() > 0;
    }

    // Scopes
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeSub($query)
    {
        return $query->whereNotNull('parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
    }

    // Boot method for model events
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            if (empty($category->url)) {
                $category->url = $category->generateAutoUrl();
            }
        });

        static::deleting(function ($category) {
            if ($category->children()->count() > 0) {
                throw new \Exception('Cannot delete category with sub-categories.');
            }
            
            if ($category->products()->count() > 0) {
                throw new \Exception('Cannot delete category with associated products.');
            }

            if ($category->image) {
                \Storage::disk('public')->delete($category->image);
            }
        });
    }

    // Generate automatic URL for category
    public function generateAutoUrl()
    {
        $baseUrl = 'https://bshop.com/category/';
        
        if ($this->parent_id) {
            $parentCategory = Category::find($this->parent_id);
            if ($parentCategory) {
                $baseUrl .= Str::slug($parentCategory->name) . '/';
            }
        }
        
        $slug = Str::slug($this->name);
        $url = $baseUrl . $slug;
        
        $counter = 1;
        $originalUrl = $url;
        
        while (Category::where('url', $url)->where('id', '!=', $this->id)->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
        }
        
        return $url;
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'stock', 'product_code', 
        'regular_price', 'sale_price', 'weight', 'weight_unit',
        'width', 'height', 'length', 'status', 'is_featured',
        'vendor_id', 'vendor_status', 'vendor_notes'
    ];

    protected $casts = [
        'regular_price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'length' => 'decimal:2',
        'is_featured' => 'boolean',
    ];

    // Categories relationship (many-to-many)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_product');
    }

    // Brands relationship (many-to-many)
    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'brand_product');
    }

    // Attributes relationship
    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    // Images relationship
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Vendor relationship
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    // Related products
    public function relatedProducts()
    {
        return $this->belongsToMany(Product::class, 'related_products', 'product_id', 'related_product_id');
    }

    // Get primary image
    public function getPrimaryImageAttribute()
    {
        return $this->images->first()->image_url ?? '/images/default-product.png';
    }

    // Check if product is on sale
    public function getIsOnSaleAttribute()
    {
        return !is_null($this->sale_price) && $this->sale_price < $this->regular_price;
    }

    // Get discount percentage
    public function getDiscountPercentageAttribute()
    {
        if (!$this->is_on_sale) return 0;
        
        return round((($this->regular_price - $this->sale_price) / $this->regular_price) * 100);
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductAttribute extends Model
{
    protected $fillable = ['product_id', 'name', 'value'];
    
    protected $table = 'product_attributes';

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';
    protected $fillable = ['product_id', 'image_url'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
,<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RelatedProduct extends Model
{
    protected $fillable = ['product_id', 'related_product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function relatedProduct()
    {
        return $this->belongsTo(Product::class, 'related_product_id');
    }

    // Remove the category relationship as it's not needed
    // public function category()
    // {
    //     return $this->belongsTo(Category::class);
    // }
},<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    protected $table = 'shippings';
    protected $fillable = ['class', 'name', 'api_token', 'api_link'];

}
,<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $table = 'urls';
    protected $fillable = ['name', 'link', 'category_id', 'brand_id', 'product_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
,<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, HasRoles;

    protected $guard = 'web';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'phone_country_code',
        'address',
        'image',
        'google_id',
        'facebook_id',
        'provider'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/users/' . $this->image) : asset('images/default-user.png');
    }


    // // Accessor for image URL - FIXED VERSION
    // public function getImageUrlAttribute()
    // {
    //     if ($this->image) {
    //         // Check if image exists in storage
    //         if (Storage::disk('public')->exists('users/' . $this->image)) {
    //             return asset('storage/users/' . $this->image);
    //         }
    //         // If file doesn't exist in storage, return default
    //         return asset('admincsss/assets/img/profile.jpg');
    //     }
    //     return asset('admincsss/assets/img/profile.jpg');
    // }

    
    // // Helper method to check if image exists
    // public function getImageExistsAttribute()
    // {
    //     return $this->image && Storage::disk('public')->exists('users/' . $this->image);
    // }
},<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;

class Vendor extends Authenticatable
{
    use HasRoles;

    protected $guard = 'vendor';

    protected $fillable = [
        'shop_name', 'name', 'email', 'phone', 'password', 'shop_slug', 
        'shop_description', 'shop_logo', 'shop_banner', 'shop_address', 
        'shop_phone', 'shop_email', 'status', 'admin_notes', 'is_featured', 
        'rating', 'total_products', 'total_orders'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'shop_social_links' => 'array',
        'is_featured' => 'boolean',
        'rating' => 'decimal:2'
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function approvedProducts()
    {
        return $this->hasMany(Product::class)->where('vendor_status', 'approved');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getShopLogoUrlAttribute()
    {
        return $this->shop_logo ? asset('storage/vendors/' . $this->shop_logo) : asset('images/default-shop.png');
    }

    public function getShopBannerUrlAttribute()
    {
        return $this->shop_banner ? asset('storage/vendors/' . $this->shop_banner) : asset('images/default-banner.jpg');
    }
},<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\CartService;
use App\Models\Category;
use Exception;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register()
    {
        $this->app->singleton(CartService::class, function ($app) {
            return new CartService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Use Bootstrap 5 pagination styles
        Paginator::useBootstrapFive();

        // Share cart data with all views with error handling
        View::composer('*', function ($view) {
            try {
                $cartService = app(CartService::class);
                $cart = $cartService->getCart();
                $view->with('cart', $cart);
            } catch (Exception $e) {
                // Log the error and provide a fallback
                \Log::error('Error sharing cart data: ' . $e->getMessage());
                
                // Create an empty cart object to prevent errors
                $view->with('cart', (object) [
                    'items' => collect(),
                    'total' => 0,
                    'total_items' => 0
                ]);
            }
        });

        // Share popular categories with all views
        View::composer('*', function ($view) {
            try {
                $popularCategories = Category::whereNull('parent_id')
                    ->where('status', 'active')
                    ->withCount(['products' => function ($query) {
                        $query->where('stock', '>', 0)
                              ->where('status', 'active');
                    }])
                    ->orderBy('products_count', 'desc')
                    ->take(8)
                    ->get();
                    
                $view->with('popularCategories', $popularCategories);
            } catch (Exception $e) {
                \Log::error('Error sharing categories: ' . $e->getMessage());
                $view->with('popularCategories', collect());
            }
        });
    }
},<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = $this->getOrCreateCart();
    }

    public function getOrCreateCart()
    {
        try {
            if (Auth::check()) {
                return Cart::firstOrCreate([
                    'user_id' => Auth::id()
                ], [
                    'session_id' => null
                ]);
            } else {
                $sessionId = session()->get('cart_session_id');
                if (!$sessionId) {
                    $sessionId = Str::uuid();
                    session()->put('cart_session_id', $sessionId);
                }

                return Cart::firstOrCreate([
                    'session_id' => $sessionId,
                    'user_id' => null
                ]);
            }
        } catch (\Exception $e) {
            // Return a fallback cart object
            return new Cart();
        }
    }

    public function getCart()
    {
        try {
            if ($this->cart->exists) {
                return $this->cart->load(['items.product.images']);
            }
            
            // Return empty cart structure
            return (object) [
                'items' => collect(),
                'total' => 0,
                'total_items' => 0
            ];
        } catch (\Exception $e) {
            \Log::error('Error getting cart: ' . $e->getMessage());
            
            return (object) [
                'items' => collect(),
                'total' => 0,
                'total_items' => 0
            ];
        }
    }

    public function addItem(Product $product, $quantity = 1, $attributes = [])
    {
        DB::transaction(function () use ($product, $quantity, $attributes) {
            $existingItem = $this->cart->items()
                ->where('product_id', $product->id)
                ->first();

            $price = $product->sale_price ?: $product->regular_price;

            if ($existingItem) {
                $existingItem->update([
                    'quantity' => $existingItem->quantity + $quantity,
                    'attributes' => $attributes ?: $existingItem->attributes
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $this->cart->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'attributes' => $attributes
                ]);
            }
        });

        return $this->getCart();
    }

    public function updateItem($productId, $quantity)
    {
        DB::transaction(function () use ($productId, $quantity) {
            $item = $this->cart->items()
                ->where('product_id', $productId)
                ->first();

            if ($item) {
                if ($quantity > 0) {
                    $item->update(['quantity' => $quantity]);
                } else {
                    $item->delete();
                }
            }
        });

        return $this->getCart();
    }

    public function removeItem($productId)
    {
        DB::transaction(function () use ($productId) {
            $this->cart->items()
                ->where('product_id', $productId)
                ->delete();
        });

        return $this->getCart();
    }

    public function clear()
    {
        DB::transaction(function () {
            $this->cart->items()->delete();
        });

        return $this->getCart();
    }

    public function getTotalItems()
    {
        return $this->cart->items->sum('quantity');
    }

    public function getTotal()
    {
        return $this->cart->total;
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.template.dashboard'); // or your view path
    }
}
,<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    // Remove the constructor entirely
    // public function __construct()
    // {
    //     $this->middleware('auth:admin');
    //     $this->middleware('admin');
    // }

    public function index()
    {
        $roles = Role::paginate(5);
        return view('admin.role.index', ['roles' => $roles]);
    }

    public function create()
    {
        return view('admin.role.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:roles,name'
            ]
        ]);

        Role::create([
            'name' => $request->name
        ]);

        return redirect('main/roles')->with('status','Role Created Successfully');
    }

    public function edit(Role $role)
    {
        return view('admin.role.edit',[
            'role' => $role
        ]);
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:roles,name,'.$role->id
            ]
        ]);

        $role->update([
            'name' => $request->name
        ]);

        return redirect('main/roles')->with('status','Role Updated Successfully');
    }

    public function destroy($roleId)
    {
        $role = Role::find($roleId);
        $role->delete();
        return redirect('main/roles')->with('status','Role Deleted Successfully');
    }

    public function addPermissionToRole($roleId)
    {
        $permissions = Permission::get();
        $role = Role::findOrFail($roleId);
        $rolePermissions = DB::table('role_has_permissions')
                                ->where('role_has_permissions.role_id', $role->id)
                                ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
                                ->all();

        return view('admin.role.add-permissions', [
            'role' => $role,
            'permissions' => $permissions,
            'rolePermissions' => $rolePermissions
        ]);
    }

    public function givePermissionToRole(Request $request, $roleId)
    {
        $request->validate([
            'permission' => 'required'
        ]);

        $role = Role::findOrFail($roleId);
        $role->syncPermissions($request->permission);

        return redirect()->back()->with('status','Permissions added to role');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    // Remove the constructor entirely
    // public function __construct()
    // {
    //     $this->middleware('auth:admin');
    //     $this->middleware('admin');
    // }

    public function index()
    {
        $permissions = Permission::paginate(5);
        return view('admin.permission.index', ['permissions' => $permissions]);
    }

    public function create()
    {
        return view('admin.permission.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:permissions,name'
            ]
        ]);

        Permission::create([
            'name' => $request->name
        ]);

        return redirect('main/permissions')->with('status','Permission Created Successfully');
    }

    public function edit(Permission $permission)
    {
        return view('admin.permission.edit', ['permission' => $permission]);
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'unique:permissions,name,'.$permission->id
            ]
        ]);

        $permission->update([
            'name' => $request->name
        ]);

        return redirect('main/permissions')->with('status','Permission Updated Successfully');
    }

    public function destroy($permissionId)
    {
        $permission = Permission::find($permissionId);
        $permission->delete();
        return redirect('main/permissions')->with('status','Permission Deleted Successfully');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class MerchantController extends Controller
{
    public function index()
    {
        $merchants = Vendor::withCount('products')->paginate(10);
        return view('admin.merchants.index', compact('merchants'));
    }

    public function create()
    {
        return view('admin.merchants.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'shop_slug' => 'required|string|unique:vendors,shop_slug',
            'shop_description' => 'nullable|string',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_address' => 'required|string|max:500',
            'shop_phone' => 'required|string|max:20',
            'shop_email' => 'required|email',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        $merchantData = [
            'shop_name' => $request->shop_name,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'shop_slug' => $request->shop_slug,
            'shop_description' => $request->shop_description,
            'shop_address' => $request->shop_address,
            'shop_phone' => $request->shop_phone,
            'shop_email' => $request->shop_email,
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'is_featured' => $request->has('is_featured'),
        ];

        // Handle shop logo upload
        if ($request->hasFile('shop_logo')) {
            $logo = $request->file('shop_logo');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/merchants/logos', $logoName);
            $merchantData['shop_logo'] = 'merchants/logos/' . $logoName;
        }

        // Handle shop banner upload
        if ($request->hasFile('shop_banner')) {
            $banner = $request->file('shop_banner');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->storeAs('public/merchants/banners', $bannerName);
            $merchantData['shop_banner'] = 'merchants/banners/' . $bannerName;
        }

        $merchant = Vendor::create($merchantData);
        $merchant->assignRole('vendor');

        return redirect()->route('main.merchants.index')->with('success', 'Merchant created successfully.');
    }

    public function show(Vendor $merchant)
    {
        $merchant->load(['products' => function($query) {
            $query->with(['categories', 'brands', 'images']);
        }]);
        return view('admin.merchants.show', compact('merchant'));
    }

    public function edit(Vendor $merchant)
    {
        return view('admin.merchants.edit', compact('merchant'));
    }

    public function update(Request $request, Vendor $merchant)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $merchant->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'shop_slug' => 'required|string|unique:vendors,shop_slug,' . $merchant->id,
            'shop_description' => 'nullable|string',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_address' => 'required|string|max:500',
            'shop_phone' => 'required|string|max:20',
            'shop_email' => 'required|email',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        $merchantData = [
            'shop_name' => $request->shop_name,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'shop_slug' => $request->shop_slug,
            'shop_description' => $request->shop_description,
            'shop_address' => $request->shop_address,
            'shop_phone' => $request->shop_phone,
            'shop_email' => $request->shop_email,
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
            'is_featured' => $request->has('is_featured'),
        ];

        if ($request->filled('password')) {
            $merchantData['password'] = Hash::make($request->password);
        }

        // Handle shop logo upload
        if ($request->hasFile('shop_logo')) {
            // Delete old logo
            if ($merchant->shop_logo && Storage::exists('public/' . $merchant->shop_logo)) {
                Storage::delete('public/' . $merchant->shop_logo);
            }
            
            $logo = $request->file('shop_logo');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/merchants/logos', $logoName);
            $merchantData['shop_logo'] = 'merchants/logos/' . $logoName;
        }

        // Handle shop banner upload
        if ($request->hasFile('shop_banner')) {
            // Delete old banner
            if ($merchant->shop_banner && Storage::exists('public/' . $merchant->shop_banner)) {
                Storage::delete('public/' . $merchant->shop_banner);
            }
            
            $banner = $request->file('shop_banner');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->storeAs('public/merchants/banners', $bannerName);
            $merchantData['shop_banner'] = 'merchants/banners/' . $bannerName;
        }

        $merchant->update($merchantData);

        return redirect()->route('main.merchants.index')->with('success', 'Merchant updated successfully.');
    }

    public function destroy(Vendor $merchant)
    {
        // Delete logo and banner
        if ($merchant->shop_logo && Storage::exists('public/' . $merchant->shop_logo)) {
            Storage::delete('public/' . $merchant->shop_logo);
        }
        if ($merchant->shop_banner && Storage::exists('public/' . $merchant->shop_banner)) {
            Storage::delete('public/' . $merchant->shop_banner);
        }

        $merchant->delete();

        return redirect()->route('main.merchants.index')->with('success', 'Merchant deleted successfully.');
    }

    public function updateStatus(Request $request, Vendor $merchant)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $merchant->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        return redirect()->back()->with('success', 'Merchant status updated successfully.');
    }
},<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Remove the constructor entirely
    // public function __construct()
    // {
    //     $this->middleware('auth:admin');
    //     $this->middleware('admin');
    // }

    public function index()
    {
        $users = User::with('roles')->paginate(5);
        return view('admin.users.index', ['users' => $users]);
    }

    public function create()
    {
        $roles = Role::pluck('name','name')->all();
        $usertypes = ['admin' => 'Admin', 'staff' => 'Staff', 'user' => 'User'];
        $countryCodes = [
            '+95' => 'Myanmar (+95)',
            '+1' => 'USA (+1)',
            '+44' => 'UK (+44)',
            '+91' => 'India (+91)',
            '+86' => 'China (+86)',
            '+81' => 'Japan (+81)',
            '+82' => 'South Korea (+82)',
            '+65' => 'Singapore (+65)',
            '+60' => 'Malaysia (+60)',
            '+66' => 'Thailand (+66)'
        ];
        
        return view('admin.users.create', [
            'roles' => $roles,
            'usertypes' => $usertypes,
            'countryCodes' => $countryCodes
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:20|confirmed',
            'usertype' => 'required|in:admin,staff,user',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'roles' => 'required'
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'usertype' => $request->usertype,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/users', $imageName);
            $userData['image'] = $imageName;
        }

        $user = User::create($userData);
        $user->syncRoles($request->roles);

        return redirect('main/users')->with('status','User created successfully with roles');
    }

    public function edit(User $user)
    {
        $roles = Role::pluck('name','name')->all();
        $userRoles = $user->roles->pluck('name','name')->all();
        $usertypes = ['admin' => 'Admin', 'staff' => 'Staff', 'user' => 'User'];
        $countryCodes = [
            '+95' => 'Myanmar (+95)',
            '+1' => 'USA (+1)',
            '+44' => 'UK (+44)',
            '+91' => 'India (+91)',
            '+86' => 'China (+86)',
            '+81' => 'Japan (+81)',
            '+82' => 'South Korea (+82)',
            '+65' => 'Singapore (+65)',
            '+60' => 'Malaysia (+60)',
            '+66' => 'Thailand (+66)'
        ];
        
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $roles,
            'userRoles' => $userRoles,
            'usertypes' => $usertypes,
            'countryCodes' => $countryCodes
        ]);
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:8|max:20|confirmed',
            'usertype' => 'required|in:admin,staff,user',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'roles' => 'required'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'usertype' => $request->usertype,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if(!empty($request->password)){
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            if ($user->image && Storage::exists('public/users/' . $user->image)) {
                Storage::delete('public/users/' . $user->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/users', $imageName);
            $data['image'] = $imageName;
        }

        $user->update($data);
        $user->syncRoles($request->roles);

        return redirect('main/users')->with('status','User Updated Successfully with roles');
    }

    public function show(User $user)
    {
        $user->load('roles', 'permissions');
        return view('admin.users.show', compact('user'));
    }

    public function destroy($userId)
    {
        $user = User::findOrFail($userId);
        
        if ($user->image && Storage::exists('public/users/' . $user->image)) {
            Storage::delete('public/users/' . $user->image);
        }
        
        $user->delete();

        return redirect('main/users')->with('status','User Delete Successfully');
    }

    public function dashboard()
    {
        return view('admin.template.dashboard');
    }
},<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MerchantAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('merchant.auth.login');
    }

    public function showRegistrationForm()
    {
        return view('merchant.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255|unique:vendors,shop_name',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'shop_phone' => 'required|string',
            'shop_address' => 'required|string',
            'terms' => 'required|accepted',
        ]);

        $vendor = Vendor::create([
            'shop_name' => $request->shop_name,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'shop_slug' => Str::slug($request->shop_name) . '-' . Str::random(6),
            'shop_phone' => $request->shop_phone,
            'shop_address' => $request->shop_address,
            'status' => 'pending',
        ]);

        // Send pending approval notification
        $this->sendRegistrationPendingNotification($vendor);

        return redirect()->route('merchant.review');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('merchant')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $merchant = Auth::guard('merchant')->user();
            
            // Check merchant status
            if ($merchant->status !== 'approved') {
                Auth::guard('merchant')->logout();
                return back()->with('error', 'Your merchant account is pending approval. Please contact administrator.');
            }

            return redirect()->route('merchant.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('merchant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('merchant.login');
    }

    public function review()
    {
        return view('merchant.auth.review');
    }

    private function sendRegistrationPendingNotification($vendor)
    {
        // Send email notification
        // Mail::to($vendor->email)->send(new MerchantRegistrationPending($vendor));
        
        // Send SMS notification
        // $this->sendSMS($vendor->phone, 'Your merchant account is under review. We will notify you once approved.');
        
        \Log::info("Merchant registration pending for: {$vendor->email}");
    }
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $merchant = Auth::guard('merchant')->user();
        
        $stats = [
            'total_products' => Product::where('vendor_id', $merchant->id)->count(),
            'active_products' => Product::where('vendor_id', $merchant->id)
                                      ->where('status', 'active')
                                      ->where('vendor_status', 'approved')
                                      ->count(),
            'pending_products' => Product::where('vendor_id', $merchant->id)
                                       ->where('vendor_status', 'pending')
                                       ->count(),
            'total_categories' => Category::where('vendor_id', $merchant->id)->count(),
            'total_brands' => Brand::where('vendor_id', $merchant->id)->count(),
        ];

        $recentProducts = Product::where('vendor_id', $merchant->id)
                               ->latest()
                               ->take(5)
                               ->get();

        $lowStockProducts = Product::where('vendor_id', $merchant->id)
                                 ->where('stock', '<=', 10)
                                 ->where('stock', '>', 0)
                                 ->take(5)
                                 ->get();

        return view('merchant.dashboard.index', compact(
            'merchant', 
            'stats', 
            'recentProducts', 
            'lowStockProducts'
        ));
    }
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'children')
                        ->latest()  // နောက်ဆုံး create တာကို အပေါ်ဆုံးမှာ ပြဖို့
                        ->paginate(5);
        return view('merchant.categories.index', compact('categories'));
    }

    public function create()
    {
        $parent_categories = Category::whereNull('parent_id')->get();
        return view('merchant.categories.create', compact('parent_categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Category store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:categories,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation - FIXED
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('categories', 'public');
            }

            // Create the category
            Category::create($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully.');

        } catch (\Exception $e) {
            \Log::error('Category creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating category: ' . $e->getMessage());
        }
    }

    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        return view('merchant.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $parent_categories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        return view('merchant.categories.edit', compact('category', 'parent_categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if ($value) {
                        if ($value == $category->id) {
                            $fail('A category cannot be its own parent.');
                            return;
                        }
                        
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $category->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant category as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id, $category->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image) {
                    Storage::disk('public')->delete($category->image);
                }
                $data['image'] = $request->file('image')->store('categories', 'public');
            }

            $category->update($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Category update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category)
    {
        try {
            // Check if category has children
            if ($category->children()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->children()->count() . ' sub-category(s). Please delete sub-categories first.');
            }

            // Check if category has products
            if ($category->products()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Category deletion error: ' . $e->getMessage());
            return redirect()->route('categories.index')
                ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    /**
     * Handle category URL generation and validation
     */
    private function handleCategoryUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueCategoryUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomCategoryUrl($url, $parentId);
    }

    private function generateUniqueCategoryUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/category/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Category::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Category::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomCategoryUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/category/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/category/';
        
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
            }
        }
        
        return $baseUrl . $this->slugify($url);
    }

    /**
     * Slugify text for URLs
     */
    private function slugify($text)
    {
        return Str::slug($text);
    }
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
   public function index()
{
    $brands = Brand::with('parent', 'children', 'products')
                ->latest()  // နောက်ဆုံး create တာကို အပေါ်ဆုံးမှာ ပြဖို့
                ->paginate(5);
    return view('merchant.brands.index', compact('brands'));
}

    public function create()
    {
        $parent_brands = Brand::whereNull('parent_id')->get();
        return view('merchant.brands.create', compact('parent_brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Brand store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:brands,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:brands,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation - FIXED
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('brands', 'public');
            }

            // Create the brand
            Brand::create($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand created successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating brand: ' . $e->getMessage());
        }
    }

    public function show(Brand $brand)
    {
        $brand->load('parent', 'children', 'products');
        return view('merchant.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $parent_brands = Brand::whereNull('parent_id')
            ->where('id', '!=', $brand->id)
            ->get();
        return view('merchant.brands.edit', compact('brand', 'parent_brands'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($brand) {
                    if ($value) {
                        if ($value == $brand->id) {
                            $fail('A brand cannot be its own parent.');
                            return;
                        }
                        
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $brand->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant brand as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id, $brand->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($brand->image) {
                    Storage::disk('public')->delete($brand->image);
                }
                $data['image'] = $request->file('image')->store('brands', 'public');
            }

            $brand->update($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating brand: ' . $e->getMessage());
        }
    }

    public function destroy(Brand $brand)
    {
        try {
            // Check if brand has children
            if ($brand->children()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->children()->count() . ' sub-brand(s). Please delete sub-brands first.');
            }

            // Check if brand has products
            if ($brand->products()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }

            $brand->delete();

            return redirect()->route('brands.index')
                ->with('success', 'Brand deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand deletion error: ' . $e->getMessage());
            return redirect()->route('brands.index')
                ->with('error', 'Error deleting brand: ' . $e->getMessage());
        }
    }

    /**
     * Handle brand URL generation and validation
     */
   private function handleBrandUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomUrl($url, $parentId);
    }

    private function generateUniqueUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/brand/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Brand::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Brand::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/brand/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/brand/';
        
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        return $baseUrl . $this->slugify($url);
    }

    /**
     * Slugify text for URLs
     */
    private function slugify($text)
    {
        return Str::slug($text);
    }
    
},<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        return view('buyer.cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
            'attributes' => 'nullable|array'
        ]);

        try {
            $this->cartService->addItem(
                $product, 
                $request->quantity ?? 1,
                $request->attributes
            );

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_total_items' => $this->cartService->getTotalItems()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding product to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0'
        ]);

        try {
            $cart = $this->cartService->getCart();
            $currentItem = $cart->items->firstWhere('product_id', $product->id);
            $oldQuantity = $currentItem ? $currentItem->quantity : 0;
            $oldSubtotal = $currentItem ? $currentItem->subtotal : 0;

            if ($request->quantity == 0) {
                $this->cartService->removeItem($product->id);
                $message = 'Product removed from cart.';
            } else {
                $this->cartService->updateItem($product->id, $request->quantity);
                $message = 'Cart updated successfully!';
            }

            $cart = $this->cartService->getCart();
            $newItem = $cart->items->firstWhere('product_id', $product->id);
            $newSubtotal = $newItem ? $newItem->subtotal : 0;

            // Calculate percentage change
            $percentageChange = 0;
            if ($oldSubtotal > 0 && $newSubtotal > 0) {
                $percentageChange = (($newSubtotal - $oldSubtotal) / $oldSubtotal) * 100;
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'cart' => [
                    'total' => $cart->total,
                    'total_items' => $cart->total_items
                ],
                'item_subtotal' => $newSubtotal,
                'percentage_change' => round($percentageChange, 2),
                'old_quantity' => $oldQuantity,
                'new_quantity' => $request->quantity
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function remove(Product $product)
    {
        try {
            $cart = $this->cartService->getCart();
            $currentItem = $cart->items->firstWhere('product_id', $product->id);
            $oldSubtotal = $currentItem ? $currentItem->subtotal : 0;

            $this->cartService->removeItem($product->id);

            $cart = $this->cartService->getCart();

            return response()->json([
                'success' => true,
                'message' => 'Product removed from cart.',
                'cart' => [
                    'total' => $cart->total,
                    'total_items' => $cart->total_items
                ],
                'removed_subtotal' => $oldSubtotal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error removing product from cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function clear()
    {
        try {
            $this->cartService->clear();

            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully!',
                'cart' => [
                    'total' => 0,
                    'total_items' => 0
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error clearing cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCartSummary()
    {
        $cart = $this->cartService->getCart();
        
        return response()->json([
            'total_items' => $cart->total_items,
            'total' => $cart->total
        ]);
    }
},<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['vendor', 'category'])
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0);

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Category filter
        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Price range filter
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Vendor filter
        if ($request->has('vendor') && $request->vendor) {
            $query->whereHas('vendor', function($q) use ($request) {
                $q->where('shop_slug', $request->vendor);
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('user.products.index', compact('products', 'categories', 'vendors'));
    }

    public function show(Product $product)
    {
        // Ensure product is active and approved
        if ($product->status !== 'active' || $product->vendor_status !== 'approved') {
            abort(404);
        }

        // Increment view count
        $product->increment('views');

        $relatedProducts = Product::with(['vendor', 'category'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('user.products.show', compact('product', 'relatedProducts'));
    }

    public function byCategory(Category $category)
    {
        $products = Product::with(['vendor', 'category'])
            ->where(function($query) use ($category) {
                $query->where('category_id', $category->id)
                      ->orWhereHas('category', function($q) use ($category) {
                          $q->where('parent_id', $category->id);
                      });
            })
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('user.products.index', compact('products', 'categories', 'vendors', 'category'));
    }

    public function byVendor(Vendor $vendor)
    {
        $products = Product::with(['vendor', 'category'])
            ->where('vendor_id', $vendor->id)
            ->where('status', 'active')
            ->where('vendor_status', 'approved')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with('children')
            ->get();

        $vendors = Vendor::where('status', 'approved')->get();

        return view('user.products.index', compact('products', 'categories', 'vendors', 'vendor'));
    }
},<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductAttribute;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['categories', 'brands', 'images', 'attributes'])
            ->where('stock', '>', 0)
            ->where('status', 'active');

        // Apply filters from URL
        if ($request->has('category_id') && $request->category_id) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        
        if ($request->has('brand_id') && $request->brand_id) {
            $query->whereHas('brands', function($q) use ($request) {
                $q->where('brands.id', $request->brand_id);
            });
        }
        
        if ($request->has('attribute_name') && $request->has('attribute_value')) {
            $query->whereHas('attributes', function($q) use ($request) {
                $q->where('name', $request->attribute_name)
                  ->where('value', $request->attribute_value);
            });
        }

        // Sort products
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('regular_price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('regular_price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(8);
        
        // Get categories and brands for filters
        $categories = Category::whereNull('parent_id')
            ->where('status', 'active')
            ->with(['children' => function($query) {
                $query->where('status', 'active');
            }])
            ->get();
            
        $brands = Brand::whereNull('parent_id')
            ->where('status', 'active')
            ->with(['children' => function($query) {
                $query->where('status', 'active');
            }])
            ->get();
        
        $attributes = ProductAttribute::select('name', 'value')
            ->distinct()
            ->get()
            ->groupBy('name');
        
        return view('home.shop.index', compact('products', 'categories', 'brands', 'attributes'));
    }
    
    public function filterProducts(Request $request)
    {
        $query = Product::with(['categories', 'brands', 'images', 'attributes'])
            ->where('stock', '>', 0)
            ->where('status', 'active');

        if ($request->category_id) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('categories.id', $request->category_id);
            });
        }
        
        if ($request->brand_id) {
            $query->whereHas('brands', function($q) use ($request) {
                $q->where('brands.id', $request->brand_id);
            });
        }
        
        if ($request->attribute_name && $request->attribute_value) {
            $query->whereHas('attributes', function($q) use ($request) {
                $q->where('name', $request->attribute_name)
                  ->where('value', $request->attribute_value);
            });
        }

        // Sort products
        if ($request->sort) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('regular_price', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('regular_price', 'desc');
                    break;
                case 'name':
                    $query->orderBy('name', 'asc');
                    break;
                default:
                    $query->orderBy('created_at', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);
        
        $productsHtml = view('home.shop.products-grid', compact('products'))->render();
        $paginationHtml = view('home.shop.pagination', compact('products'))->render();
        
        return response()->json([
            'success' => true,
            'products_html' => $productsHtml,
            'pagination' => $paginationHtml,
            'total' => $products->total()
        ]);
    }
},<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;

class BuyerAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('buyer.auth.login');
    }

    public function showRegistrationForm()
    {
        return view('buyer.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['required', 'accepted'],
        ], [
            'name.required' => 'ကျေးဇူးပြု၍ သင့်အမည်ထည့်ပါ',
            'name.string' => 'အမည်သည် စာသားဖြစ်ရမည်',
            'name.max' => 'အမည်သည် အက္ခရာ ၂၅၅ လုံးထက်မကျော်ရ',
            'email.required' => 'ကျေးဇူးပြု၍ သင့်အီးမေးလ်လိပ်စာထည့်ပါ',
            'email.email' => 'ကျေးဇူးပြု၍ မှန်ကန်သောအီးမေးလ်လိပ်စာထည့်ပါ',
            'email.unique' => 'ဤအီးမေးလ်လိပ်စာဖြင့် အကောင့်ရှိပြီးသားဖြစ်သည်',
            'phone.required' => 'ကျေးဇူးပြု၍ သင့်ဖုန်းနံပါတ်ထည့်ပါ',
            'phone.unique' => 'ဤဖုန်းနံပါတ်ဖြင့် အကောင့်ရှိပြီးသားဖြစ်သည်',
            'address.required' => 'ကျေးဇူးပြု၍ သင့်လိပ်စာထည့်ပါ',
            'password.required' => 'ကျေးဇူးပြု၍ လျှို့ဝှက်နံပါတ်ထည့်ပါ',
            'password.confirmed' => 'လျှို့ဝှက်နံပါတ်များ ကိုက်ညီမှုမရှိပါ',
            'password.min' => 'လျှို့ဝှက်နံပါတ်သည် အနည်းဆုံး အက္ခရာ ၈ လုံးရှိရမည်',
            'terms.required' => 'ကျေးဇူးပြု၍ စည်းမျဉ်းများနှင့် သဘောတူညီကြောင်းအတည်ပြုပါ',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'phone_country_code' => $request->phone_country_code ?? '+95',
            'address' => $request->address,
            'usertype' => 'user',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Send success email and SMS
        $this->sendRegistrationSuccessNotification($user);

        // Log in the user
        Auth::login($user);

        // Redirect to success page first
        return redirect()->route('buyer.success');
    }

    // public function login(Request $request)
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required'
    //     ], [
    //         'email.required' => 'ကျေးဇူးပြု၍ သင့်အီးမေးလ်လိပ်စာထည့်ပါ',
    //         'email.email' => 'ကျေးဇူးပြု၍ မှန်ကန်သောအီးမေးလ်လိပ်စာထည့်ပါ',
    //         'password.required' => 'ကျေးဇူးပြု၍ လျှို့ဝှက်နံပါတ်ထည့်ပါ',
    //     ]);

    //     if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
    //         $request->session()->regenerate();

    //         $user = Auth::user();
            
    //         // Check if user's email is verified
    //         if (!$user->hasVerifiedEmail()) {
    //             return redirect()->route('buyer.verification.notice');
    //         }

    //         return redirect()->route('buyer.dashboard');
    //     }

    //     return back()->withErrors([
    //         'email' => 'ပေးထားသောအထောက်အထားများသည် ကျွန်ုပ်တို့၏မှတ်တမ်းများနှင့် မကိုက်ညီပါ။',
    //     ])->onlyInput('email');
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Please enter your email address',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Please enter your password',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            // Check if user's email is verified - USING DEFAULT LARAVEL ROUTE NAME
            if (!$user->hasVerifiedEmail()) {
                return redirect()->route('verification.notice');
            }

            return redirect()->route('buyer.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function success()
    {
        // Check if user is logged in and not verified
        if (Auth::check() && !Auth::user()->hasVerifiedEmail()) {
            return view('buyer.auth.success');
        }
        
        // If already verified, redirect to dashboard
        return redirect()->route('buyer.dashboard');
    }

    private function sendRegistrationSuccessNotification($user)
    {
        // Send email notification
        // Mail::to($user->email)->send(new BuyerRegistrationSuccess($user));
        
        // Send SMS notification
        // $this->sendSMS($user->phone, 'Registration Successful! Welcome to our platform.');
        
        \Log::info("Buyer registration successful for: {$user->email}");
    }
    public function checkEmailVerification(Request $request)
    {
        if ($request->user() && $request->user()->hasVerifiedEmail()) {
            return response()->json(['verified' => true]);
        }
        
        return response()->json(['verified' => false]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);

        $user = Auth::user();
        $user->email = $request->email;
        $user->email_verified_at = null; // Reset verification status
        $user->save();

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Email address updated successfully. A new verification link has been sent to your new email address.');
    }
},<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class BuyerConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show()
    {
        return view('buyer.auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
    public function store(Request $request)
    {
        if (! Auth::guard('web')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        $request->session()->put('auth.password_confirmed_at', time());

        return redirect()->intended(route('buyer.dashboard'));
    }
},<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuyerEmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request)
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->route('buyer.dashboard')
                    : view('buyer.auth.verify-email');
    }
},<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

class BuyerNewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    public function create(Request $request)
    {
        return view('buyer.auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::broker('users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('buyer.login')->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
},<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class BuyerPasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create()
    {
        return view('buyer.auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::broker('users')->sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
},<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MerchantAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('merchant.auth.login');
    }

    public function showRegistrationForm()
    {
        return view('merchant.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'shop_name' => 'required|string|max:255|unique:vendors,shop_name',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'shop_phone' => 'required|string',
            'shop_address' => 'required|string',
            'terms' => 'required|accepted',
        ]);

        $vendor = Vendor::create([
            'shop_name' => $request->shop_name,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'shop_slug' => Str::slug($request->shop_name) . '-' . Str::random(6),
            'shop_phone' => $request->shop_phone,
            'shop_address' => $request->shop_address,
            'status' => 'pending',
        ]);

        // Send pending approval notification
        $this->sendRegistrationPendingNotification($vendor);

        return redirect()->route('merchant.review');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('merchant')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $merchant = Auth::guard('merchant')->user();
            
            // Check merchant status
            if ($merchant->status !== 'approved') {
                Auth::guard('merchant')->logout();
                return back()->with('error', 'Your merchant account is pending approval. Please contact administrator.');
            }

            return redirect()->route('merchant.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('merchant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('merchant.login');
    }

    public function review()
    {
        return view('merchant.auth.review');
    }

    private function sendRegistrationPendingNotification($vendor)
    {
        // Send email notification
        // Mail::to($vendor->email)->send(new MerchantRegistrationPending($vendor));
        
        // Send SMS notification
        // $this->sendSMS($vendor->phone, 'Your merchant account is under review. We will notify you once approved.');
        
        \Log::info("Merchant registration pending for: {$vendor->email}");
    }
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class BrandController extends Controller
{
   public function index()
{
    $brands = Brand::with('parent', 'children', 'products')
                ->latest()  // နောက်ဆုံး create တာကို အပေါ်ဆုံးမှာ ပြဖို့
                ->paginate(5);
    return view('merchant.brands.index', compact('brands'));
}

    public function create()
    {
        $parent_brands = Brand::whereNull('parent_id')->get();
        return view('merchant.brands.create', compact('parent_brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Brand store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:brands,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:brands,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation - FIXED
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('brands', 'public');
            }

            // Create the brand
            Brand::create($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand created successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating brand: ' . $e->getMessage());
        }
    }

    public function show(Brand $brand)
    {
        $brand->load('parent', 'children', 'products');
        return view('merchant.brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        $parent_brands = Brand::whereNull('parent_id')
            ->where('id', '!=', $brand->id)
            ->get();
        return view('merchant.brands.edit', compact('brand', 'parent_brands'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:brands,id',
                function ($attribute, $value, $fail) use ($brand) {
                    if ($value) {
                        if ($value == $brand->id) {
                            $fail('A brand cannot be its own parent.');
                            return;
                        }
                        
                        $parentBrand = Brand::find($value);
                        if ($parentBrand && $parentBrand->parent_id) {
                            $fail('The selected brand is a sub-brand and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $brand->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant brand as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('brands')->ignore($brand->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Brand name is required',
            'name.unique' => 'This brand name already exists',
            'url.unique' => 'This URL is already taken by another brand',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleBrandUrl($data, $request->parent_id, $brand->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($brand->image) {
                    Storage::disk('public')->delete($brand->image);
                }
                $data['image'] = $request->file('image')->store('brands', 'public');
            }

            $brand->update($data);

            return redirect()->route('brands.index')
                ->with('success', 'Brand updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating brand: ' . $e->getMessage());
        }
    }

    public function destroy(Brand $brand)
    {
        try {
            // Check if brand has children
            if ($brand->children()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->children()->count() . ' sub-brand(s). Please delete sub-brands first.');
            }

            // Check if brand has products
            if ($brand->products()->count() > 0) {
                return redirect()->route('brands.index')
                    ->with('error', 'Cannot delete brand. It has ' . $brand->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($brand->image) {
                Storage::disk('public')->delete($brand->image);
            }

            $brand->delete();

            return redirect()->route('brands.index')
                ->with('success', 'Brand deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Brand deletion error: ' . $e->getMessage());
            return redirect()->route('brands.index')
                ->with('error', 'Error deleting brand: ' . $e->getMessage());
        }
    }

    /**
     * Handle brand URL generation and validation
     */
   private function handleBrandUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomUrl($url, $parentId);
    }

    private function generateUniqueUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/brand/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Brand::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Brand::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/brand/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/brand/';
        
        if ($parentId) {
            $parentBrand = Brand::find($parentId);
            if ($parentBrand) {
                $baseUrl .= $this->slugify($parentBrand->name) . '/';
            }
        }
        
        return $baseUrl . $this->slugify($url);
    }

    /**
     * Slugify text for URLs
     */
    private function slugify($text)
    {
        return Str::slug($text);
    }
    
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent', 'children')
                        ->latest()  // နောက်ဆုံး create တာကို အပေါ်ဆုံးမှာ ပြဖို့
                        ->paginate(5);
        return view('merchant.categories.index', compact('categories'));
    }

    public function create()
    {
        $parent_categories = Category::whereNull('parent_id')->get();
        return view('merchant.categories.create', compact('parent_categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Debug: Check if request reaches controller
        \Log::info('Category store method called', $request->all());
        
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name'
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value) {
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                'unique:categories,url'
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation - FIXED
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id);

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('categories', 'public');
            }

            // Create the category
            Category::create($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category created successfully.');

        } catch (\Exception $e) {
            \Log::error('Category creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating category: ' . $e->getMessage());
        }
    }

    public function show(Category $category)
    {
        $category->load('parent', 'children', 'products');
        return view('merchant.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        $parent_categories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->get();
        return view('merchant.categories.edit', compact('category', 'parent_categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if ($value) {
                        if ($value == $category->id) {
                            $fail('A category cannot be its own parent.');
                            return;
                        }
                        
                        $parentCategory = Category::find($value);
                        if ($parentCategory && $parentCategory->parent_id) {
                            $fail('The selected category is a sub-category and cannot be used as parent.');
                        }
                        
                        // Check for circular reference in descendants
                        $descendants = $category->getAllDescendants();
                        if ($descendants->contains('id', $value)) {
                            $fail('Cannot set a descendant category as parent.');
                        }
                    }
                }
            ],
            'description' => 'nullable|string|max:500',
            'url' => [
                'nullable',
                'max:255',
                Rule::unique('categories')->ignore($category->id)
            ],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'This category name already exists',
            'url.unique' => 'This URL is already taken by another category',
            'image.image' => 'The file must be an image',
            'image.mimes' => 'Image must be in JPEG, PNG, JPG, GIF, SVG, or WEBP format',
            'image.max' => 'Image size must not exceed 2MB',
        ]);

        try {
            $data = $request->all();

            // Handle URL generation/validation for updates
            $data['url'] = $this->handleCategoryUrl($data, $request->parent_id, $category->id);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image) {
                    Storage::disk('public')->delete($category->image);
                }
                $data['image'] = $request->file('image')->store('categories', 'public');
            }

            $category->update($data);

            return redirect()->route('categories.index')
                ->with('success', 'Category updated successfully.');

        } catch (\Exception $e) {
            \Log::error('Category update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category)
    {
        try {
            // Check if category has children
            if ($category->children()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->children()->count() . ' sub-category(s). Please delete sub-categories first.');
            }

            // Check if category has products
            if ($category->products()->count() > 0) {
                return redirect()->route('categories.index')
                    ->with('error', 'Cannot delete category. It has ' . $category->products()->count() . ' product(s) associated. Please reassign or delete products first.');
            }

            // Delete image if exists
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', 'Category deleted successfully.');

        } catch (\Exception $e) {
            \Log::error('Category deletion error: ' . $e->getMessage());
            return redirect()->route('categories.index')
                ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    /**
     * Handle category URL generation and validation
     */
    private function handleCategoryUrl($data, $parentId = null, $excludeId = null)
    {
        $url = $data['url'] ?? '';
        $name = $data['name'];

        // If URL is empty, generate one
        if (empty($url)) {
            return $this->generateUniqueCategoryUrl($name, $parentId, $excludeId);
        }

        // If custom URL is provided, normalize it
        return $this->normalizeCustomCategoryUrl($url, $parentId);
    }

    private function generateUniqueCategoryUrl($name, $parentId = null, $excludeId = null)
    {
        $baseUrl = 'https://bshop.com/category/';
        
        // Add parent slug if parent exists
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
            }
        }
        
        $slug = $this->slugify($name);
        $url = $baseUrl . $slug;
        
        // Check if URL exists and make unique
        $counter = 1;
        $originalUrl = $url;
        
        $query = Category::where('url', $url);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        while ($query->exists()) {
            $url = $originalUrl . '-' . $counter;
            $counter++;
            
            // Update query for next iteration
            $query = Category::where('url', $url);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }
        
        return $url;
    }

    private function normalizeCustomCategoryUrl($url, $parentId = null)
    {
        // If it's already a full URL with our domain, return as is
        if (str_starts_with($url, 'https://bshop.com/category/')) {
            return $url;
        }
        
        // If it's a full external URL, return as is
        if (str_starts_with($url, 'http')) {
            return $url;
        }
        
        // If it's just a slug, build the full URL with parent structure
        $baseUrl = 'https://bshop.com/category/';
        
        if ($parentId) {
            $parentCategory = Category::find($parentId);
            if ($parentCategory) {
                $baseUrl .= $this->slugify($parentCategory->name) . '/';
            }
        }
        
        return $baseUrl . $this->slugify($url);
    }

    /**
     * Slugify text for URLs
     */
    private function slugify($text)
    {
        return Str::slug($text);
    }
},<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $merchant = Auth::guard('merchant')->user();
        
        $stats = [
            'total_products' => Product::where('vendor_id', $merchant->id)->count(),
            'active_products' => Product::where('vendor_id', $merchant->id)
                                      ->where('status', 'active')
                                      ->where('vendor_status', 'approved')
                                      ->count(),
            'pending_products' => Product::where('vendor_id', $merchant->id)
                                       ->where('vendor_status', 'pending')
                                       ->count(),
            'total_categories' => Category::where('vendor_id', $merchant->id)->count(),
            'total_brands' => Brand::where('vendor_id', $merchant->id)->count(),
        ];

        $recentProducts = Product::where('vendor_id', $merchant->id)
                               ->latest()
                               ->take(5)
                               ->get();

        $lowStockProducts = Product::where('vendor_id', $merchant->id)
                                 ->where('stock', '<=', 10)
                                 ->where('stock', '>', 0)
                                 ->take(5)
                                 ->get();

        return view('merchant.dashboard.index', compact(
            'merchant', 
            'stats', 
            'recentProducts', 
            'lowStockProducts'
        ));
    }
},)