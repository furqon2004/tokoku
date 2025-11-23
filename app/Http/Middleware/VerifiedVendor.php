<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifiedVendor
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->role === 'vendor' && !$request->user()->is_verified) {
            return redirect()->route('vendor.pending')
                ->with('error', 'Akun vendor Anda menunggu verifikasi admin.');
        }

        return $next($request);
    }
}
