<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class VendorController extends Controller
{
    public function index()
    {
        $vendors = Vendor::withCount(['products', 'approvedProducts'])->paginate(10);
        return view('admin.merchants.index', compact('vendors'));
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
            'shop_slug' => 'required|alpha_dash|unique:vendors,shop_slug',
            'shop_description' => 'nullable|string',
            'shop_address' => 'required|string|max:500',
            'shop_phone' => 'required|string|max:20',
            'shop_email' => 'required|email',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        $vendorData = $request->only([
            'shop_name', 'name', 'email', 'phone', 'shop_slug', 
            'shop_description', 'shop_address', 'shop_phone', 
            'shop_email', 'status'
        ]);
        
        $vendorData['password'] = Hash::make($request->password);

        // Handle shop logo upload
        if ($request->hasFile('shop_logo')) {
            $logo = $request->file('shop_logo');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/vendors', $logoName);
            $vendorData['shop_logo'] = $logoName;
        }

        // Handle shop banner upload
        if ($request->hasFile('shop_banner')) {
            $banner = $request->file('shop_banner');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->storeAs('public/vendors', $bannerName);
            $vendorData['shop_banner'] = $bannerName;
        }

        Vendor::create($vendorData);

        return redirect()->route('main.merchants.index')->with('status', 'Merchant created successfully.');
    }

    public function show(Vendor $merchant)
    {
        $merchant->loadCount(['products', 'approvedProducts']);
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
            'email' => 'required|email|unique:vendors,email,'.$merchant->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'shop_slug' => 'required|alpha_dash|unique:vendors,shop_slug,'.$merchant->id,
            'shop_description' => 'nullable|string',
            'shop_address' => 'required|string|max:500',
            'shop_phone' => 'required|string|max:20',
            'shop_email' => 'required|email',
            'shop_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'shop_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:pending,approved,rejected,suspended',
            'admin_notes' => 'nullable|string',
            'is_featured' => 'boolean',
        ]);

        $data = $request->only([
            'shop_name', 'name', 'email', 'phone', 'shop_slug', 
            'shop_description', 'shop_address', 'shop_phone', 
            'shop_email', 'status', 'admin_notes'
        ]);
        
        $data['is_featured'] = $request->has('is_featured');

        if(!empty($request->password)){
            $data['password'] = Hash::make($request->password);
        }

        // Handle shop logo upload
        if ($request->hasFile('shop_logo')) {
            // Delete old logo if exists
            if ($merchant->shop_logo && Storage::exists('public/vendors/' . $merchant->shop_logo)) {
                Storage::delete('public/vendors/' . $merchant->shop_logo);
            }
            
            $logo = $request->file('shop_logo');
            $logoName = time() . '_logo_' . uniqid() . '.' . $logo->getClientOriginalExtension();
            $logo->storeAs('public/vendors', $logoName);
            $data['shop_logo'] = $logoName;
        }

        // Handle shop banner upload
        if ($request->hasFile('shop_banner')) {
            // Delete old banner if exists
            if ($merchant->shop_banner && Storage::exists('public/vendors/' . $merchant->shop_banner)) {
                Storage::delete('public/vendors/' . $merchant->shop_banner);
            }
            
            $banner = $request->file('shop_banner');
            $bannerName = time() . '_banner_' . uniqid() . '.' . $banner->getClientOriginalExtension();
            $banner->storeAs('public/vendors', $bannerName);
            $data['shop_banner'] = $bannerName;
        }

        $merchant->update($data);

        return redirect()->route('main.merchants.index')->with('status', 'Merchant updated successfully.');
    }

    public function destroy(Vendor $merchant)
    {
        // Delete logo and banner if exist
        if ($merchant->shop_logo && Storage::exists('public/vendors/' . $merchant->shop_logo)) {
            Storage::delete('public/vendors/' . $merchant->shop_logo);
        }
        if ($merchant->shop_banner && Storage::exists('public/vendors/' . $merchant->shop_banner)) {
            Storage::delete('public/vendors/' . $merchant->shop_banner);
        }
        
        $merchant->delete();

        return redirect()->route('main.merchants.index')->with('status', 'Merchant deleted successfully.');
    }

    public function updateStatus(Request $request, Vendor $merchant)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,suspended'
        ]);

        $merchant->update(['status' => $request->status]);

        return redirect()->back()->with('status', 'Merchant status updated successfully.');
    }
}