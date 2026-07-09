<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasVisibilityScope;

class SosAlert extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable = [
        'user_id',
        'emergency_type',
        'latitude',
        'longitude',
        'agency_id',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
