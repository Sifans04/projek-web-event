<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BuyerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'buyer') {
            abort(403, 'Kamu tidak memiliki akses ke halaman pembeli.');
        }

        return $next($request);
    }
}
