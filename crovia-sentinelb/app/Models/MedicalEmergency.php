<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasVisibilityScope;

class MedicalEmergency extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable = [
        'user_id',
        'location_id',
        'emergency_type',
        'description',
        'severity',
        'status',
        'hospital_name',
        'ambulance_required'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
