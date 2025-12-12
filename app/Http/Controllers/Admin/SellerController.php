<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class SellerController extends Controller
{
    public function index()
    {
        $sellers = User::where('usertype', 'seller')->with('roles')->paginate(10);
        return view('admin.sellers.index', compact('sellers'));
    }

    public function create()
    {
        return view('admin.sellers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $sellerData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
            'usertype' => 'seller',
            'password' => Hash::make($request->password),
        ];

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_seller_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/sellers', $imageName);
            $sellerData['image'] = $imageName;
        }

        $seller = User::create($sellerData);
        
        // Assign seller role
        $sellerRole = Role::where('name', 'seller')->first();
        if ($sellerRole) {
            $seller->assignRole($sellerRole);
        }

        return redirect()->route('main.sellers.index')->with('success', 'Seller created successfully.');
    }

    public function show(User $seller)
    {
        if ($seller->usertype !== 'seller') {
            abort(404, 'Seller not found');
        }
        return view('admin.sellers.show', compact('seller'));
    }

    public function edit(User $seller)
    {
        if ($seller->usertype !== 'seller') {
            abort(404, 'Seller not found');
        }
        return view('admin.sellers.edit', compact('seller'));
    }

    public function update(Request $request, User $seller)
    {
        if ($seller->usertype !== 'seller') {
            abort(404, 'Seller not found');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $seller->id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $sellerData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $sellerData['password'] = Hash::make($request->password);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($seller->image && Storage::exists('public/sellers/' . $seller->image)) {
                Storage::delete('public/sellers/' . $seller->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '_seller_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/sellers', $imageName);
            $sellerData['image'] = $imageName;
        }

        $seller->update($sellerData);

        return redirect()->route('main.sellers.index')->with('success', 'Seller updated successfully.');
    }

    public function destroy(User $seller)
    {
        if ($seller->usertype !== 'seller') {
            abort(404, 'Seller not found');
        }

        // Delete image
        if ($seller->image && Storage::exists('public/sellers/' . $seller->image)) {
            Storage::delete('public/sellers/' . $seller->image);
        }

        $seller->delete();

        return redirect()->route('main.sellers.index')->with('success', 'Seller deleted successfully.');
    }
}