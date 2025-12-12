<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MerchantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated as merchant
        if (!Auth::guard('merchant')->check()) {
            // Allow access to review page even if not logged in
            if ($request->route()->getName() === 'merchant.review') {
                return $next($request);
            }
            
            return redirect()->route('merchant.login')
                ->with('error', 'Please login as merchant to access this page.');
        }

        $merchant = Auth::guard('merchant')->user();
        
        // Define routes that are allowed for all merchants (even unverified)
        $allowedRoutesForAll = [
            'merchant.verification.notice',
            'merchant.verification.send',
            'merchant.verification.check',
            'merchant.verification.update-email',
            'merchant.logout',
            'merchant.password.confirm',
            'merchant.review'
        ];
        
        // Step 1: Check email verification
        if (!$merchant->hasVerifiedEmail() && 
            !in_array($request->route()->getName(), $allowedRoutesForAll)) {
            return redirect()->route('merchant.verification.notice')
                ->with('warning', 'Please verify your email address first.');
        }

        // Step 2: Check merchant status
        if ($merchant->isPending()) {
            // Allow access to review page, verification pages, and logout only
            if (!in_array($request->route()->getName(), $allowedRoutesForAll)) {
                return redirect()->route('merchant.review')
                    ->with('info', 'Your account is pending approval. You can only access the review page.');
            }
        } elseif ($merchant->isRejected() || $merchant->isSuspended()) {
            // Logout and redirect to login for rejected/suspended accounts
            Auth::guard('merchant')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            $statusMessage = $merchant->isRejected() ? 'rejected' : 'suspended';
            return redirect()->route('merchant.login')
                ->with('error', "Your account has been {$statusMessage}. Please contact administrator.");
        }

        // Step 3: For approved and verified merchants, allow access to all protected routes
        if ($merchant->isApproved() && $merchant->hasVerifiedEmail()) {
            return $next($request);
        }

        // If somehow none of the above conditions matched, continue
        return $next($request);
    }
}