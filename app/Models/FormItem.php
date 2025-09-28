<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormItem extends Model
{
    use HasFactory;
    protected $table = 'form_items';
    protected $fillable = ["form_section_id", "name"];
}
