<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = Admin::with('roles')->paginate(5);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'admin')->pluck('name', 'name')->all();
        $countryCodes = $this->getCountryCodes();
        
        return view('admin.users.create', compact('roles', 'countryCodes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email',
            'password' => 'required|string|min:8|max:20|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'roles' => 'required|array'
        ], [
            'name.required' => 'Please enter full name.',
            'email.required' => 'Please enter email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Please enter password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
            'phone.required' => 'Please enter phone number.',
            'roles.required' => 'Please select at least one role.',
        ]);

        $adminData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ];

        if ($request->hasFile('image')) {
            // Generate unique filename
            $imageName = time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            
            // Store image in storage_uploads/admins directory
            $request->image->storeAs('admins', $imageName, 'storage_uploads');
            
            // Save filename to database
            $adminData['image'] = $imageName;
        }

        $admin = Admin::create($adminData);
        $admin->syncRoles($request->roles);

        return redirect()->route('main.users.index')->with('success', 'Admin user created successfully.');
    }

    public function edit(Admin $user)
    {
        $roles = Role::where('guard_name', 'admin')->pluck('name', 'name')->all();
        $userRoles = $user->roles->pluck('name', 'name')->all();
        $countryCodes = $this->getCountryCodes();
        
        return view('admin.users.edit', compact('user', 'roles', 'userRoles', 'countryCodes'));
    }

    public function update(Request $request, Admin $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,' . $user->id,
            'password' => 'nullable|string|min:8|max:20|confirmed',
            'phone_country_code' => 'required|string|max:5',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'roles' => 'required|array'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_country_code' => $request->phone_country_code,
            'phone' => $request->phone,
            'address' => $request->address,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image && Storage::disk('storage_uploads')->exists('admins/' . $user->image)) {
                Storage::disk('storage_uploads')->delete('admins/' . $user->image);
            }
            
            // Generate new filename
            $imageName = time() . '_' . uniqid() . '.' . $request->image->getClientOriginalExtension();
            
            // Store new image
            $request->image->storeAs('admins', $imageName, 'storage_uploads');
            
            $data['image'] = $imageName;
        }

        $user->update($data);
        $user->syncRoles($request->roles);

        return redirect()->route('main.users.index')->with('success', 'Admin user updated successfully.');
    }

    public function show(Admin $user)
    {
        $user->load('roles', 'permissions');
        return view('admin.users.show', compact('user'));
    }

    public function destroy(Admin $user)
    {
        // Delete image from storage_uploads if exists
        if ($user->image && Storage::disk('storage_uploads')->exists('admins/' . $user->image)) {
            Storage::disk('storage_uploads')->delete('admins/' . $user->image);
        }
        
        $user->delete();
        return redirect()->route('main.users.index')->with('success', 'Admin user deleted successfully.');
    }

    // ✅ FIXED: Add this method to toggle email verification status
    public function toggleStatus(Admin $user)
    {
        $user->update([
            'email_verified_at' => $user->email_verified_at ? null : now()
        ]);
        
        $status = $user->email_verified_at ? 'verified' : 'unverified';
        return back()->with('success', "Admin email {$status} successfully.");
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