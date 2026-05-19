<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteVisit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'device_type',
        'visited_at',
        'session_id',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
