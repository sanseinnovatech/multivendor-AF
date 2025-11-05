<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('action_roles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('action_id');
            $table->tinyInteger('read')->default(0);
            $table->tinyInteger('create')->default(0);
            $table->tinyInteger('update')->default(0);
            $table->tinyInteger('delete')->default(0);
            $table->timestamps();

            // Optional: tambah index biar cepat
            $table->index(['role_id', 'action_id']);
        });

        // ====== DEFAULT SEED (opsional; akan dilewati jika tables belum ada) ======
        try {
            // pastikan tabel roles & actions sudah ada
            if (Schema::hasTable('roles') && Schema::hasTable('actions')) {
                // cari kolom nama role (beragam di projectmu)
                $roleNameCol = null;
                foreach (['role', 'name', 'role_name', 'title', 'label'] as $guess) {
                    if (Schema::hasColumn('roles', $guess)) { $roleNameCol = $guess; break; }
                }

                // ambil id role Admin
                $adminRoleId = null;
                if ($roleNameCol) {
                    $adminRoleId = DB::table('roles')->where($roleNameCol, 'Admin')->value('id');
                }

                // kalau belum ada role Admin, buat minimal
                if (!$adminRoleId) {
                    $insertRole = ['created_at' => now(), 'updated_at' => now()];
                    if ($roleNameCol) {
                        $insertRole[$roleNameCol] = 'Admin';
                    }
                    $adminRoleId = DB::table('roles')->insertGetId($insertRole);
                }

                // ambil semua action id
                $actionIds = DB::table('actions')->pluck('id')->all();
                if (!empty($actionIds) && $adminRoleId) {
                    $now = now();

                    // Ambil action_id yang sudah terpasang ke role Admin agar tidak double
                    $existing = DB::table('action_roles')
                        ->where('role_id', $adminRoleId)
                        ->pluck('action_id')
                        ->all();

                    $toInsert = [];
                    foreach ($actionIds as $aid) {
                        if (!in_array($aid, $existing, true)) {
                            $toInsert[] = [
                                'role_id'    => $adminRoleId,
                                'action_id'  => $aid,
                                'read'       => 1,
                                'create'     => 1,
                                'update'     => 1,
                                'delete'     => 1,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        } else {
                            // kalau sudah ada, pastikan di-update jadi full access
                            DB::table('action_roles')
                                ->where('role_id', $adminRoleId)
                                ->where('action_id', $aid)
                                ->update([
                                    'read'       => 1,
                                    'create'     => 1,
                                    'update'     => 1,
                                    'delete'     => 1,
                                    'updated_at' => $now,
                                ]);
                        }
                    }

                    if (!empty($toInsert)) {
                        DB::table('action_roles')->insert($toInsert);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Jangan gagalkan migration kalau seeding gagal
            // Log kalau perlu: \Log::warning('Seed action_roles gagal: '.$e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('action_roles');
    }
};
