<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Daily extends Model
{
    use HasFactory;
    protected $table = 'dailies';

    protected $fillable = [
        'form_id',
        'user_id',
        'shift_id',
        'code_report',
        'date',
        'status_daily',
    ];

    /**
     * Relasi ke Form
     */
    public function form()
    {
        return $this->belongsTo(Form::class, 'form_id');
    }

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Shift
     */
    public function shift()
    {
        return $this->belongsTo(Shift::class, 'shift_id');
    }

    /**
     * Jika daily punya banyak detail (misalnya daily_items)
     */
    public function detail()
    {
        return $this->hasMany(DetailDaily::class, 'daily_id');
    }
}