<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\TransitRoute;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class TransitDataSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'code' => 'loc-current',
                'name' => 'Current Location (Sudirman Hub)',
                'category' => 'hub',
                'address' => 'Jl. Jend. Sudirman No. 45',
                'latitude' => -6.2088,
                'longitude' => 106.8229,
            ],
            [
                'code' => 'loc-1',
                'name' => 'Central Station',
                'category' => 'station',
                'address' => 'Central Transit Hub Platform 2',
                'latitude' => -6.2000,
                'longitude' => 106.8250,
            ],
            [
                'code' => 'loc-2',
                'name' => 'University Station (Campus Utama)',
                'category' => 'campus',
                'address' => 'Jl. Ganesha / University Ring Road',
                'latitude' => -6.1850,
                'longitude' => 106.8380,
            ],
            [
                'code' => 'loc-3',
                'name' => 'City Center Square',
                'category' => 'landmark',
                'address' => 'Merdeka Plaza Center',
                'latitude' => -6.1920,
                'longitude' => 106.8310,
            ],
            [
                'code' => 'loc-4',
                'name' => 'Central Mall & Business Park',
                'category' => 'mall',
                'address' => 'Jl. HR Rasuna Said Lot 8',
                'latitude' => -6.2150,
                'longitude' => 106.8300,
            ],
            [
                'code' => 'loc-5',
                'name' => 'Tech Park Terminal',
                'category' => 'hub',
                'address' => 'Innovation Blvd No. 12',
                'latitude' => -6.1780,
                'longitude' => 106.8450,
            ],
            [
                'code' => 'loc-6',
                'name' => 'City Harbor & Marina',
                'category' => 'landmark',
                'address' => 'Harbor Promenade Gate 3',
                'latitude' => -6.1650,
                'longitude' => 106.8100,
            ],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        $bus12 = Vehicle::updateOrCreate(
            ['code_id' => 'veh-bus-12'],
            [
                'name' => 'BUS 12',
                'code' => 'B-1294',
                'type' => 'bus',
                'driver_name' => 'Harris Whitaker',
                'driver_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'B 7482 UBR',
                'status' => 'on-time',
                'status_text' => 'On Time',
                'delay_minutes' => null,
                'current_location_name' => 'Central Station',
                'next_stop_name' => 'City Center Square',
                'estimated_arrival_next_stop' => '7 min away',
                'latitude' => -6.2000,
                'longitude' => 106.8250,
            ]
        );

        $metroM1 = Vehicle::updateOrCreate(
            ['code_id' => 'veh-train-m1'],
            [
                'name' => 'METRO M1',
                'code' => 'M1-04',
                'type' => 'train',
                'driver_name' => 'Sarah Jenkins',
                'driver_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'M1-SET-88',
                'status' => 'on-time',
                'status_text' => 'On Schedule',
                'delay_minutes' => null,
                'current_location_name' => 'Sudirman Hub',
                'next_stop_name' => 'Central Station',
                'estimated_arrival_next_stop' => '3 min away',
                'latitude' => -6.2088,
                'longitude' => 106.8229,
            ]
        );

        $bus8 = Vehicle::updateOrCreate(
            ['code_id' => 'veh-bus-8'],
            [
                'name' => 'BUS 8',
                'code' => 'B-0811',
                'type' => 'bus',
                'driver_name' => 'Ahmad Rizky',
                'driver_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'B 3910 UBR',
                'status' => 'delayed',
                'status_text' => 'Delayed +4 min',
                'delay_minutes' => 4,
                'current_location_name' => 'Sudirman South',
                'next_stop_name' => 'Central Mall',
                'estimated_arrival_next_stop' => '9 min away',
                'latitude' => -6.2150,
                'longitude' => 106.8300,
            ]
        );

        $routes = [
            [
                'code_id' => 'route-fastest',
                'title' => 'Express Bus 12 Line',
                'badge' => 'FASTEST',
                'total_duration_minutes' => 24,
                'fare' => 5000,
                'departure_time' => '08:15',
                'arrival_time' => '08:39',
                'stops_count' => 2,
                'transport_types' => ['walk', 'bus', 'walk'],
                'vehicle_id' => $bus12->id,
                'legs' => [
                    ['id' => 'leg-1', 'type' => 'walk', 'modeName' => 'Walk', 'durationMinutes' => 4, 'fromName' => 'Current Location', 'toName' => 'Central Station'],
                    ['id' => 'leg-2', 'type' => 'bus', 'modeName' => 'Bus 12', 'lineCode' => 'Line 12', 'durationMinutes' => 17, 'fromName' => 'Central Station', 'toName' => 'City Center Square', 'stopsCount' => 2, 'color' => '#22c55e'],
                    ['id' => 'leg-3', 'type' => 'walk', 'modeName' => 'Walk', 'durationMinutes' => 3, 'fromName' => 'City Center Square', 'toName' => 'University Station'],
                ],
                'stops' => [
                    ['id' => 's1', 'name' => 'Sudirman Hub (Start)', 'time' => '08:15', 'latitude' => -6.2088, 'longitude' => 106.8229, 'passed' => true],
                    ['id' => 's2', 'name' => 'Central Station', 'time' => '08:19', 'latitude' => -6.2000, 'longitude' => 106.8250, 'passed' => true],
                    ['id' => 's3', 'name' => 'City Center Square', 'time' => '08:31', 'latitude' => -6.1920, 'longitude' => 106.8310, 'passed' => false],
                    ['id' => 's4', 'name' => 'University Station (Destination)', 'time' => '08:39', 'latitude' => -6.1850, 'longitude' => 106.8380, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-6.2088, 106.8229],
                    [-6.2000, 106.8250],
                    [-6.1920, 106.8310],
                    [-6.1850, 106.8380],
                ],
            ],
            [
                'code_id' => 'route-recommended',
                'title' => 'Metro Express M1 + Walk',
                'badge' => 'RECOMMENDED',
                'total_duration_minutes' => 28,
                'fare' => 6500,
                'departure_time' => '08:12',
                'arrival_time' => '08:40',
                'stops_count' => 3,
                'transport_types' => ['walk', 'train', 'walk'],
                'vehicle_id' => $metroM1->id,
                'legs' => [
                    ['id' => 'leg-r1', 'type' => 'walk', 'modeName' => 'Walk to Metro', 'durationMinutes' => 2, 'fromName' => 'Current Location', 'toName' => 'Sudirman Metro Gate'],
                    ['id' => 'leg-r2', 'type' => 'train', 'modeName' => 'Metro M1 Line', 'lineCode' => 'M1', 'durationMinutes' => 22, 'fromName' => 'Sudirman Gate', 'toName' => 'University Station', 'stopsCount' => 3, 'color' => '#3b82f6'],
                    ['id' => 'leg-r3', 'type' => 'walk', 'modeName' => 'Walk to Campus', 'durationMinutes' => 4, 'fromName' => 'University Metro Exit', 'toName' => 'University Station'],
                ],
                'stops' => [
                    ['id' => 'sr1', 'name' => 'Sudirman Hub', 'time' => '08:12', 'latitude' => -6.2088, 'longitude' => 106.8229, 'passed' => true],
                    ['id' => 'sr2', 'name' => 'Central Station', 'time' => '08:18', 'latitude' => -6.2000, 'longitude' => 106.8250, 'passed' => false],
                    ['id' => 'sr3', 'name' => 'Tech Park Crossing', 'time' => '08:29', 'latitude' => -6.1890, 'longitude' => 106.8320, 'passed' => false],
                    ['id' => 'sr4', 'name' => 'University Station', 'time' => '08:40', 'latitude' => -6.1850, 'longitude' => 106.8380, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-6.2088, 106.8229],
                    [-6.2000, 106.8250],
                    [-6.1890, 106.8320],
                    [-6.1850, 106.8380],
                ],
            ],
            [
                'code_id' => 'route-cheapest',
                'title' => 'Feeder Bus 8 Direct',
                'badge' => 'CHEAPEST',
                'total_duration_minutes' => 35,
                'fare' => 3500,
                'departure_time' => '08:10',
                'arrival_time' => '08:45',
                'stops_count' => 5,
                'transport_types' => ['bus'],
                'vehicle_id' => $bus8->id,
                'legs' => [
                    ['id' => 'leg-c1', 'type' => 'bus', 'modeName' => 'Feeder Bus 8', 'lineCode' => 'Line 8', 'durationMinutes' => 35, 'fromName' => 'Current Location', 'toName' => 'University Station', 'stopsCount' => 5, 'color' => '#f59e0b'],
                ],
                'stops' => [
                    ['id' => 'sc1', 'name' => 'Sudirman South', 'time' => '08:10', 'latitude' => -6.2150, 'longitude' => 106.8300, 'passed' => true],
                    ['id' => 'sc2', 'name' => 'Central Mall', 'time' => '08:19', 'latitude' => -6.2050, 'longitude' => 106.8280, 'passed' => false],
                    ['id' => 'sc3', 'name' => 'City Center Square', 'time' => '08:30', 'latitude' => -6.1920, 'longitude' => 106.8310, 'passed' => false],
                    ['id' => 'sc4', 'name' => 'University Gate A', 'time' => '08:42', 'latitude' => -6.1870, 'longitude' => 106.8360, 'passed' => false],
                    ['id' => 'sc5', 'name' => 'University Station', 'time' => '08:45', 'latitude' => -6.1850, 'longitude' => 106.8380, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-6.2150, 106.8300],
                    [-6.2050, 106.8280],
                    [-6.1920, 106.8310],
                    [-6.1870, 106.8360],
                    [-6.1850, 106.8380],
                ],
            ],
        ];

        foreach ($routes as $route) {
            TransitRoute::updateOrCreate(['code_id' => $route['code_id']], $route);
        }
    }
}
