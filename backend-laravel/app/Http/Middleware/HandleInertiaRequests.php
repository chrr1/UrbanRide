<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'wallet_balance' => (int) ($user->wallet_balance ?? 50000),
                ] : null,
            ],
            'tickets' => $user
                ? $user->tickets()->latest()->get()->map(fn ($t) => [
                    'id' => $t->ticket_code,
                    'routeId' => $t->route_id,
                    'routeTitle' => $t->route_title,
                    'vehicleName' => $t->vehicle_name,
                    'vehicleCode' => $t->vehicle_code,
                    'vehicleType' => $t->vehicle_type,
                    'driverName' => $t->driver_name,
                    'driverAvatar' => $t->driver_avatar ?? '',
                    'plateNumber' => $t->plate_number,
                    'originName' => $t->origin_name,
                    'destName' => $t->dest_name,
                    'departureTime' => $t->departure_time,
                    'arrivalTime' => $t->arrival_time,
                    'fare' => (int) $t->fare,
                    'passengerCount' => (int) $t->passenger_count,
                    'passengerName' => $t->passenger_name,
                    'paymentMethod' => $t->payment_method,
                    'purchasedAt' => $t->purchased_at,
                    'validUntil' => $t->valid_until,
                    'status' => $t->status,
                    'routeData' => $t->route_data,
                ])->values()->all()
                : [],
            'tripHistory' => $user
                ? $user->tripHistories()->latest()->get()->map(fn ($h) => [
                    'id' => (string) $h->id,
                    'origin' => $h->origin,
                    'destination' => $h->destination,
                    'routeName' => $h->route_name,
                    'date' => $h->date,
                    'durationMinutes' => (int) $h->duration_minutes,
                    'fare' => (int) $h->fare,
                    'transportType' => $h->transport_type,
                    'ticketCode' => $h->ticket_code,
                    'status' => $h->status,
                ])->values()->all()
                : [],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
