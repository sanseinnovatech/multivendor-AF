<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnsureTenantPermissions
{
    public function handle(Request $request, Closure $next)
    {
        // Hanya jalan di konteks tenant + user sudah login (guard default "web")
        if (!$request->route('vendor') || !Auth::check()) {
            return $next($request);
        }

        $db = DB::connection('tenant');

        try {
            // 1) Pastikan ada minimal 1 action
            $actionsCount = (int) $db->table('actions')->count();
            if ($actionsCount === 0) {
                // isi actions minimum (sesuaikan base_url dengan yang dipakai di sidebar)
                $now = now();
                $seed = [
                    ['name'=>'Users','parent_menu'=>'Master Data','base_url'=>'users','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Roles','parent_menu'=>'Master Data','base_url'=>'roles','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Locations','parent_menu'=>'Master Data','base_url'=>'locations','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Actions','parent_menu'=>'Master Data','base_url'=>'actions','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Status Checklist','parent_menu'=>'Master Data','base_url'=>'status-checklist','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Shift','parent_menu'=>'Master Data','base_url'=>'shift','created_at'=>$now,'updated_at'=>$now],
                    // tambahkan resource lain yang kamu tampilkan di sidebar:
                    ['name'=>'Vendors','parent_menu'=>'Master Data','base_url'=>'vendors','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Checklist','parent_menu'=>'Lainnya','base_url'=>'checklist','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Checklist Sections','parent_menu'=>'Lainnya','base_url'=>'checklist-sections','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Checklist Items','parent_menu'=>'Lainnya','base_url'=>'checklist-items','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Daily Report','parent_menu'=>'Report','base_url'=>'daily-report','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Monthly Report','parent_menu'=>'Report','base_url'=>'monthly-report','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'SWP','parent_menu'=>'Lainnya','base_url'=>'swp','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'STBM','parent_menu'=>'Lainnya','base_url'=>'stbm','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Manufactures','parent_menu'=>'Master Data','base_url'=>'manufactures','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Units','parent_menu'=>'Master Data','base_url'=>'units','created_at'=>$now,'updated_at'=>$now],
                    ['name'=>'Unit Type','parent_menu'=>'Master Data','base_url'=>'unit-type','created_at'=>$now,'updated_at'=>$now],
                ];
                $db->table('actions')->insert($seed);
            }

            // 2) Pastikan role Admin ada → ambil id-nya
            $roleAdminId = $db->table('roles')->whereIn(DB::raw('LOWER(role)'), ['admin','administrator','superadmin'])->value('id');
            if (!$roleAdminId) {
                // fallback: cari kolom nama role yang ada
                $rolesCols = $db->getSchemaBuilder()->getColumnListing('roles');
                $nameCol = collect(['role','name','role_name','nama','title','label'])->first(fn($c) => in_array($c,$rolesCols,true)) ?? 'role';
                $roleAdminId = $db->table('roles')->insertGetId([
                    $nameCol => 'Admin',
                    'created_at'=>now(),
                    'updated_at'=>now(),
                ]);
            }

            // 3) Pastikan user login punya role_id; kalau null → set ke Admin
            $user = Auth::user();
            if (property_exists($user, 'role_id') && empty($user->role_id)) {
                $db->table('users')->where('id', $user->id)->update(['role_id' => $roleAdminId, 'updated_at'=>now()]);
                // refresh instance auth
                $user->role_id = $roleAdminId;
            }

            // 4) Pastikan action_roles untuk role user terisi (full-access) → persis seperti SQL kamu
            $rid = (int) ($user->role_id ?? 0);
            if ($rid > 0) {
                $hasRead = (int) $db->table('action_roles')->where('role_id', $rid)->where('read', 1)->count();

                if ($hasRead === 0) {
                    // (a) update semua yang sudah ada → full access
                    $db->table('action_roles')->where('role_id', $rid)->update([
                        'read'=>1,'create'=>1,'update'=>1,'delete'=>1,'updated_at'=>now(),
                    ]);

                    // (b) insert untuk action-id yang belum ada
                    $actionIds = $db->table('actions')->pluck('id')->all();
                    if (!empty($actionIds)) {
                        $existing = $db->table('action_roles')->where('role_id',$rid)->pluck('action_id')->all();
                        $missing  = array_values(array_diff($actionIds, $existing));
                        $batch = [];
                        $now = now();
                        foreach ($missing as $aid) {
                            $batch[] = [
                                'role_id'=>$rid,'action_id'=>$aid,
                                'read'=>1,'create'=>1,'update'=>1,'delete'=>1,
                                'created_at'=>$now,'updated_at'=>$now,
                            ];
                        }
                        if ($batch) $db->table('action_roles')->insert($batch);
                    }
                }
            }

        } catch (\Throwable $e) {
            Log::warning('EnsureTenantPermissions failed: '.$e->getMessage());
        }

        return $next($request);
    }
}
