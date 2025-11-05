<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Swp extends TenantModel
{
    use HasFactory;
    protected $table = 'swp';

    protected $fillable = [
        'title',
        'file',
    ];
}
