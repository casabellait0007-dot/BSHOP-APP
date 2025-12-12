<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminEmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use App\Models\Admin;

class AdminVerifyEmailController extends Controller
{
    /**
     * Mark the authenticated admin's email address as verified.
     */
    public function __invoke(AdminEmailVerificationRequest $request): RedirectResponse
    {
        $admin = Admin::find($request->route('id'));
        
        if (!$admin) {
            return redirect()->route('main.login')->with('error', 'Invalid verification link.');
        }

        if ($admin->hasVerifiedEmail()) {
            return redirect()->route('main.login')->with('info', 'Email is already verified. Please login.');
        }

        $request->fulfill();

        // Don't auto-login, redirect to login page instead
        return redirect()->route('main.login')
            ->with('success', 'Email verified successfully! Please login to continue.');
    }
}