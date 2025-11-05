<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        if (!$request->expectsJson()) {
            $vendor = $request->route('vendor');

            // Jika sedang di tenant, paksa ke {vendor}/login (nama route 'login' ada di auth scaffolding tenant)
            if ($vendor) {
                return route('login', ['vendor' => $vendor]);
            }

            // Jika central, arahkan ke central.login
            return route('central.login');
        }
    }
}
