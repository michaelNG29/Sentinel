<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IncidentType;
use App\Models\IncidentCategory;

class IncidentTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [

            'Crime' => [

                'Theft',

                'Armed Robbery',

                'Assault',

                'Kidnapping',

                'Murder',

                'Domestic Violence',

                'Child Abuse',

            ],
            'Fire' => [

                'House Fire',

                'Market Fire',

                'Forest Fire',

                'Industrial Fire',

            ],
            'Disaster' => [

                'Flood',

                'Landslide',

                'Storm',

                'Building Collapse',

            ],
            'Medical' => [

                'Medical Emergency',

                'Epidemic',

                'Poisoning',

                'Mass Casualty',

            ],

            'Traffic' => [

                'Road Accident',

                'Traffic Jam',

                'Vehicle Breakdown',

            ],
             'Environment' => [

                'Pollution',

                'Illegal Dumping',

                'Water Contamination',

            ],
        

            'Public Safety' => [

                'Suspicious Activity',

                'Missing Child',

                'Missing Person',

                'Public Disturbance',

            ]
        ];
        foreach ($types as $categoryName => $incidentTypes) {

            $category = IncidentCategory::where(
                'name',
                '=',
                $categoryName,
                'and'
            )->first();

            foreach ($incidentTypes as $type) {

                IncidentType::firstOrCreate([

                    'incident_category_id' => $category->id,

                    'name' => $type

                ]);
            }
        }
    }
}
