<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable(); // Added here
            $table->string('password');
            $table->string('usertype')->default('user'); // Added here
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active'); // Added here
            $table->string('phone')->nullable();
            $table->string('phone_country_code')->nullable()->default('+95');
            $table->text('address')->nullable();
            $table->string('image')->nullable();
            $table->string('google_id')->nullable();
            $table->string('facebook_id')->nullable();
            $table->string('provider')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};