<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Concerns\HasVisibilityScope;

class Dispatch extends Model
{
    use HasFactory;
    use HasVisibilityScope;

    protected $fillable = [
        'incident_id',
        'agency_id',
        'responder_id',
        'notes',
        'status',
        'assigned_at',
        'accepted_at',
        'completed_at'
    ];

    public function incident()
    {
        return $this->belongsTo(
            Incident::class
        );
    }

    public function agency()
    {
        return $this->belongsTo(
            Agency::class
        );
    }

    public function responder()
    {
        return $this->belongsTo(
            Responder::class
        );
    }
}
