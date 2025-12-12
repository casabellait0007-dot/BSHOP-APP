<?php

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
};