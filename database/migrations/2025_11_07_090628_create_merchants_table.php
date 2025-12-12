<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('merchants')) {
            Schema::create('merchants', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('phone')->nullable();
                $table->string('phone_country_code')->default('+95');
                $table->string('nrc')->nullable();
                $table->json('nrc_images')->nullable();
                $table->text('address')->nullable();
                $table->integer('age')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                
                // Business Information
                $table->string('business_name');
                $table->string('registration_id')->unique();
                $table->string('business_owner_name');
                $table->text('business_address');
                $table->string('business_registration_file')->nullable();
                
                // Shop Information
                $table->string('shop_name')->nullable();
                $table->string('shop_logo')->nullable();
                $table->string('shop_banner')->nullable();
                $table->string('shop_slug')->unique()->nullable();
                $table->text('shop_description')->nullable();
                $table->string('shop_phone')->nullable();
                $table->string('shop_email')->nullable();
                
                // Product Information
                $table->string('product_type')->nullable();
                $table->string('product_category')->nullable();
                $table->json('target_audience')->nullable();
                $table->json('target_age')->nullable();
                
                // Revenue Information
                $table->json('estimated_monthly_revenue')->nullable();
                $table->integer('estimated_product_quantity')->nullable();
                
                // Status and Admin
                $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
                $table->boolean('is_featured')->default(false);
                $table->text('admin_notes')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        } else {
            Schema::table('merchants', function (Blueprint $table) {
                // First check and add shop_name if it doesn't exist
                if (!Schema::hasColumn('merchants', 'shop_name')) {
                    $table->string('shop_name')->nullable()->after('business_registration_file');
                }

                $columnsToAdd = [
                    'nrc' => ['type' => 'string', 'nullable' => true],
                    'nrc_images' => ['type' => 'json', 'nullable' => true],
                    'address' => ['type' => 'text', 'nullable' => true],
                    'business_registration_file' => ['type' => 'string', 'nullable' => true],
                    'shop_logo' => ['type' => 'string', 'nullable' => true],
                    'shop_banner' => ['type' => 'string', 'nullable' => true],
                    'shop_slug' => ['type' => 'string', 'nullable' => true],
                    'shop_description' => ['type' => 'text', 'nullable' => true],
                    'shop_phone' => ['type' => 'string', 'nullable' => true],
                    'shop_email' => ['type' => 'string', 'nullable' => true],
                    'product_type' => ['type' => 'string', 'nullable' => true],
                    'product_category' => ['type' => 'string', 'nullable' => true],
                    'target_audience' => ['type' => 'json', 'nullable' => true],
                    'target_age' => ['type' => 'json', 'nullable' => true],
                    'estimated_monthly_revenue' => ['type' => 'json', 'nullable' => true],
                    'is_featured' => ['type' => 'boolean', 'default' => false],
                    'admin_notes' => ['type' => 'text', 'nullable' => true],
                ];

                foreach ($columnsToAdd as $column => $config) {
                    if (!Schema::hasColumn('merchants', $column)) {
                        if ($config['type'] === 'string') {
                            $table->string($column)->nullable();
                        } elseif ($config['type'] === 'text') {
                            $table->text($column)->nullable();
                        } elseif ($config['type'] === 'boolean') {
                            $table->boolean($column)->default($config['default']);
                        } elseif ($config['type'] === 'json') {
                            $table->json($column)->nullable();
                        }
                    }
                }

                // Add status enum if it doesn't exist
                if (!Schema::hasColumn('merchants', 'status')) {
                    $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};