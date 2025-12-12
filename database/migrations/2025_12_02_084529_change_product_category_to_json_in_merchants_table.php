<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            // Change product_category to JSON if it's string
            if (Schema::hasColumn('merchants', 'product_category')) {
                // Temporary solution - create new column and migrate data
                $table->json('product_category_json')->nullable()->after('product_category');
                
                // In a separate artisan command or here, migrate data
                // This is just schema change, data migration should be done separately
            }
        });
    }

    public function down(): void
    {
        Schema::table('merchants', function (Blueprint $table) {
            if (Schema::hasColumn('merchants', 'product_category_json')) {
                $table->dropColumn('product_category_json');
            }
        });
    }
};