<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends TenantModel
{
    use HasFactory, SoftDeletes;

    protected $table = 'roles';

    // Sesuaikan kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'role',
        'isAllLocation',
        'isOperator',
    ];

    // Pastikan kolom boolean benar2 terbaca boolean oleh Eloquent
    protected $casts = [
        'isAllLocation' => 'boolean',
        'isOperator'    => 'boolean',
        'deleted_at'    => 'datetime',
    ];

    /**
     * Relasi ke actions melalui pivot action_roles
     * Pivot menyimpan flag: read/create/update/delete
     */
    public function actions()
    {
        return $this->belongsToMany(Action::class, 'action_roles', 'role_id', 'action_id')
            ->withPivot(['read', 'create', 'update', 'delete'])
            ->withTimestamps();
    }

    /**
     * Relasi langsung ke baris pivot (jika perlu akses mentah)
     */
    public function access()
    {
        return $this->hasMany(ActionRole::class, 'role_id');
    }

    /**
     * (Opsional) Relasi ke users yang memakai role ini.
     * Bermanfaat untuk validasi ketika mau menghapus role.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * Rapikan data pivot saat force delete:
     * - detach relasi many-to-many
     * - hapus baris pivot (access)
     */
    protected static function booted()
    {
        static::deleting(function (self $role) {
            // saat soft delete tidak perlu detach
            if (method_exists($role, 'isForceDeleting') && $role->isForceDeleting()) {
                // putuskan relasi many-to-many
                $role->actions()->detach();
                // hapus baris pivot satu-per-satu (kalau ada FK)
                $role->access()->delete();
            }
        });
    }
}
