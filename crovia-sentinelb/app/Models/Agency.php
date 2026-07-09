<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agency extends Model
{
    use HasFactory;

    protected $fillable=[
        'name',
        'code',
        'type',
        'phone',
        'email',
        'location_id',
        'latitude',
        'longitude',
        'status',
        'country_id',
        'region_id',
        'city_id',
        'district_id',
    ];

    public function location()
    {
        return $this->belongsTo(
            Location::class
        );
    }

    public function country()
    {
        return $this->belongsTo(
            Country::class
        );
    }

    public function region()
    {
        return $this->belongsTo(
            Region::class
        );
    }

    public function city()
    {
        return $this->belongsTo(
            City::class
        );
    }

    public function district()
    {
        return $this->belongsTo(
            District::class
        );
    }

    public function responders()
    {
        return $this->hasMany(
            Responder::class
        );
    }

    public function dispatches()
    {
        return $this->hasMany(
            Dispatch::class
        );
    }

    public function ambulances()
    {
        return $this->hasMany(Ambulance::class);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }
}
