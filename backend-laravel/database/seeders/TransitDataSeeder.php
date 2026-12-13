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
            // === HALTE BST & TERMINAL (category: hub) ===
            [
                'code' => 'loc-current',
                'name' => 'Halte Slamet Riyadi (Pusat Kota)',
                'category' => 'hub',
                'address' => 'Jl. Brigjen Slamet Riyadi, Surakarta',
                'latitude' => -7.5695,
                'longitude' => 110.8235,
            ],
            [
                'code' => 'loc-5',
                'name' => 'Terminal Tirtonadi',
                'category' => 'hub',
                'address' => 'Jl. Ahmad Yani, Gilingan, Surakarta',
                'latitude' => -7.5515,
                'longitude' => 110.8180,
            ],
            [
                'code' => 'loc-9',
                'name' => 'Halte Kleco (Laweyan)',
                'category' => 'hub',
                'address' => 'Jl. Slamet Riyadi, Kleco, Laweyan, Surakarta',
                'latitude' => -7.5582,
                'longitude' => 110.7793,
            ],
            [
                'code' => 'loc-11',
                'name' => 'Halte Gladag',
                'category' => 'hub',
                'address' => 'Jl. Brigjen Slamet Riyadi, Gladag, Surakarta',
                'latitude' => -7.5707,
                'longitude' => 110.8286,
            ],
            [
                'code' => 'loc-16',
                'name' => 'Halte Gerbang UNS',
                'category' => 'hub',
                'address' => 'Jl. Ir. Sutami (Depan Gerbang Utama UNS), Surakarta',
                'latitude' => -7.5618,
                'longitude' => 110.8543,
            ],
            [
                'code' => 'loc-17',
                'name' => 'Halte RSUD Moewardi',
                'category' => 'hub',
                'address' => 'Jl. Kolonel Sutarto (Depan RSUD Moewardi), Surakarta',
                'latitude' => -7.5588,
                'longitude' => 110.8400,
            ],
            [
                'code' => 'loc-18',
                'name' => 'Halte Panggung Jebres',
                'category' => 'hub',
                'address' => 'Jl. Kolonel Sutarto, Jebres, Surakarta',
                'latitude' => -7.5625,
                'longitude' => 110.8365,
            ],
            [
                'code' => 'loc-19',
                'name' => 'Halte Manahan',
                'category' => 'hub',
                'address' => 'Jl. Adi Sucipto, Manahan, Surakarta',
                'latitude' => -7.5542,
                'longitude' => 110.8065,
            ],
            [
                'code' => 'loc-20',
                'name' => 'Halte Solo Square',
                'category' => 'hub',
                'address' => 'Jl. Slamet Riyadi, Pajang, Surakarta',
                'latitude' => -7.5632,
                'longitude' => 110.7909,
            ],
            [
                'code' => 'loc-21',
                'name' => 'Halte Pasar Gede',
                'category' => 'hub',
                'address' => 'Jl. Urip Sumoharjo, Pasar Gede, Surakarta',
                'latitude' => -7.5691,
                'longitude' => 110.8315,
            ],
            [
                'code' => 'loc-22',
                'name' => 'Halte Solo Paragon',
                'category' => 'hub',
                'address' => 'Jl. Yosodipuro, Mangkubumen, Surakarta',
                'latitude' => -7.5634,
                'longitude' => 110.8165,
            ],
            [
                'code' => 'loc-23',
                'name' => 'Halte Solo Baru (The Park)',
                'category' => 'hub',
                'address' => 'Jl. Ir. Soekarno, Solo Baru, Sukoharjo',
                'latitude' => -7.6001,
                'longitude' => 110.8145,
            ],

            // === STASIUN KRL SOLO (category: station) ===
            [
                'code' => 'loc-1',
                'name' => 'Stasiun Solo Balapan',
                'category' => 'station',
                'address' => 'Jl. Wolter Monginsidi No. 112, Surakarta',
                'latitude' => -7.5571,
                'longitude' => 110.8213,
            ],
            [
                'code' => 'loc-7',
                'name' => 'Stasiun Purwosari',
                'category' => 'station',
                'address' => 'Jl. Slamet Riyadi No. 502, Surakarta',
                'latitude' => -7.5646,
                'longitude' => 110.7905,
            ],
            [
                'code' => 'loc-24',
                'name' => 'Stasiun Solo Jebres',
                'category' => 'station',
                'address' => 'Jl. Ledoksari, Purwodiningratan, Jebres, Surakarta',
                'latitude' => -7.5649,
                'longitude' => 110.8355,
            ],

            // === TUJUAN POPULER / KAMPUS / MALL / RS (category: campus, mall, landmark) ===
            [
                'code' => 'loc-2',
                'name' => 'Kampus UNS (Kentingan)',
                'category' => 'campus',
                'address' => 'Jl. Ir. Sutami No. 36, Jebres, Surakarta',
                'latitude' => -7.5594,
                'longitude' => 110.8565,
            ],
            [
                'code' => 'loc-3',
                'name' => 'Universitas Pignatelli Triputra',
                'category' => 'campus',
                'address' => 'Jl. Duwet No. 1, Laweyan, Surakarta',
                'latitude' => -7.5535,
                'longitude' => 110.7852,
            ],
            [
                'code' => 'loc-14',
                'name' => 'Kampus UMS (Pabelan)',
                'category' => 'campus',
                'address' => 'Jl. A. Yani, Pabelan, Kartasura, Sukoharjo',
                'latitude' => -7.5567,
                'longitude' => 110.7717,
            ],
            [
                'code' => 'loc-4',
                'name' => 'Solo Paragon Mall',
                'category' => 'mall',
                'address' => 'Jl. Yosodipuro No. 133, Mangkubumen, Surakarta',
                'latitude' => -7.5629,
                'longitude' => 110.8168,
            ],
            [
                'code' => 'loc-8',
                'name' => 'Solo Square Mall',
                'category' => 'mall',
                'address' => 'Jl. Slamet Riyadi No. 451-455, Pajang, Surakarta',
                'latitude' => -7.5626,
                'longitude' => 110.7909,
            ],
            [
                'code' => 'loc-15',
                'name' => 'The Park Mall Solo Baru',
                'category' => 'mall',
                'address' => 'Jl. Ir. Soekarno, Madegondo, Grogol, Sukoharjo',
                'latitude' => -7.6004,
                'longitude' => 110.8136,
            ],
            [
                'code' => 'loc-6',
                'name' => 'Keraton Kasunanan & Pasar Klewer',
                'category' => 'landmark',
                'address' => 'Baluwarti, Pasar Kliwon, Surakarta',
                'latitude' => -7.5776,
                'longitude' => 110.8278,
            ],
            [
                'code' => 'loc-10',
                'name' => 'Stadion Manahan',
                'category' => 'landmark',
                'address' => 'Jl. Adi Sucipto No. 1, Manahan, Surakarta',
                'latitude' => -7.5558,
                'longitude' => 110.8065,
            ],
            [
                'code' => 'loc-12',
                'name' => 'Pasar Gede Hardjonagoro',
                'category' => 'landmark',
                'address' => 'Jl. Jend. Urip Sumoharjo, Jebres, Surakarta',
                'latitude' => -7.5691,
                'longitude' => 110.8315,
            ],
            [
                'code' => 'loc-13',
                'name' => 'RSUD Dr. Moewardi',
                'category' => 'landmark',
                'address' => 'Jl. Kolonel Sutarto No. 132, Jebres, Surakarta',
                'latitude' => -7.5578,
                'longitude' => 110.8403,
            ],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate(['code' => $loc['code']], $loc);
        }

        $bst1 = Vehicle::updateOrCreate(
            ['code_id' => 'veh-bus-12'],
            [
                'name' => 'BST KORIDOR 1',
                'code' => 'BST-01',
                'type' => 'bus',
                'driver_name' => 'Budi Santoso',
                'driver_avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'AD 7482 UBR',
                'status' => 'on-time',
                'status_text' => 'On Time',
                'delay_minutes' => null,
                'current_location_name' => 'Halte Slamet Riyadi',
                'next_stop_name' => 'Halte Gladag',
                'estimated_arrival_next_stop' => '5 min away',
                'latitude' => -7.5695,
                'longitude' => 110.8235,
            ]
        );

        $krlSolo = Vehicle::updateOrCreate(
            ['code_id' => 'veh-train-m1'],
            [
                'name' => 'KRL SOLO LINE',
                'code' => 'KRL-S1',
                'type' => 'train',
                'driver_name' => 'Siti Rahmawati',
                'driver_avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'KRL-SOLO-04',
                'status' => 'on-time',
                'status_text' => 'On Schedule',
                'delay_minutes' => null,
                'current_location_name' => 'Stasiun Solo Balapan',
                'next_stop_name' => 'Stasiun Purwosari',
                'estimated_arrival_next_stop' => '4 min away',
                'latitude' => -7.5571,
                'longitude' => 110.8213,
            ]
        );

        $feeder2 = Vehicle::updateOrCreate(
            ['code_id' => 'veh-bus-8'],
            [
                'name' => 'FEEDER BST 2',
                'code' => 'FD-02',
                'type' => 'bus',
                'driver_name' => 'Ahmad Rizky',
                'driver_avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=150&auto=format&fit=crop&q=80',
                'plate_number' => 'AD 3910 UBR',
                'status' => 'delayed',
                'status_text' => 'Delayed +3 min',
                'delay_minutes' => 3,
                'current_location_name' => 'Halte Solo Paragon',
                'next_stop_name' => 'Terminal Tirtonadi',
                'estimated_arrival_next_stop' => '8 min away',
                'latitude' => -7.5634,
                'longitude' => 110.8165,
            ]
        );

        $routes = [
            [
                'code_id' => 'route-fastest',
                'title' => 'Batik Solo Trans K1 Express',
                'badge' => 'FASTEST',
                'total_duration_minutes' => 18,
                'fare' => 4500,
                'departure_time' => '08:15',
                'arrival_time' => '08:33',
                'stops_count' => 3,
                'transport_types' => ['walk', 'bus', 'walk'],
                'vehicle_id' => $bst1->id,
                'legs' => [
                    ['id' => 'leg-1', 'type' => 'walk', 'modeName' => 'Walk to Stop', 'durationMinutes' => 2, 'fromName' => 'Halte Slamet Riyadi', 'toName' => 'Halte Gladag'],
                    ['id' => 'leg-2', 'type' => 'bus', 'modeName' => 'BST Koridor 1', 'lineCode' => 'K1', 'durationMinutes' => 13, 'fromName' => 'Halte Gladag', 'toName' => 'Halte Gerbang UNS', 'stopsCount' => 3, 'color' => '#22c55e'],
                    ['id' => 'leg-3', 'type' => 'walk', 'modeName' => 'Walk to Destination', 'durationMinutes' => 3, 'fromName' => 'Halte Gerbang UNS', 'toName' => 'Kampus UNS (Kentingan)'],
                ],
                'stops' => [
                    ['id' => 's1', 'name' => 'Halte Slamet Riyadi (Start)', 'time' => '08:15', 'latitude' => -7.5695, 'longitude' => 110.8235, 'passed' => true],
                    ['id' => 's2', 'name' => 'Halte Gladag', 'time' => '08:20', 'latitude' => -7.5707, 'longitude' => 110.8286, 'passed' => true],
                    ['id' => 's3', 'name' => 'Halte Gerbang UNS', 'time' => '08:30', 'latitude' => -7.5618, 'longitude' => 110.8543, 'passed' => false],
                    ['id' => 's4', 'name' => 'Kampus UNS (Kentingan)', 'time' => '08:33', 'latitude' => -7.5594, 'longitude' => 110.8565, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-7.5695, 110.8235],
                    [-7.5707, 110.8286],
                    [-7.5618, 110.8543],
                    [-7.5594, 110.8565],
                ],
            ],
            [
                'code_id' => 'route-recommended',
                'title' => 'KRL Solo Line + Feeder',
                'badge' => 'RECOMMENDED',
                'total_duration_minutes' => 22,
                'fare' => 8000,
                'departure_time' => '08:10',
                'arrival_time' => '08:32',
                'stops_count' => 3,
                'transport_types' => ['walk', 'train', 'walk'],
                'vehicle_id' => $krlSolo->id,
                'legs' => [
                    ['id' => 'leg-r1', 'type' => 'walk', 'modeName' => 'Walk to Station', 'durationMinutes' => 4, 'fromName' => 'Halte Slamet Riyadi', 'toName' => 'Stasiun Solo Balapan'],
                    ['id' => 'leg-r2', 'type' => 'train', 'modeName' => 'KRL Solo Line', 'lineCode' => 'KRL', 'durationMinutes' => 10, 'fromName' => 'Stasiun Solo Balapan', 'toName' => 'Stasiun Solo Jebres', 'stopsCount' => 2, 'color' => '#3b82f6'],
                    ['id' => 'leg-r3', 'type' => 'walk', 'modeName' => 'Walk to Destination', 'durationMinutes' => 8, 'fromName' => 'Stasiun Solo Jebres', 'toName' => 'RSUD Dr. Moewardi'],
                ],
                'stops' => [
                    ['id' => 'sr1', 'name' => 'Halte Slamet Riyadi', 'time' => '08:10', 'latitude' => -7.5695, 'longitude' => 110.8235, 'passed' => true],
                    ['id' => 'sr2', 'name' => 'Stasiun Solo Balapan', 'time' => '08:17', 'latitude' => -7.5571, 'longitude' => 110.8213, 'passed' => false],
                    ['id' => 'sr3', 'name' => 'Stasiun Solo Jebres', 'time' => '08:27', 'latitude' => -7.5649, 'longitude' => 110.8355, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-7.5695, 110.8235],
                    [-7.5571, 110.8213],
                    [-7.5649, 110.8355],
                ],
            ],
            [
                'code_id' => 'route-cheapest',
                'title' => 'Feeder BST Koridor 2 Direct',
                'badge' => 'CHEAPEST',
                'total_duration_minutes' => 27,
                'fare' => 3700,
                'departure_time' => '08:12',
                'arrival_time' => '08:39',
                'stops_count' => 4,
                'transport_types' => ['bus'],
                'vehicle_id' => $feeder2->id,
                'legs' => [
                    ['id' => 'leg-c1', 'type' => 'bus', 'modeName' => 'Feeder BST 2', 'lineCode' => 'FD-02', 'durationMinutes' => 27, 'fromName' => 'Halte Slamet Riyadi', 'toName' => 'Halte Gerbang UNS', 'stopsCount' => 4, 'color' => '#f59e0b'],
                ],
                'stops' => [
                    ['id' => 'sc1', 'name' => 'Halte Slamet Riyadi', 'time' => '08:12', 'latitude' => -7.5695, 'longitude' => 110.8235, 'passed' => true],
                    ['id' => 'sc2', 'name' => 'Halte Solo Paragon', 'time' => '08:19', 'latitude' => -7.5634, 'longitude' => 110.8165, 'passed' => false],
                    ['id' => 'sc3', 'name' => 'Terminal Tirtonadi', 'time' => '08:28', 'latitude' => -7.5515, 'longitude' => 110.8180, 'passed' => false],
                    ['id' => 'sc4', 'name' => 'Halte Gerbang UNS', 'time' => '08:39', 'latitude' => -7.5618, 'longitude' => 110.8543, 'passed' => false],
                ],
                'polyline_coordinates' => [
                    [-7.5695, 110.8235],
                    [-7.5634, 110.8165],
                    [-7.5515, 110.8180],
                    [-7.5618, 110.8543],
                ],
            ],
        ];

        foreach ($routes as $route) {
            TransitRoute::updateOrCreate(['code_id' => $route['code_id']], $route);
        }
    }
}
