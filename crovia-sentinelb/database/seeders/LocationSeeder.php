<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [

            [
                'country' => 'Cameroon',
                'region' => 'Centre',
                'city' => 'Yaounde',
                'district' => 'Bastos',
                'address' => 'Bastos',
                'latitude' => 3.8792,
                'longitude' => 11.5167
            ],

            [
                'country' => 'Cameroon',
                'region' => 'Littoral',
                'city' => 'Douala',
                'district' => 'Akwa',
                'address' => 'Akwa',
                'latitude' => 4.0511,
                'longitude' => 9.7679
            ],

            [
                'country' => 'Cameroon',
                'region' => 'West',
                'city' => 'Mbouda',
                'district' => 'Centre Ville',
                'address' => 'Mbouda',
                'latitude' => 5.6261,
                'longitude' => 10.2547
            ]

        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
