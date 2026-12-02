<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_code',
        'route_id',
        'route_title',
        'vehicle_name',
        'vehicle_code',
        'vehicle_type',
        'driver_name',
        'driver_avatar',
        'plate_number',
        'origin_name',
        'dest_name',
        'departure_time',
        'arrival_time',
        'fare',
        'passenger_count',
        'passenger_name',
        'payment_method',
        'purchased_at',
        'valid_until',
        'status',
        'route_data',
    ];

    protected function casts(): array
    {
        return [
            'route_data' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
