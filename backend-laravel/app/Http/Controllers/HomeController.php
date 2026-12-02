<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(Request $request): Response
    {
        $locations = Location::orderBy('id')->get()->map->toFrontendArray()->values()->all();

        $fromCode = $request->query('from', '');
        $toCode = $request->query('to', '');
        $preference = $request->query('preference', 'recommended');

        $fromLoc = $fromCode ? Location::where('code', $fromCode)->first() : null;
        $toLoc = $toCode ? Location::where('code', $toCode)->first() : null;

        $query = TransitRoute::with('vehicle');

        if ($preference === 'fastest') {
            $query->orderBy('total_duration_minutes', 'asc');
        } elseif ($preference === 'cheapest') {
            $query->orderBy('fare', 'asc');
        } elseif ($preference === 'least_transfers') {
            $query->orderBy('stops_count', 'asc');
        } else {
            $query->orderBy('id', 'asc');
        }

        $routes = $query->get()->map(function (TransitRoute $route) use ($fromLoc, $toLoc) {
            $data = $route->toFrontendArray();

            // Jika pengguna memilih asal & tujuan spesifik, sesuaikan koordinat rute, halte, dan kendaraan
            if ($fromLoc && $toLoc && $fromLoc->code !== $toLoc->code) {
                $midLat = ($fromLoc->latitude + $toLoc->latitude) / 2;
                $midLng = ($fromLoc->longitude + $toLoc->longitude) / 2;

                $data['stops'] = [
                    [
                        'id' => 'stop-origin',
                        'name' => $fromLoc->name . ' (Start)',
                        'time' => $data['departureTime'],
                        'latitude' => (float) $fromLoc->latitude,
                        'longitude' => (float) $fromLoc->longitude,
                        'passed' => true,
                    ],
                    [
                        'id' => 'stop-mid',
                        'name' => 'Transit Point',
                        'time' => $data['departureTime'],
                        'latitude' => round($midLat, 6),
                        'longitude' => round($midLng, 6),
                        'passed' => false,
                    ],
                    [
                        'id' => 'stop-dest',
                        'name' => $toLoc->name . ' (Destination)',
                        'time' => $data['arrivalTime'],
                        'latitude' => (float) $toLoc->latitude,
                        'longitude' => (float) $toLoc->longitude,
                        'passed' => false,
                    ],
                ];

                $data['polylineCoordinates'] = [
                    [(float) $fromLoc->latitude, (float) $fromLoc->longitude],
                    [round($midLat, 6), round($midLng, 6)],
                    [(float) $toLoc->latitude, (float) $toLoc->longitude],
                ];

                if (! empty($data['legs'])) {
                    $data['legs'][0]['fromName'] = $fromLoc->name;
                    $lastIdx = count($data['legs']) - 1;
                    $data['legs'][$lastIdx]['toName'] = $toLoc->name;
                }

                if (! empty($data['vehicle'])) {
                    $data['vehicle']['latitude'] = (float) $fromLoc->latitude;
                    $data['vehicle']['longitude'] = (float) $fromLoc->longitude;
                    $data['vehicle']['currentLocationName'] = $fromLoc->name;
                    $data['vehicle']['nextStopName'] = $toLoc->name;
                }
            }

            return $data;
        })->values()->all();

        $stats = [
            'activeRoutes' => TransitRoute::count(),
            'stationsCount' => Location::count(),
            'liveVehicles' => Vehicle::count(),
            'transitLines' => Vehicle::distinct('type')->count('type') + TransitRoute::count(),
        ];

        return Inertia::render('Home', [
            'locations' => $locations,
            'routes' => $routes,
            'stats' => $stats,
            'searchFilters' => [
                'from' => $fromCode,
                'to' => $toCode,
                'preference' => $preference,
            ],
        ]);
    }

    public function checkout(Request $request): Response
    {
        $routes = TransitRoute::with('vehicle')->orderBy('id')->get()->map->toFrontendArray()->values()->all();

        return Inertia::render('Checkout', [
            'routeId' => $request->query('routeId', ''),
            'routes' => $routes,
        ]);
    }
}
