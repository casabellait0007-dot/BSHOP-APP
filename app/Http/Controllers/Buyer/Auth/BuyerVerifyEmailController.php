<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Verified;

class BuyerVerifyEmailController extends Controller
{
    /**
     * Handle email verification
     */
    public function __invoke(Request $request): RedirectResponse
    {
        // Get user ID and hash from URL
        $userId = $request->route('id');
        $hash = $request->route('hash');
        
        // Find user by ID
        $user = User::find($userId);
        
        // If user not found
        if (!$user) {
            return redirect()->route('buyer.register')
                ->with('error', 'Invalid verification link. User not found.');
        }
        
        // Check if already verified
        if ($user->hasVerifiedEmail()) {
            return redirect()->route('buyer.login')
                ->with('info', 'Your email is already verified. Please login.');
        }
        
        // Verify hash matches
        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return redirect()->route('buyer.register')
                ->with('error', 'Invalid verification link.');
        }
        
        // Mark email as verified
        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }
        
        // Redirect to login with success message
        return redirect()->route('buyer.login')
            ->with('success', 'Email verified successfully! You can now login to your account.');
    }
}