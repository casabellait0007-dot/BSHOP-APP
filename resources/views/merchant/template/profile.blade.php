<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>merchant Profile - BShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- merchant Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('merchant.dashboard') }}" class="text-2xl font-bold text-purple-600">merchant Panel</a>
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('merchant.dashboard') }}" class="text-gray-700 hover:text-purple-600">Dashboard</a>
                        <a href="#" class="text-gray-700 hover:text-purple-600">Products</a>
                        <a href="{{ route('merchant.orders.index') }}" class="text-gray-700 hover:text-purple-600">Orders</a>
                        <a href="{{ route('merchant.profile') }}" class="text-purple-600 font-semibold border-b-2 border-purple-600">Profile</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ Auth::guard('merchant')->user()->shop_name }}</span>
                    <form action="{{ route('merchant.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Profile Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">merchant Profile</h1>
                <p class="text-gray-600">Manage your store information and settings</p>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <form action="{{ route('merchant.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Shop Logo & Banner -->
                    <div class="relative">
                        <!-- Banner -->
                        <div class="h-48 bg-gray-300">
                            @if($merchant->shop_banner)
                                <img src="{{ asset('storage_uploads/' . $merchant->shop_banner) }}" 
                                    alt="Shop Banner" 
                                    class="w-full h-48 object-cover">
                            @endif
                        </div>
                        
                        <!-- Logo -->
                        <div class="absolute -bottom-8 left-8">
                            <div class="relative">
                                <div class="w-24 h-24 bg-white rounded-full border-4 border-white shadow-lg">
                                   @if($merchant->shop_logo)
                                        <img src="{{ asset('storage_uploads/' . $merchant->shop_logo) }}" 
                                            alt="Shop Logo" 
                                            class="w-full h-full object-cover rounded-full">
                                    @else
                                        <div class="w-full h-full bg-purple-600 rounded-full flex items-center justify-center">
                                            <span class="text-white text-2xl font-bold">
                                                {{ substr($merchant->shop_name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 pt-16">
                        <!-- Basic Information -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <div>
                                <label for="shop_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    Shop Name *
                                </label>
                                <input type="text" 
                                       id="shop_name" 
                                       name="shop_name" 
                                       value="{{ old('shop_name', $merchant->shop_name) }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                       required>
                                @error('shop_name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shop_email" class="block text-sm font-medium text-gray-700 mb-2">
                                    Shop Email *
                                </label>
                                <input type="email" 
                                       id="shop_email" 
                                       name="shop_email" 
                                       value="{{ old('shop_email', $merchant->email) }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                       required>
                                @error('shop_email')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shop_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    Shop Phone *
                                </label>
                                <input type="text" 
                                       id="shop_phone" 
                                       name="shop_phone" 
                                       value="{{ old('shop_phone', $merchant->shop_phone) }}"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                       required>
                                @error('shop_phone')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="shop_logo" class="block text-sm font-medium text-gray-700 mb-2">
                                    Shop Logo
                                </label>
                                <input type="file" 
                                       id="shop_logo" 
                                       name="shop_logo" 
                                       accept="image/*"
                                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                @error('shop_logo')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Shop Address -->
                        <div class="mb-6">
                            <label for="shop_address" class="block text-sm font-medium text-gray-700 mb-2">
                                Shop Address *
                            </label>
                            <textarea id="shop_address" 
                                      name="shop_address" 
                                      rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      required>{{ old('shop_address', $merchant->shop_address) }}</textarea>
                            @error('shop_address')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Shop Description -->
                        <div class="mb-6">
                            <label for="shop_description" class="block text-sm font-medium text-gray-700 mb-2">
                                Shop Description
                            </label>
                            <textarea id="shop_description" 
                                      name="shop_description" 
                                      rows="4"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500"
                                      placeholder="Tell customers about your shop...">{{ old('shop_description', $merchant->shop_description) }}</textarea>
                            @error('shop_description')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Shop Banner -->
                        <div class="mb-6">
                            <label for="shop_banner" class="block text-sm font-medium text-gray-700 mb-2">
                                Shop Banner
                            </label>
                            <input type="file" 
                                   id="shop_banner" 
                                   name="shop_banner" 
                                   accept="image/*"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            @error('shop_banner')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Read-only Information -->
                        <div class="bg-gray-50 p-6 rounded-lg mb-6">
                            <h3 class="text-lg font-semibold mb-4">Account Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <label class="font-medium text-gray-700">Account Status:</label>
                                    <span class="ml-2 px-2 py-1 rounded-full text-xs 
                                        @if($merchant->status == 'approved') bg-green-100 text-green-800
                                        @elseif($merchant->status == 'pending') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($merchant->status) }}
                                    </span>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700">Shop Slug:</label>
                                    <span class="ml-2 text-gray-600">{{ $merchant->shop_slug }}</span>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700">Member Since:</label>
                                    <span class="ml-2 text-gray-600">{{ $merchant->created_at->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700">Last Updated:</label>
                                    <span class="ml-2 text-gray-600">{{ $merchant->updated_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition-colors">
                                Update Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-6">
            <div class="text-center">
                <p>&copy; 2024 BShop merchant Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Preview image before upload
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            const reader = new FileReader();

            reader.onloadend = function () {
                preview.src = reader.result;
            }

            if (file) {
                reader.readAsDataURL(file);
            }
        }

        // Add preview functionality for logo and banner
        document.getElementById('shop_logo').addEventListener('change', function() {
            previewImage(this, 'logo-preview');
        });

        document.getElementById('shop_banner').addEventListener('change', function() {
            previewImage(this, 'banner-preview');
        });
    </script>
</body>
</html>