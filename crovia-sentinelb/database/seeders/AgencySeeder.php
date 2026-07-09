<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Agency;

class AgencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $agencies = [

            [
                'name' => 'National Police',
                'type' => 'police',
                'phone' => '117',
                'email' => 'police@sentinel.cm',
            ],

            [
                'name' => 'Fire Department',
                'type' => 'fire_department',
                'phone' => '118',
                'email' => 'fire@sentinel.cm',
            ],

            [
                'name' => 'Civil Protection',
                'type' => 'civil_protection',
                'phone' => '119',
                'email' => 'protection@sentinel.cm',
            ],
             [
                'name' => 'Central Hospital',
                'type' => 'hospital',
                'phone' => '222000000',
                'email' => 'hospital@sentinel.cm',
            ],

            [
                'name' => 'Yaounde City Council',
                'type' => 'municipality',
                'phone' => '222111111',
                'email' => 'municipality@sentinel.cm',
            ],

        ];
         foreach ($agencies as $agency) {

            Agency::firstOrCreate(
                ['name' => $agency['name']],
                $agency
            );
        }
    }
}
