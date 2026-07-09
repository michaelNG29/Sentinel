<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
   use HasFactory;

    protected $fillable = [
        'country_id',
        'name',
        'postal_code',
        'population',
    ];


    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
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
