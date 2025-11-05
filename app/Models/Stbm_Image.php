<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stbm_Image extends TenantModel
{
    use HasFactory;
    protected $table = "stbm_image";
    protected $fillable = ["image", "stbm_id"];
}
