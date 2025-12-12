<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $merchant = Auth::guard('merchant')->user();
        
        $stats = [
            'total_products' => Product::where('merchant_id', $merchant->id)->count(),
            'active_products' => Product::where('merchant_id', $merchant->id)->where('status', 'active')->count(),
            'total_orders' => 0, // You'll need to implement order counting
            'pending_orders' => 0, // You'll need to implement order counting
        ];

        return view('merchant.dashboard.index', compact('stats'));
    }
}