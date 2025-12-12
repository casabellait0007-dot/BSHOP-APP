<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('merchant_id')->nullable()->constrained('merchants')->onDelete('cascade');
            
            // If you want to keep vendor_id as well, otherwise you can remove it
            // $table->dropColumn('vendor_id'); // Uncomment if you want to remove vendor_id
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['merchant_id']);
            $table->dropColumn('merchant_id');
        });
    }
};