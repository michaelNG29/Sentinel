<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Neighborhood extends Model
{
    /** @use HasFactory<\Database\Factories\NeighborhoodFactory> */
    use HasFactory;
    protected $fillable = [
        'district_id',
        'name',
        //'code',
    ];

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
