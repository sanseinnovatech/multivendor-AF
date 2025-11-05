<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\PermissionHelper;

class RoleAkses
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->route('vendor')) {
            abort(403, 'Tenant context required.');
        }

        $method  = strtolower($request->route()?->getActionMethod() ?? '');
        $ability = match (true) {
            in_array($method, ['index','show'])                     => 'read',
            in_array($method, ['create','store'])                   => 'create',
            in_array($method, ['edit','update'])                    => 'update',
            $method === 'destroy' || $request->isMethod('delete')   => 'delete',
            default                                                 => 'read',
        };

        $name = Route::currentRouteName();
        $key  = $name ? explode('.', $name)[0] : null;
        if (!$key) {
            $key = $request->segment(2) ?? '';
        }
        $key = trim($key, '/');

        if ($key === 'dashboard' || $key === '') {
            return $next($request);
        }

        if (!PermissionHelper::can($key, $ability)) {
            abort(403, 'Akses tidak diizinkan');
        }

        return $next($request);
    }
}
