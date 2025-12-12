<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class SocialAuthController extends Controller
{
    // Google Login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Google Callback
    public function handleGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')->user();
            
            return $this->handleSocialUser($user, 'google');
            
        } catch (Exception $e) {
            return redirect('/login')->with('error', 'Google authentication failed: '.$e->getMessage());
        }
    }

    // Facebook Login
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    // Facebook Callback
    public function handleFacebookCallback()
    {
        try {
            $user = Socialite::driver('facebook')->user();
            
            return $this->handleSocialUser($user, 'facebook');
            
        } catch (Exception $e) {
            return redirect('/login')->with('error', 'Facebook authentication failed: '.$e->getMessage());
        }
    }

    // Handle Social User (Common method for both providers)
    private function handleSocialUser($socialUser, $provider)
    {
        // Check if user already exists
        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user) {
            // Create new user
            $user = User::create([
                'name' => $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'password' => Hash::make(rand(100000, 999999)), // Random password
                'email_verified_at' => now(), // Social emails are considered verified
                'usertype' => 'user' // Default user type
            ]);
        } else {
            // Update existing user with provider information
            $user->update([
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
            ]);
        }

        // Log the user in
        Auth::login($user);

        // Redirect based on user type (maintaining your existing logic)
        if($user->usertype === 'admin') {
            return redirect('admin/dashboard');
        }
        
        return redirect()->route('home');
    }
}