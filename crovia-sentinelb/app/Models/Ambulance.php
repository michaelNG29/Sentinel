<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ambulance extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'registration_number',
        'model',
        'capacity',
        'status',
        'latitude',
        'longitude',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }
}
