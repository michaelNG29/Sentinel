<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_id',
        'name',
        'type',
        'phone',
        'email',
        'capacity',
        'available_beds',
        'emergency_service',
        'status',
    ];

    protected $casts = [
        'emergency_service' => 'boolean',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
