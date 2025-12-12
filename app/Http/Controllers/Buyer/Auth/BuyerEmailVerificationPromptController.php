<?php

namespace App\Http\Controllers\Buyer\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BuyerEmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    public function __invoke(Request $request)
    {
        // If user is not logged in, redirect to login
        if (!$request->user()) {
            return redirect()->route('buyer.login')
                ->with('error', 'Please login first.');
        }
        
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->route('buyer.dashboard')
                    : view('buyer.auth.verify-email');
    }
}