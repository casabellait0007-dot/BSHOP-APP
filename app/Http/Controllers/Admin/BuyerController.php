<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class BuyerController extends Controller
{
    public function index()
    {
        // Get users with 'user' role (buyers)
        $buyers = User::role('user')
            ->with('roles')
            ->latest()
            ->paginate(5);
            
        return view('admin.buyers.index', compact('buyers'));
    }

    public function create()
    {
        $countryCodes = $this->getCountryCodes();
        $roles = Role::where('guard_name', 'web')->get();
        return view('admin.buyers.create', compact('countryCodes', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:20|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'usertype' => 'nullable|string|in:user,seller,premium-user',
            'status' => 'nullable|string|in:active,inactive,suspended',
        ]);

        $buyerData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'usertype' => $request->usertype ?? 'user',
            'status' => $request->status ?? 'active',
            'email_verified_at' => $request->email_verified ? now() : null,
        ];

        if ($request->hasFile('image')) {
            // Generate unique filename
            $imageName = time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            
            // Store image in storage_uploads/buyers directory
            $request->image->storeAs('buyers', $imageName, 'storage_uploads');
            
            // Save filename to database
            $buyerData['image'] = $imageName;
        }

        $buyer = User::create($buyerData);
        
        // Assign role
        if ($request->role) {
            $role = Role::where('name', $request->role)->where('guard_name', 'web')->first();
            if ($role) {
                $buyer->assignRole($role);
            }
        } else {
            $buyer->assignRole('user');
        }

        return redirect()->route('main.buyers.index')->with('success', 'Buyer created successfully.');
    }

    public function edit(User $buyer)
    {
        $countryCodes = $this->getCountryCodes();
        $roles = Role::where('guard_name', 'web')->get();
        return view('admin.buyers.edit', compact('buyer', 'countryCodes', 'roles'));
    }

    public function update(Request $request, User $buyer)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $buyer->id,
            'password' => 'nullable|string|min:8|max:20|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'usertype' => 'nullable|string|in:user,seller,premium-user',
            'status' => 'nullable|string|in:active,inactive,suspended',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
            'usertype' => $request->usertype ?? $buyer->usertype,
            'status' => $request->status ?? $buyer->status,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->has('email_verified')) {
            $data['email_verified_at'] = $request->email_verified ? now() : null;
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($buyer->image && Storage::disk('storage_uploads')->exists('buyers/' . $buyer->image)) {
                Storage::disk('storage_uploads')->delete('buyers/' . $buyer->image);
            }
            
            // Generate new filename
            $imageName = time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            
            // Store new image
            $request->image->storeAs('buyers', $imageName, 'storage_uploads');
            
            $data['image'] = $imageName;
        }

        $buyer->update($data);
        
        // Update role
        if ($request->role) {
            $buyer->roles()->detach();
            $role = Role::where('name', $request->role)->where('guard_name', 'web')->first();
            if ($role) {
                $buyer->assignRole($role);
            }
        }

        return redirect()->route('main.buyers.index')->with('success', 'Buyer updated successfully.');
    }

    public function show(User $buyer)
    {
        $buyer->load('roles');
        return view('admin.buyers.show', compact('buyer'));
    }

    public function destroy(User $buyer)
    {
        // Delete image if exists
        if ($buyer->image && Storage::disk('storage_uploads')->exists('buyers/' . $buyer->image)) {
            Storage::disk('storage_uploads')->delete('buyers/' . $buyer->image);
        }
        
        $buyer->delete();
        return redirect()->route('main.buyers.index')->with('success', 'Buyer deleted successfully.');
    }

    public function toggleStatus(User $buyer)
    {
        $buyer->update([
            'status' => $buyer->status === 'active' ? 'inactive' : 'active'
        ]);
        
        return back()->with('success', 'Buyer status updated successfully.');
    }

    public function verifyEmail(User $buyer)
    {
        $buyer->update([
            'email_verified_at' => $buyer->email_verified_at ? null : now()
        ]);
        
        $status = $buyer->email_verified_at ? 'verified' : 'unverified';
        return back()->with('success', "Buyer email {$status} successfully.");
    }

    private function getCountryCodes()
    {
        return [
            '+95' => 'Myanmar (+95)',
            '+1' => 'USA (+1)',
            '+44' => 'UK (+44)',
            '+91' => 'India (+91)',
            '+86' => 'China (+86)',
            '+81' => 'Japan (+81)',
            '+82' => 'South Korea (+82)',
            '+65' => 'Singapore (+65)',
            '+60' => 'Malaysia (+60)',
            '+66' => 'Thailand (+66)'
        ];
    }
}