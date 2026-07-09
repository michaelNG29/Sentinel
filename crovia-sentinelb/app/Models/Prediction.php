<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasVisibilityScope;

class Prediction extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable = [
        'location_id',
        'prediction_type',
        'risk_level',
        'probability',
        'predicted_date',
        'status'
    ];

    protected $casts = [
        'predicted_date' => 'datetime',
        'probability' => 'float'
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function factors()
    {
        return $this->hasMany(
            PredictionFactor::class
        );
    }
}
