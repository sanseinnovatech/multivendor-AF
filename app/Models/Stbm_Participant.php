<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stbm_Participant extends TenantModel
{
    use HasFactory;
    protected $table = "stbm_participant";
    protected $fillable = ["name", "stbm_id"];
}
