<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        // Jika guard tidak disebut, fallback ke ['web','central'] agar aman
        $guards = empty($guards) ? ['web','central'] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $vendor = $request->route('vendor');

                if ($guard === 'web') {
                    // sudah login sebagai TENANT
                    // pastikan ada vendor; jika tidak ada, jangan paksa redirect
                    if ($vendor) {
                        return redirect()->route('tenant.dashboard', ['vendor' => $vendor]);
                    }
                    // kalau tidak ada vendor, biarkan lanjut (hindari loop di central)
                    continue;
                }

                if ($guard === 'central') {
                    // sudah login sebagai CENTRAL
                    // di central context memang tanpa vendor
                    return redirect()->route('central.dashboard');
                }
            }
        }

        return $next($request);
    }
}
