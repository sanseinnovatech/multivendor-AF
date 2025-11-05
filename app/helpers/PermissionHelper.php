<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PermissionHelper
{
    private static function norm(string $s): string
    {
        return strtolower(str_replace(['/', '-', '_'], '', trim($s)));
    }

    /**
     * CENTRAL context = HANYA jika TIDAK ada {vendor} di route.
     * Kalau URL sudah /{vendor}/..., berarti TENANT context.
     */
    private static function isCentralContext(): bool
    {
        return request()->route('vendor') === null;
    }

    public static function hasAllAccess(?string $key = null): bool
    {
        if ($key === null || $key === '') {
            return self::isSuperAdmin();
        }
        $p = self::hasPermission($key);
        return (bool)($p->read ?? false)
            && (bool)($p->create ?? false)
            && (bool)($p->update ?? false)
            && (bool)($p->delete ?? false);
    }

    public static function hasAnyAccess(?string $key = null): bool
    {
        if ($key === null || $key === '') {
            if (self::isSuperAdmin()) return true;
            $map = self::getPermissionsMap();
            foreach ($map as $perm) {
                if ($perm->read || $perm->create || $perm->update || $perm->delete) return true;
            }
            return false;
        }
        $p = self::hasPermission($key);
        return (bool)($p->read ?? false)
            || (bool)($p->create ?? false)
            || (bool)($p->update ?? false)
            || (bool)($p->delete ?? false);
    }

    public static function hasAccess(string $key = '', string $ability = 'read'): bool
    {
        if ($key === '' || $key === null) {
            return self::hasAnyAccess(null);
        }
        return self::can($key, $ability);
    }

    /** Admin super-tenant? */
    private static function isSuperAdmin(): bool
    {
        if (self::isCentralContext()) return false;
        $u = Auth::user(); if (!$u) return false;

        try {
            // kolom role/role_name/name tergantung skema; fallback by list
            $col = null;
            $cols = DB::connection('tenant')->getSchemaBuilder()->getColumnListing('roles');
            foreach (['role','role_name','name','nama','title','label'] as $g) {
                if (in_array($g, $cols, true)) { $col = $g; break; }
            }
            if (!$col) return false;

            $r = DB::connection('tenant')->table('roles')->where('id', $u->role_id)->value($col);
            if (!$r) return false;
            return in_array(strtolower($r), ['admin','administrator','superadmin'], true);
        } catch (\Throwable) {
            return false;
        }
    }

    /** Map permission user: [slug/base_url => object{read,create,update,delete}] */
    public static function getPermissionsMap(): array
    {
        if (self::isCentralContext()) return [];
        $u = Auth::user(); if (!$u) return [];

        $vendor   = request()->route('vendor') ?? 'global';
        $cacheKey = "perm:{$vendor}:user:{$u->id}";

        return Cache::remember($cacheKey, 300, function () use ($u) {
            try {
                $rows = DB::connection('tenant')
                    ->table('actions')
                    ->join('action_roles', 'actions.id', '=', 'action_roles.action_id')
                    ->where('action_roles.role_id', $u->role_id)
                    ->get([
                        'actions.slug', 'actions.base_url',
                        'action_roles.read', 'action_roles.create', 'action_roles.update', 'action_roles.delete',
                    ]);

                $map = [];
                foreach ($rows as $r) {
                    $key = $r->slug ?: $r->base_url;
                    if (!$key) continue;
                    $map[$key] = (object)[
                        'read'   => (bool)$r->read,
                        'create' => (bool)$r->create,
                        'update' => (bool)$r->update,
                        'delete' => (bool)$r->delete,
                    ];
                }
                return $map;
            } catch (\Throwable) {
                return [];
            }
        });
    }

    /** Cek permission untuk key tertentu. */
    public static function hasPermission(string $routePath): object
    {
        $allTrue  = (object)['read'=>true,'create'=>true,'update'=>true,'delete'=>true];
        $allFalse = (object)['read'=>false,'create'=>false,'update'=>false,'delete'=>false];

        if (self::isCentralContext()) return $allFalse;

        $routePath = trim($routePath, '/');
        if ($routePath === '') return $allFalse;

        // BYPASS ADMIN TENANT
        if (self::isSuperAdmin()) return $allTrue;

        $map = self::getPermissionsMap();

        // exact
        if (isset($map[$routePath])) return $map[$routePath];

        // fuzzy by norm
        $want = self::norm($routePath);
        foreach ($map as $k => $perm) {
            if (self::norm($k) === $want) return $perm;
        }

        // alias umum
        $aliases = [
            'statuschecklist' => ['status-checklist','status_checklist','status'],
            'unittype'        => ['unit-type','unit_type','unittype'],
            'dailyreport'     => ['daily-report','daily_report','daily'],
            'monthlyreport'   => ['monthly-report','monthly_report','monthly'],
        ];
        if (isset($aliases[$want])) {
            foreach ($aliases[$want] as $alt) {
                foreach ($map as $k => $perm) {
                    if (self::norm($k) === self::norm($alt)) return $perm;
                }
            }
        }

        return $allFalse;
    }

    public static function can(string $key, string $ability='read'): bool
    {
        $p = self::hasPermission($key);
        return isset($p->{$ability}) ? (bool)$p->{$ability} : false;
    }

    public static function forgetCurrentUserCache(): void
    {
        if (self::isCentralContext()) return;
        $u = Auth::user(); if (!$u) return;
        $vendor = request()->route('vendor') ?? 'global';
        Cache::forget("perm:{$vendor}:user:{$u->id}");
    }
}
