<?php

namespace App\Http\Controllers\Merchant\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\MerchantEmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class MerchantVerifyEmailController extends Controller
{
    /**
     * Mark the authenticated merchant's email address as verified.
     */
    public function __invoke(MerchantEmailVerificationRequest $request): RedirectResponse
    {
        $merchant = \App\Models\Merchant::find($request->route('id'));
        
        if (!$merchant) {
            return redirect()->route('merchant.login')->with('error', 'Invalid verification link.');
        }

        if ($merchant->hasVerifiedEmail()) {
            // Already verified, check status and redirect
            if ($merchant->isPending()) {
                return redirect()->route('merchant.login')
                    ->with('info', 'Email already verified. Your account is pending admin approval.');
            } elseif ($merchant->isApproved()) {
                return redirect()->route('merchant.login')
                    ->with('success', 'Email already verified. You can now login.');
            }
            
            return redirect()->route('merchant.login')->with('info', 'Email is already verified. Please login.');
        }

        // Mark email as verified
        $request->fulfill();

        // Check merchant status
        if ($merchant->isPending()) {
            $message = 'Email verified successfully! Your account is pending admin approval. Please login and wait for approval.';
        } elseif ($merchant->isApproved()) {
            $message = 'Email verified successfully! Your account is approved. You can now login.';
        } else {
            $message = 'Email verified successfully!';
        }

        // DO NOT login automatically, redirect to login page
        return redirect()->route('merchant.login')
            ->with('success', $message);
    }
}