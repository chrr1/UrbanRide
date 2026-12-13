<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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

        $fromLoc = $this->resolveLocation(
            $fromCode,
            $request->query('from_name'),
            $request->query('from_lat'),
            $request->query('from_lng')
        );
        $toLoc = $this->resolveLocation(
            $toCode,
            $request->query('to_name'),
            $request->query('to_lat'),
            $request->query('to_lng')
        );

        $routes = $this->buildDynamicRoutes($fromLoc, $toLoc, $preference, $locations);

        $stats = [
            'activeRoutes' => count($routes),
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

    /**
     * Pencarian lokasi gratis khusus area Solo (Surakarta) menggabungkan DB MySQL + Photon/OSM API.
     */
    public function searchLocations(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['data' => []]);
        }

        $dbMatches = Location::where('name', 'like', "%{$q}%")
            ->orWhere('address', 'like', "%{$q}%")
            ->limit(4)
            ->get()
            ->map->toFrontendArray()
            ->values()
            ->all();

        $cacheKey = 'solo_geo_' . md5(mb_strtolower($q));
        $apiMatches = Cache::remember($cacheKey, 600, function () use ($q) {
            try {
                $response = Http::timeout(4)->get('https://photon.komoot.io/api/', [
                    'q' => $q . ' Surakarta',
                    'lat' => -7.5755,
                    'lon' => 110.8243,
                    'limit' => 5,
                ]);

                if (! $response->successful()) {
                    return [];
                }

                $features = $response->json('features', []);
                $results = [];

                foreach ($features as $idx => $feat) {
                    $coords = $feat['geometry']['coordinates'] ?? null;
                    $props = $feat['properties'] ?? [];
                    if (! $coords || count($coords) < 2) {
                        continue;
                    }

                    $lng = (float) $coords[0];
                    $lat = (float) $coords[1];

                    if ($lat < -7.72 || $lat > -7.45 || $lng < 110.68 || $lng > 110.98) {
                        continue;
                    }

                    $name = $props['name'] ?? $props['street'] ?? $q;
                    $addressParts = array_filter([
                        $props['street'] ?? null,
                        $props['district'] ?? $props['suburb'] ?? null,
                        $props['city'] ?? 'Surakarta',
                    ]);

                    $results[] = [
                        'id' => 'osm-' . ($props['osm_id'] ?? $idx),
                        'name' => $name,
                        'category' => 'landmark',
                        'address' => implode(', ', $addressParts) ?: 'Surakarta, Jawa Tengah',
                        'latitude' => $lat,
                        'longitude' => $lng,
                    ];
                }

                return $results;
            } catch (\Throwable) {
                return [];
            }
        });

        $merged = $dbMatches;
        $seen = array_map(fn ($l) => mb_strtolower($l['name']), $dbMatches);

        foreach ($apiMatches as $item) {
            $key = mb_strtolower($item['name']);
            if (! in_array($key, $seen, true)) {
                $merged[] = $item;
                $seen[] = $key;
            }
        }

        return response()->json(['data' => array_slice($merged, 0, 7)]);
    }

    public function checkout(Request $request): Response
    {
        $locations = Location::orderBy('id')->get()->map->toFrontendArray()->values()->all();

        $fromLoc = $this->resolveLocation(
            $request->query('from', ''),
            $request->query('from_name'),
            $request->query('from_lat'),
            $request->query('from_lng')
        );
        $toLoc = $this->resolveLocation(
            $request->query('to', ''),
            $request->query('to_name'),
            $request->query('to_lat'),
            $request->query('to_lng')
        );

        $routes = $this->buildDynamicRoutes(
            $fromLoc,
            $toLoc,
            $request->query('preference', 'recommended'),
            $locations
        );

        return Inertia::render('Checkout', [
            'routeId' => $request->query('routeId', ''),
            'routes' => $routes,
        ]);
    }

    private function buildDynamicRoutes(
        ?array $fromLoc,
        ?array $toLoc,
        string $preference,
        array $allLocations
    ): array {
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

        $rawDistanceKm = ($fromLoc && $toLoc)
            ? $this->haversineKm($fromLoc['latitude'], $fromLoc['longitude'], $toLoc['latitude'], $toLoc['longitude'])
            : null;
        $distanceKm = $rawDistanceKm !== null ? $rawDistanceKm * 1.3 : null;

        $mapped = $query->get()->map(function (TransitRoute $route) use ($fromLoc, $toLoc, $distanceKm, $rawDistanceKm, $allLocations) {
            $data = $route->toFrontendArray();

            if (! $fromLoc || ! $toLoc || ($fromLoc['name'] === $toLoc['name'])) {
                return $data;
            }

            $vehicleType = $data['vehicle']['type'] ?? 'bus';
            $boardingStop = $this->findNearestStop($fromLoc, $allLocations, $vehicleType) ?? $fromLoc;
            $alightingStop = $this->findNearestStop($toLoc, $allLocations, $vehicleType, $boardingStop['name']) ?? $toLoc;

            $walkToKm = $this->haversineKm(
                $fromLoc['latitude'],
                $fromLoc['longitude'],
                $boardingStop['latitude'],
                $boardingStop['longitude']
            );
            $walkFromKm = $this->haversineKm(
                $toLoc['latitude'],
                $toLoc['longitude'],
                $alightingStop['latitude'],
                $alightingStop['longitude']
            );
            $rideKm = $this->haversineKm(
                $boardingStop['latitude'],
                $boardingStop['longitude'],
                $alightingStop['latitude'],
                $alightingStop['longitude']
            ) * 1.3;

            // Filter kelayakan moda:
            // - Jika halte naik & turun tetap sama, moda tersebut tidak masuk akal untuk dipakai
            // - KRL hanya relevan jika jarak perjalanan >= 2.5 km dan kedua ujung dekat stasiun (<= 2.0 km)
            if ($boardingStop['name'] === $alightingStop['name']) {
                return null;
            }
            if ($vehicleType === 'train') {
                if (
                    ($rawDistanceKm !== null && $rawDistanceKm < 2.5)
                    || $walkToKm > 2.0
                    || $walkFromKm > 2.0
                ) {
                    return null;
                }
            }

            // Jika lokasi asal dan tujuan sangat dekat (< 1.2 km), cukup tampilkan Feeder / jalur tercepat
            if ($rawDistanceKm !== null && $rawDistanceKm < 1.2 && $data['badge'] === 'FASTEST') {
                return null;
            }

            $midStop = $this->findIntermediateStop($boardingStop, $alightingStop, $allLocations, $vehicleType);

            $walkToMin = $walkToKm < 0.12 || $boardingStop['name'] === $fromLoc['name']
                ? 0
                : max(2, (int) round($walkToKm * 12));
            $walkFromMin = $walkFromKm < 0.12 || $alightingStop['name'] === $toLoc['name']
                ? 0
                : max(2, (int) round($walkFromKm * 12));

            $km = max(0.8, $rideKm);
            $speedFactor = $data['badge'] === 'FASTEST' ? 2.2 : ($data['badge'] === 'RECOMMENDED' ? 2.5 : 3.0);
            $rideMin = max(4, (int) round($km * $speedFactor));
            $totalMin = $walkToMin + $rideMin + $walkFromMin;

            $dep = now();
            $arr = now()->addMinutes($totalMin);
            $data['totalDurationMinutes'] = $totalMin;
            $data['departureTime'] = $dep->format('H:i');
            $data['arrivalTime'] = $arr->format('H:i');

            if ($data['badge'] === 'CHEAPEST') {
                $data['fare'] = 3700;
            } elseif ($data['badge'] === 'FASTEST') {
                $data['fare'] = $km > 6 ? 5500 : 4500;
            } else {
                $data['fare'] = 8000;
            }

            $stops = [
                [
                    'id' => 'stop-origin',
                    'name' => $fromLoc['name'] . ' (Start)',
                    'time' => $dep->format('H:i'),
                    'latitude' => $fromLoc['latitude'],
                    'longitude' => $fromLoc['longitude'],
                    'passed' => true,
                ],
            ];

            if ($boardingStop['name'] !== $fromLoc['name']) {
                $stops[] = [
                    'id' => 'stop-board',
                    'name' => $boardingStop['name'],
                    'time' => $dep->copy()->addMinutes($walkToMin)->format('H:i'),
                    'latitude' => $boardingStop['latitude'],
                    'longitude' => $boardingStop['longitude'],
                    'passed' => false,
                ];
            }

            if ($midStop && $midStop['name'] !== $boardingStop['name'] && $midStop['name'] !== $alightingStop['name']) {
                $stops[] = [
                    'id' => 'stop-mid',
                    'name' => $midStop['name'],
                    'time' => $dep->copy()->addMinutes($walkToMin + (int) round($rideMin / 2))->format('H:i'),
                    'latitude' => $midStop['latitude'],
                    'longitude' => $midStop['longitude'],
                    'passed' => false,
                ];
            }

            if ($alightingStop['name'] !== $toLoc['name']) {
                $stops[] = [
                    'id' => 'stop-alight',
                    'name' => $alightingStop['name'],
                    'time' => $arr->copy()->subMinutes($walkFromMin)->format('H:i'),
                    'latitude' => $alightingStop['latitude'],
                    'longitude' => $alightingStop['longitude'],
                    'passed' => false,
                ];
            }

            $stops[] = [
                'id' => 'stop-dest',
                'name' => $toLoc['name'] . ' (Destination)',
                'time' => $arr->format('H:i'),
                'latitude' => $toLoc['latitude'],
                'longitude' => $toLoc['longitude'],
                'passed' => false,
            ];

            $data['stops'] = $stops;
            $data['stopsCount'] = max(1, count($stops) - 1);
            $data['polylineCoordinates'] = array_map(
                fn ($s) => [(float) $s['latitude'], (float) $s['longitude']],
                $stops
            );

            $modeLabel = $data['vehicle']['name'] ?? 'BST Solo';
            $lineCode = $data['vehicle']['code'] ?? 'BST';
            $color = $vehicleType === 'train' ? '#3b82f6' : ($data['badge'] === 'CHEAPEST' ? '#f59e0b' : '#22c55e');

            $legs = [];
            $transportTypes = [];
            if ($walkToMin > 0 && $boardingStop['name'] !== $fromLoc['name']) {
                $legs[] = [
                    'id' => 'leg-walk-start',
                    'type' => 'walk',
                    'modeName' => 'Walk to Stop',
                    'durationMinutes' => $walkToMin,
                    'fromName' => $fromLoc['name'],
                    'toName' => $boardingStop['name'],
                ];
                $transportTypes[] = 'walk';
            }

            $legs[] = [
                'id' => 'leg-transit',
                'type' => $vehicleType,
                'modeName' => $modeLabel,
                'lineCode' => $lineCode,
                'durationMinutes' => $rideMin,
                'fromName' => $boardingStop['name'],
                'toName' => $alightingStop['name'],
                'stopsCount' => $data['stopsCount'],
                'color' => $color,
            ];
            $transportTypes[] = $vehicleType;

            if ($walkFromMin > 0 && $alightingStop['name'] !== $toLoc['name']) {
                $legs[] = [
                    'id' => 'leg-walk-end',
                    'type' => 'walk',
                    'modeName' => 'Walk to Destination',
                    'durationMinutes' => $walkFromMin,
                    'fromName' => $alightingStop['name'],
                    'toName' => $toLoc['name'],
                ];
                $transportTypes[] = 'walk';
            }

            $data['legs'] = $legs;
            $data['transportTypes'] = $transportTypes;

            if (! empty($data['vehicle'])) {
                $data['vehicle']['latitude'] = $boardingStop['latitude'];
                $data['vehicle']['longitude'] = $boardingStop['longitude'];
                $data['vehicle']['currentLocationName'] = $boardingStop['name'];
                $data['vehicle']['nextStopName'] = $midStop['name'] ?? $alightingStop['name'];
            }

            return $data;
        })->filter()->values()->all();

        // Fallback agar minimal selalu ada 1 opsi rute
        if (empty($mapped)) {
            $fallback = $query->first();
            if ($fallback) {
                $mapped = [$fallback->toFrontendArray()];
            }
        }

        return $mapped;
    }

    private function findNearestStop(
        array $target,
        array $allLocations,
        string $vehicleType,
        ?string $excludeName = null
    ): ?array {
        // Pisahkan titik naik/turun resmi (Halte BST = hub, Stasiun KRL = station) dari tujuan umum (campus/mall/landmark)
        $candidates = array_filter($allLocations, function ($loc) use ($vehicleType, $excludeName) {
            if ($excludeName !== null && $loc['name'] === $excludeName) {
                return false;
            }
            if ($vehicleType === 'train') {
                return $loc['category'] === 'station';
            }

            return $loc['category'] === 'hub';
        });

        if (empty($candidates)) {
            $candidates = $allLocations;
        }

        $best = null;
        $bestDist = INF;

        foreach ($candidates as $loc) {
            $d = $this->haversineKm(
                $target['latitude'],
                $target['longitude'],
                $loc['latitude'],
                $loc['longitude']
            );
            if ($d < $bestDist) {
                $bestDist = $d;
                $best = $loc;
            }
        }

        return $best;
    }

    private function findIntermediateStop(
        array $start,
        array $end,
        array $allLocations,
        string $vehicleType
    ): ?array {
        $startToEnd = $this->haversineKm($start['latitude'], $start['longitude'], $end['latitude'], $end['longitude']);
        if ($startToEnd < 1.8) {
            return null;
        }

        $midLat = ($start['latitude'] + $end['latitude']) / 2;
        $midLng = ($start['longitude'] + $end['longitude']) / 2;

        $best = null;
        $bestDist = INF;

        foreach ($allLocations as $loc) {
            if ($loc['name'] === $start['name'] || $loc['name'] === $end['name']) {
                continue;
            }
            if ($vehicleType === 'train' && $loc['category'] !== 'station') {
                continue;
            }
            if ($vehicleType !== 'train' && $loc['category'] !== 'hub') {
                continue;
            }

            // Pastikan halte transit benar-benar berada di antara start dan end (tidak memutar jauh)
            $dFromStart = $this->haversineKm($start['latitude'], $start['longitude'], $loc['latitude'], $loc['longitude']);
            $dToEnd = $this->haversineKm($loc['latitude'], $loc['longitude'], $end['latitude'], $end['longitude']);
            if (($dFromStart + $dToEnd) > $startToEnd * 1.45) {
                continue;
            }

            $d = $this->haversineKm($midLat, $midLng, $loc['latitude'], $loc['longitude']);
            if ($d < $bestDist) {
                $bestDist = $d;
                $best = $loc;
            }
        }

        return $best;
    }

    private function resolveLocation(string $code, ?string $name, mixed $lat, mixed $lng): ?array
    {
        if ($lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng)) {
            return [
                'id' => $code ?: 'custom',
                'name' => $name ?: 'Lokasi Terpilih',
                'latitude' => (float) $lat,
                'longitude' => (float) $lng,
            ];
        }

        if ($code !== '') {
            $loc = Location::where('code', $code)->first();
            if ($loc) {
                return $loc->toFrontendArray();
            }
        }

        return null;
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLon / 2) * sin($dLon / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
