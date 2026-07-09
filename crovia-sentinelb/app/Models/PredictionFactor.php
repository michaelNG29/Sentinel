<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PredictionFactor extends Model
{
    use HasFactory;

    protected $fillable = [
        'prediction_id',
        'factor_name',
        'factor_value',
        'weight'
    ];

    public function prediction()
    {
        return $this->belongsTo(
            Prediction::class
        );
    }
}
