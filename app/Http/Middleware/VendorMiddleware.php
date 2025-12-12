<?php

// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Symfony\Component\HttpFoundation\Response;

// class VendorMiddleware
// {
//     public function handle(Request $request, Closure $next): Response
//     {
//         if (!Auth::guard('vendor')->check()) {
//             return redirect()->route('seller.login')->with('error', 'Please login as vendor to access this page.');
//         }

//         $vendor = Auth::guard('vendor')->user();
        
//         if ($vendor->status !== 'approved') {
//             Auth::guard('vendor')->logout();
//             return redirect()->route('seller.login')->with('error', 'Your vendor account is pending approval. Please contact administrator.');
//         }

//         return $next($request);
//     }
// }