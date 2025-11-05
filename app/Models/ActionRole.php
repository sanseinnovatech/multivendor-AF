<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionRole extends TenantModel
{
    use HasFactory;

    protected $guarded = ['id'];

    public function action()
    {
        return $this->belongsTo(Action::class, 'action_id');
    }
}
