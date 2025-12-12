<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        try {
            $admin = Auth::guard('admin')->user();
            
            return view('admin.template.dashboard', [
                'admin' => $admin
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Admin DashboardController error: ' . $e->getMessage());
            
            return view('admin.template.dashboard', [
                'admin' => Auth::guard('admin')->user()
            ]);
        }
    }
}