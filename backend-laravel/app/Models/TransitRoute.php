<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransitRoute extends Model
{
    protected $fillable = [
        'code_id',
        'title',
        'badge',
        'total_duration_minutes',
        'fare',
        'departure_time',
        'arrival_time',
        'stops_count',
        'transport_types',
        'vehicle_id',
        'legs',
        'stops',
        'polyline_coordinates',
    ];

    protected function casts(): array
    {
        return [
            'total_duration_minutes' => 'integer',
            'fare' => 'integer',
            'stops_count' => 'integer',
            'transport_types' => 'array',
            'legs' => 'array',
            'stops' => 'array',
            'polyline_coordinates' => 'array',
        ];
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->code_id,
            'title' => $this->title,
            'badge' => $this->badge,
            'totalDurationMinutes' => (int) $this->total_duration_minutes,
            'fare' => (int) $this->fare,
            'departureTime' => $this->departure_time,
            'arrivalTime' => $this->arrival_time,
            'stopsCount' => (int) $this->stops_count,
            'transportTypes' => $this->transport_types ?? [],
            'vehicle' => $this->vehicle ? $this->vehicle->toFrontendArray() : null,
            'legs' => $this->legs ?? [],
            'stops' => $this->stops ?? [],
            'polylineCoordinates' => $this->polyline_coordinates ?? [],
        ];
    }
}
