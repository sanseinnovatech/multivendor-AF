<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Models\Tenant;
use Illuminate\Http\Request;

class TenantResolver
{
   public function handle(Request $request, Closure $next)
    {

        $code = $request->route('vendor');
        if (!$code) {

            return $next($request);
        }
        $tenant = Tenant::where('code', $code)->where('is_active', 1)->first();
        if (!$tenant) {
            abort(404, 'Tenant tidak ditemukan atau nonaktif.');
        }
        Config::set('database.connections.tenant', [
            'driver'    => 'mysql',
            'host'      => $tenant->db_host,
            'port'      => $tenant->db_port,
            'database'  => $tenant->db_database,
            'username'  => $tenant->db_username,
            'password'  => $tenant->db_password,
            'charset'   => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix'    => '',
            'strict'    => false,
        ]);
        DB::purge('tenant');
        DB::reconnect('tenant');

        Config::set('database.default', 'tenant');

        Config::set('session.cookie', 'sess_'.$code);
        Config::set('session.domain', null);
        Config::set('session.same_site', 'lax');
        Config::set('session.secure', false);

        URL::defaults(['vendor' => $code]);

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
