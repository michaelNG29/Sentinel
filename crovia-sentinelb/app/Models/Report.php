<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [
        'reporter_id',
        'location_id',
        'agency_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
    ];

    public function reporter()
    {
        return $this->belongsTo(
            User::class,
            'reporter_id'
        );
    }

    public function location()
    {
        return $this->belongsTo(
            Location::class
        );
    }

    public function agency()
    {
        return $this->belongsTo(
            Agency::class
        );
    }
}
