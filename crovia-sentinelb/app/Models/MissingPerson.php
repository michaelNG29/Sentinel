<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Concerns\HasVisibilityScope;

class MissingPerson extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable = [
        'reporter_id',
        'first_name',
        'last_name',
        'photo',
        'gender',
        'age',
        'last_seen_location',
        'last_seen_latitude',
        'last_seen_longitude',
        'last_seen_at',
        'description',
        'status'
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    public function reporter()
    {
        return $this->belongsTo(
            User::class,
            'reporter_id'
        );
    }
}
