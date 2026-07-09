<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable=[
        'name',
        'code',
        'description',
        'agency_id',
        'is_active',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

     public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function locations()
    {
        return $this->hasMany(Location::class);
    }
}
