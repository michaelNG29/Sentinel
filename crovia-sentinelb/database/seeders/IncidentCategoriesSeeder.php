<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\IncidentCategory;


class IncidentCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
        [
            'name' => 'crime',
            'icon' => 'shield-alert'
        ],

        [
            'name' => 'Fire',
            'icon' => 'flame'
        ],

        [
            'name' => 'Disaster',
            'icon' => 'cloud-rain'
        ],

        [
            'name' => 'Medical',
            'icon' => 'shield-alert'
        ],

        [
            'name' => 'trafic',
            'icon' => 'car'
        ],

        [
            'name' => 'Environment',
            'icon' => 'tree'
        ],

        [
            'name' => 'Public Safety',
            'icon' => 'siren'
        ],

       ];
       foreach ($categories as $category){
            IncidentCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
       }
    }
}
