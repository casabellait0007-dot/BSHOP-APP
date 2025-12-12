<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.auth.login');
    }

    public function showRegistrationForm()
    {
        return view('admin.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Admin::class],
            'password' => [
                'required', 
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'usertype' => 'admin',
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($admin));

        // Log in the admin
        Auth::guard('admin')->login($admin);

        // Send email verification notification
        $admin->sendEmailVerificationNotification();

        // Redirect to success page
        return redirect()->route('main.success');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('admin')->attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();

            $admin = Auth::guard('admin')->user();
            
            // Check if admin's email is verified
            if (!$admin->hasVerifiedEmail()) {
                return redirect()->route('main.verification.notice');
            }

            return redirect()->route('main.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('main.login');
    }

    public function success()
    {
        // Check if admin is logged in and not verified
        if (Auth::guard('admin')->check() && !Auth::guard('admin')->user()->hasVerifiedEmail()) {
            return view('admin.auth.success');
        }
        
        // If already verified, redirect to dashboard
        return redirect()->route('main.dashboard');
    }

    public function checkEmailVerification(Request $request)
    {
        if ($request->user('admin') && $request->user('admin')->hasVerifiedEmail()) {
            return response()->json(['verified' => true]);
        }
        
        return response()->json(['verified' => false]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:admins,email,' . Auth::guard('admin')->id()],
        ]);

        $admin = Auth::guard('admin')->user();
        $admin->email = $request->email;
        $admin->email_verified_at = null; 
        $admin->save();

        $admin->sendEmailVerificationNotification();

        return back()->with('success', 'Email address updated successfully. A new verification link has been sent to your new email address.');
    }
}