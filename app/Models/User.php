<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * App\Models\User
 *
 * Model user untuk tiap vendor (tenant). Secara default diarahkan
 * ke koneksi database 'tenant' yang sudah di-set di middleware TenantResolver.
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Pakai koneksi DB tenant (di-set dinamis per-request oleh middleware).
     *
     * @var string
     */
    protected $connection = 'tenant';

    /**
     * Nama tabel (opsional — biarkan 'users' default).
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * Kolom yang boleh di-mass assign.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'nik',
        'tgl_lahir',
        'no_hp',
        'location_id',
        'approve',
        'email_verified_at',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast kolom ke tipe native.
     *
     * Catatan:
     * - 'password' => 'hashed' akan otomatis meng-hash saat di-set.
     * - 'tgl_lahir' di-cast ke date.
     * - 'approve' di-cast ke boolean.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'tgl_lahir'         => 'date',
        'approve'           => 'boolean',
        'role_id'           => 'integer',
        'location_id'       => 'integer',
        'deleted_at'        => 'datetime',
    ];

    /**
     * Relasi ke Role.
     */
public function role()
{
    return $this->belongsTo(Role::class)->withDefault([
        'id' => null,
        'name' => 'Guest',
    ]);
}

    /**
     * Relasi ke Location.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Helper: cek apakah user memiliki role tertentu.
     *
     * @param  string|int  $role  (nama role atau id role)
     * @return bool
     */
    public function hasRole($role): bool
    {
        if (!$this->relationLoaded('role')) {
            $this->load('role');
        }

        if (is_numeric($role)) {
            return (int)$this->role_id === (int)$role;
        }

        return optional($this->role)->name === (string)$role;
    }

}
