<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncidentCategory extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'description',
        'is_active'
    ];

    public function types()
    {
        return $this->hasMany(
            IncidentType::class
        );
    }

    /**
     * Get the incident updates for the category.
     */
    public function updates()
    {
        return $this->hasMany(
            IncidentUpdate::class
        );
    }
}
