<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class TypeUnit extends TenantModel
{
    use HasFactory;

    // Pastikan sesuai dengan nama tabel di DB kamu
    protected $table = 'type_units';

    protected $fillable = ['name'];

    public function units()
    {
        return $this->hasMany(Unit::class, 'type_id');
    }
}
