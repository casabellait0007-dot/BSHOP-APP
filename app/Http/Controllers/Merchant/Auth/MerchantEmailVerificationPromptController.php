<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MerchantEmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request)
    {
        $merchant = $request->user('merchant');
        
        if (!$merchant) {
            return redirect()->route('merchant.login')
                ->with('error', 'Please login to verify your email.');
        }

        if ($merchant->hasVerifiedEmail()) {
            // If already verified, redirect based on status
            if ($merchant->isPending()) {
                return redirect()->route('merchant.review')
                    ->with('info', 'Email already verified. Account pending approval.');
            } elseif ($merchant->isApproved()) {
                return redirect()->intended(route('merchant.dashboard'));
            }
        }

        return view('merchant.auth.verify-email', [
            'merchant' => $merchant
        ]);
    }
}