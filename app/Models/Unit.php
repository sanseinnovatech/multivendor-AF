<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use PermissionHelper;

class Unit extends TenantModel
{
    use HasFactory;

    protected $table   = 'units';
    protected $guarded = ['id'];

    /* =========================
     |  RELATIONSHIPS
     |  ========================= */

    /** Relasi ke TypeUnit (nama kolom FK: type_id) */
    public function typeUnit()
    {
        return $this->belongsTo(TypeUnit::class, 'type_id');
    }

    /** Backward-compat: beberapa view mungkin masih memanggil unittype() */
    public function unittype()
    {
        return $this->typeUnit();
    }

    /** Relasi ke Manufacture (default FK: manufacture_id) */
    public function manufacture()
    {
        return $this->belongsTo(Manufacture::class, 'manufacture_id');
    }

    /** Relasi ke Location (ikut data terhapus-SoftDeletes) */
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id')->withTrashed();
    }

    /** Relasi ke Daily report */
    public function daily()
    {
        return $this->hasMany(Daily::class, 'unit_id');
    }

    /* =========================
     |  SCOPES
     |  ========================= */

    /**
     * Filter Unit berdasarkan role & status operator.
     *
     * - Jika role mengandung 'operator' atau 'driver':
     *   - PermissionHelper::IsOperator() => hanya 'excavator' / 'loader'
     *   - selain itu => selain excavator/loader
     * - Role lain => tanpa filter tambahan.
     */
    public function scopeFilterByRole(Builder $query): Builder
    {
        $user = auth()->user();
        if (!$user || !$user->role) {
            return $query;
        }

        $roleName = strtolower($user->role->role ?? '');

        if (str_contains($roleName, 'operator') || str_contains($roleName, 'driver')) {
            $isOperator = method_exists(PermissionHelper::class, 'IsOperator')
                ? PermissionHelper::IsOperator()
                : false;

            if ($isOperator) {
                // Hanya Excavator / Loader
                return $query->whereHas('typeUnit', function ($q) {
                    $q->where('name', 'like', '%excavator%')
                      ->orWhere('name', 'like', '%loader%');
                });
            } else {
                // Selain Excavator / Loader
                return $query->whereHas('typeUnit', function ($q) {
                    $q->where(function ($sub) {
                        $sub->where('name', 'not like', '%excavator%')
                            ->where('name', 'not like', '%loader%');
                    });
                });
            }
        }

        return $query;
    }
}
