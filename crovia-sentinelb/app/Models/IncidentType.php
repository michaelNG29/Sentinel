<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncidentType extends Model
{
    use HasFactory;

    protected $fillable=[
        'incident_category_id',
        'name',
        'description'
    ];

    public function category()
    {
        return $this->belongsTo(
            IncidentCategory::class
        );
    }

    public function incidents()
    {
        return $this->hasMany(
            Incident::class
        );
    }
}
