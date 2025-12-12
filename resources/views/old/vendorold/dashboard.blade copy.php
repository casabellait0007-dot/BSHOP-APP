<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - BShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Vendor Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('seller.dashboard') }}" class="text-2xl font-bold text-purple-600">Vendor Panel</a>
                    <div class="hidden md:flex items-center space-x-6">
                        <a href="{{ route('seller.dashboard') }}" class="text-purple-600 font-semibold border-b-2 border-purple-600">Dashboard</a>
                        <a href="{{ route('seller.products.index') }}" class="text-gray-700 hover:text-purple-600">Products</a>
                        <a href="{{ route('seller.orders.index') }}" class="text-gray-700 hover:text-purple-600">Orders</a>
                        <a href="{{ route('seller.profile') }}" class="text-gray-700 hover:text-purple-600">Profile</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ Auth::guard('vendor')->user()->shop_name }}</span>
                    <form action="{{ route('seller.logout') }}" method="POST">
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
        <!-- Dashboard Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Vendor Dashboard</h1>
            <p class="text-gray-600">Welcome back! Here's your store overview.</p>
        </div>

        <!-- Statistics Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-cube text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Products</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] }}</h3>
                    </div>
                </div>
            </div>

            <!-- Active Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Active Products</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $stats['active_products'] }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-shopping-bag text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Orders</p>
                        {{-- <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_orders'] }}</h3> --}}
                    </div>
                </div>
            </div>

            <!-- Tpending_productsotal Revenue -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-dollar-sign text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Revenue</p>
                        {{-- <h3 class="text-2xl font-bold text-gray-800">${{ number_format($stats['total_revenue'], 2) }}</h3> --}}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
            <!-- Pending Products -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-orange-100 text-orange-600 mr-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="text-lg font-semibold">Pending Approval</h3>
                    <span class="ml-auto bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{-- {{ $stats['pending_products'] }} --}}
                    </span>
                </div>
                <p class="text-gray-600 text-sm">Products waiting for admin approval</p>
            </div>

            <!-- Pending Orders -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4">
                    <div class="p-2 rounded-full bg-red-100 text-red-600 mr-3">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3 class="text-lg font-semibold">Pending Orders</h3>
                    <span class="ml-auto bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{-- {{ $stats['pending_orders'] }} --}}
                    </span>
                </div>
                <p class="text-gray-600 text-sm">Orders waiting to be processed</p>
            </div>
        </div>

        <!-- Recent Sections Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Recent Orders -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold">Recent Orders</h3>
                    </div>
                    {{-- <div class="p-6">
                        @if($recentOrders->count())
                            <div class="space-y-4">
                                @foreach($recentOrders as $order)
                                    <div class="flex items-center justify-between p-4 border rounded-lg">
                                        <div>
                                            <p class="font-semibold">Order #{{ $order->id }}</p>
                                            <p class="text-sm text-gray-600">Customer: {{ $order->user->name }}</p>
                                            <p class="text-sm text-gray-600">Date: {{ $order->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-green-600">${{ number_format($order->total_amount, 2) }}</p>
                                            <span class="inline-block px-2 py-1 text-xs rounded 
                                                @if($order->status == 'completed') bg-green-100 text-green-800
                                                @elseif($order->status == 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($order->status == 'cancelled') bg-red-100 text-red-800
                                                @else bg-blue-100 text-blue-800 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 text-center">
                                <a href="#" class="text-purple-600 hover:text-purple-800 font-semibold">
                                    View All Orders
                                </a>
                            </div>
                        @else
                            <p class="text-gray-600 text-center py-4">No recent orders found.</p>
                        @endif
                    </div> --}}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Low Stock Alert -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold">Low Stock Alert</h3>
                    </div>
                    <div class="p-6">
                        @if($lowStockProducts->count())
                            <div class="space-y-3">
                                @foreach($lowStockProducts as $product)
                                    <div class="flex items-center justify-between p-3 bg-red-50 rounded">
                                        <div>
                                            <p class="font-semibold text-sm">{{ Str::limit($product->name, 25) }}</p>
                                            <p class="text-xs text-red-600">Only {{ $product->stock }} left</p>
                                        </div>
                                        <a href="{{ route('vendor.products.edit', $product) }}" 
                                           class="text-purple-600 hover:text-purple-800 text-sm">
                                            Restock
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-green-600 text-center py-2">All products are well stocked!</p>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold">Quick Actions</h3>
                    </div>
                    <div class="p-6 space-y-3">
                        <a href="{{ route('seller.products.create') }}" 
                           class="w-full bg-purple-600 text-white py-2 px-4 rounded hover:bg-purple-700 transition-colors block text-center">
                            <i class="fas fa-plus mr-2"></i>Add New Product
                        </a>
                        <a href="{{ route('seller.products.index') }}" 
                           class="w-full border border-purple-600 text-purple-600 py-2 px-4 rounded hover:bg-purple-50 transition-colors block text-center">
                            <i class="fas fa-cubes mr-2"></i>Manage Products
                        </a>
                        <a href="{{ route('seller.orders.index') }}" 
                           class="w-full border border-purple-600 text-purple-600 py-2 px-4 rounded hover:bg-purple-50 transition-colors block text-center">
                            <i class="fas fa-shopping-bag mr-2"></i>View Orders
                        </a>
                    </div>
                </div>

                <!-- Recent Products -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b">
                        <h3 class="text-lg font-semibold">Recent Products</h3>
                    </div>
                    <div class="p-6">
                        @if($recentProducts->count())
                            <div class="space-y-3">
                                @foreach($recentProducts as $product)
                                    <div class="flex items-center space-x-3 p-3 border rounded-lg">
                                        <img src="{{ $product->getFirstMediaUrl('products') ?: asset('images/default-product.png') }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-12 h-12 object-cover rounded">
                                        <div class="flex-1">
                                            <p class="font-semibold text-sm">{{ Str::limit($product->name, 20) }}</p>
                                            <p class="text-xs text-gray-600">${{ number_format($product->price, 2) }}</p>
                                        </div>
                                        <span class="text-xs px-2 py-1 rounded 
                                            @if($product->vendor_status == 'approved') bg-green-100 text-green-800
                                            @elseif($product->vendor_status == 'pending') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ $product->vendor_status }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-600 text-center py-2">No products added yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-6">
            <div class="text-center">
                <p>&copy; 2024 BShop Vendor Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>