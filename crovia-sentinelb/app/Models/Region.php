<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Region extends Model
{
    use HasFactory;

    protected $fillable = [
        'country_id',
        'name',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function cities()
    {
        return $this->belongsToMany(
            City::class,
            'districts',
            'region_id',
            'city_id'
        )->distinct();
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function department()
    {
        return $this->hasMany(Department::class);
    }

     public function incidents()
    {
        return $this->hasMany(Incident::class);
    }
}
