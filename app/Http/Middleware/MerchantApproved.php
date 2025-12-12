<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MerchantApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        // ဒီ middleware ကို လုံးဝမသုံးတော့ပါ
        // MerchantMiddleware ထဲမှာ အကုန်စစ်ထားပြီးသား
        return $next($request);
    }
}