<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'risk_zone_id',
        'crime_score',
        'accident_score',
        'health_score',
        'environment_score',
        'overall_score',
    ];
}
