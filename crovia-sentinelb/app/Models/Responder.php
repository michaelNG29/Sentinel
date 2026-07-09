<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Responder extends Model
{
    use HasFactory;

    protected $fillable=[
        'agency_id',
        'user_id',
        'badge_number',
        'rank',
        'status'
    ];

    public function agency()
    {
        return $this->belongsTo(
            Agency::class
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    public function dispatches()
    {
        return $this->hasMany(
            Dispatch::class
        );
    }
}
