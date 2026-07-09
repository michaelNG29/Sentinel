<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
     use HasFactory;

    protected $fillable = [
        'name',
        'iso2',
        'iso3',
        'phone_code',
        'currency',
        'capital',
        'flag',
        'status',
    ];

    public function regions()
    {
        return $this->hasMany(Region::class);
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function districts()
    {
        return $this->hasManyThrough(
            District::class,
            City::class,
            'country_id',
            'city_id',
            'id',
            'id'
        );
    }

     public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
}
