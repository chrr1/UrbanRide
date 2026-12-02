<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    protected $fillable = [
        'code_id',
        'name',
        'code',
        'type',
        'driver_name',
        'driver_avatar',
        'plate_number',
        'status',
        'status_text',
        'delay_minutes',
        'current_location_name',
        'next_stop_name',
        'estimated_arrival_next_stop',
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'delay_minutes' => 'integer',
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    public function transitRoutes(): HasMany
    {
        return $this->hasMany(TransitRoute::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->code_id,
            'name' => $this->name,
            'code' => $this->code,
            'type' => $this->type,
            'driverName' => $this->driver_name,
            'driverAvatar' => $this->driver_avatar ?? '',
            'plateNumber' => $this->plate_number,
            'status' => $this->status,
            'statusText' => $this->status_text,
            'delayMinutes' => $this->delay_minutes,
            'currentLocationName' => $this->current_location_name,
            'nextStopName' => $this->next_stop_name,
            'estimatedArrivalNextStop' => $this->estimated_arrival_next_stop,
            'latitude' => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
        ];
    }
}
