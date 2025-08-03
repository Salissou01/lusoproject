<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Zone;
use App\Models\TableReservation;

class TableSeeder extends Seeder
{
    public function run()
    {
        $zones = [
            ['nom' => 'Zone A', 'description' => 'Tables 01 à 10'],
            ['nom' => 'Zone B', 'description' => 'Tables 11 à 20'],
            ['nom' => 'Zone C', 'description' => 'Tables 21 à 30'],
            ['nom' => 'Zone D', 'description' => 'Tables 31 à 41'],
            ['nom' => 'Zone E', 'description' => 'Tables 42 à 52'],
            ['nom' => 'Zone F', 'description' => 'Tables 53 à 62'],
            ['nom' => 'Zone G', 'description' => 'Tables 63 à 72'],
            ['nom' => 'Zone H', 'description' => 'Tables 73 à 82'],
        ];

        foreach ($zones as $zoneData) {
            $zone = Zone::create($zoneData);

            preg_match_all('/\d+/', $zoneData['description'], $matches);
            $start = $matches[0][0];
            $end = $matches[0][1];

            for ($i = $start; $i <= $end; $i++) {
                TableReservation::create([
                    'numero' => str_pad($i, 2, '0', STR_PAD_LEFT),
                    'zone_id' => $zone->id,
                    'status' => 'libre'
                ]);
            }
        }
    }
}
