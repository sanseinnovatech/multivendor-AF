<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormSection extends Model
{
    use HasFactory;
    protected $table = "form_section";
    protected $fillable = ["name", "form_id"];

    public function items()
    {
        return $this->hasMany(FormItem::class, "form_section_id")->has('items');
    }
}
