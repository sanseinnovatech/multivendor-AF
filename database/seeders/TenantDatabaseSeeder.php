<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $db     = DB::connection('tenant');
        $schema = $db->getSchemaBuilder();
        $hasT = fn($t) => $schema->hasTable($t);
        $hasC = fn($t,$c) => $schema->hasColumn($t,$c);

        $db->statement('SET FOREIGN_KEY_CHECKS=0');
        $db->beginTransaction();

        try {
            // 0) isi master actions (termasuk 'vendors')
            $this->call(ActionsSeeder::class);

            // 1) pastikan role Admin ada
            $adminRoleId = null;
            if ($hasT('roles')) {
                $nameCol = null;
                foreach (['name','role_name','nama','title','label','role'] as $g) {
                    if ($hasC('roles',$g)) { $nameCol=$g; break; }
                }
                $payload = [];
                if ($nameCol) $payload[$nameCol] = 'Admin';
                if ($hasC('roles','created_at')) $payload['created_at']=now();
                if ($hasC('roles','updated_at')) $payload['updated_at']=now();

                if ($nameCol) {
                    $found = $db->table('roles')->where($nameCol,'Admin')->value('id');
                    $adminRoleId = $found ?: $db->table('roles')->insertGetId($payload);
                } else {
                    $adminRoleId = $db->table('roles')->insertGetId($payload);
                }
            }
            if (!$adminRoleId && $hasT('roles')) {
                $maybeOne = $db->table('roles')->where('id',1)->value('id');
                if ($maybeOne) $adminRoleId = 1;
            }

            // 2) user admin default (opsional)
            if ($hasT('users')) {
                $u = [];
                if ($hasC('users','name'))     $u['name']='Admin';
                if ($hasC('users','email'))    $u['email']='admin@local.test';
                if ($hasC('users','password')) $u['password']=Hash::make('password');
                if ($hasC('users','username')) $u['username']='admin';
                if ($hasC('users','approve'))  $u['approve']=1;
                if ($hasC('users','role_id') && $adminRoleId) $u['role_id']=$adminRoleId;
                if ($hasC('users','created_at')) $u['created_at']=now();
                if ($hasC('users','updated_at')) $u['updated_at']=now();

                $exists = isset($u['email']) ? $db->table('users')->where('email',$u['email'])->first() : null;
                if ($exists) $db->table('users')->where('id',$exists->id)->update($u);
                else $db->table('users')->insert($u);
            }

            // 3) PERMISSION = implementasi SQL kamu
            if ($adminRoleId && $hasT('actions') && $hasT('action_roles')) {
                // bersihkan sampah
                $db->table('action_roles')->whereNull('role_id')->orWhereNull('action_id')->delete();

                $fR=$hasC('action_roles','read');
                $fC=$hasC('action_roles','create');
                $fU=$hasC('action_roles','update');
                $fD=$hasC('action_roles','delete');
                $hasCA=$hasC('action_roles','created_at');
                $hasUA=$hasC('action_roles','updated_at');
                $now = now();

                // (a) UPDATE yang sudah ada → full access
                $upd=[];
                if ($fR) $upd['read']=1;
                if ($fC) $upd['create']=1;
                if ($fU) $upd['update']=1;
                if ($fD) $upd['delete']=1;
                if ($hasUA) $upd['updated_at']=$now;
                if ($upd) $db->table('action_roles')->where('role_id',$adminRoleId)->update($upd);

                // (b) INSERT yang belum ada
                $actionIds = $db->table('actions')->pluck('id')->filter()->values()->all();
                foreach (array_chunk($actionIds,200) as $chunk) {
                    $exists = $db->table('action_roles')
                        ->where('role_id',$adminRoleId)
                        ->whereIn('action_id',$chunk)
                        ->pluck('action_id')->all();

                    $rows=[];
                    foreach ($chunk as $aid) {
                        if (in_array($aid,$exists,true)) continue;
                        $row = ['role_id'=>$adminRoleId,'action_id'=>$aid];
                        if ($fR) $row['read']=1;
                        if ($fC) $row['create']=1;
                        if ($fU) $row['update']=1;
                        if ($fD) $row['delete']=1;
                        if ($hasCA) $row['created_at']=$now;
                        if ($hasUA) $row['updated_at']=$now;
                        $rows[]=$row;
                    }
                    if ($rows) $db->table('action_roles')->insert($rows);
                }
            }

            $db->commit();
        } catch (\Throwable $e) {
            $db->rollBack();
            $db->statement('SET FOREIGN_KEY_CHECKS=1');
            throw $e;
        }

        $db->statement('SET FOREIGN_KEY_CHECKS=1');
    }
}
