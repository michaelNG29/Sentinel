<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissingPersonReport extends Model
{
    use HasFactory;
    protected $fillable = [
        'report_id',
        'full_name',
        'age',
        'gender',
        'missing_since',
        'last_seen_location',
        'description',
        'status',
    ];
}
