<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clocking extends Model
{
    protected $fillable = [
        'user_id','shift_id','type','occurred_at','flag','delta_minutes','meta',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'meta' => 'array',
    ];

    public function user()  { return $this->belongsTo(User::class); }
    public function shift() { return $this->belongsTo(Shift::class); }
}
