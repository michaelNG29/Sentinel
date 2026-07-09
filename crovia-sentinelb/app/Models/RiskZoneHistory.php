<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskZoneHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'name',
        'risk_type',
        'risk_score',
        'level',
        'description',
        'active',
    ];
}
