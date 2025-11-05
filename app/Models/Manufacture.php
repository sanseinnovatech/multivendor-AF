<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Manufacture extends TenantModel
{
    use HasFactory;

    protected $guarded = ['id'];
}
