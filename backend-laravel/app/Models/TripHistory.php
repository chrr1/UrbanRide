<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripHistory extends Model
{
    protected $fillable = [
        'user_id',
        'origin',
        'destination',
        'route_name',
        'date',
        'duration_minutes',
        'fare',
        'transport_type',
        'ticket_code',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
