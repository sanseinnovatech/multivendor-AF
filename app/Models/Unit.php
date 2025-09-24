<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function unittype()
    {
        return $this->belongsTo(UnitType::class, 'unit_type_id');
    }

    public function manufacture()
    {
        return $this->belongsTo(Manufacture::class);
    }

    
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function logbook()
    {
        return $this->hasMany(LogBook::class);
    }
}
