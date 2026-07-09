<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasVisibilityScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Incident extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable=[
        'title',
        'uuid',
        'description',
        'status',
        'severity',

        'reporter_id',
        'incident_category_id',
        'incident_type_id',
        'location_id',
        'agency_id',
        'latitude',
        'longitude',
        //'region_id',
       // 'city_id',
       // 'district_id',
        'reported_at',
        'resolved_at'
    ];

    protected $casts=[
        'reported_at'=>'datetime',
        'resolved_at'=>'datetime'
    ];

    protected static function booted(): void
    {
        static::creating(function (self $incident): void {
            if (empty($incident->uuid)) {
                $incident->uuid = (string) Str::uuid();
            }
        });
    }

    public function reporter()
    {
        return $this->belongsTo(
            User::class,
            'reporter_id'
        );
    }

    public function category()
    {
        return $this->belongsTo(
            IncidentCategory::class,
            'incident_category_id'
        );
    }

    public function type()
    {
        return $this->belongsTo(
            IncidentType::class,
            'incident_type_id'
        );
    }

    public function location()
    {
        return $this->belongsTo(
            Location::class
        );
    }

   /* public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }*/

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function media()
    {
        return $this->hasMany(
            IncidentMedia::class
        );
    }

    public function updates()
    {
        return $this->hasMany(
            IncidentUpdate::class
        );
    }

    public function dispatches()
    {
        return $this->hasMany(
            Dispatch::class
        );
    }
}
