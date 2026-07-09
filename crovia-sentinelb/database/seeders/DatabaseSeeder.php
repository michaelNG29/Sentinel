<?php

namespace Database\Seeders;

use App\Models\Incident;
use App\Models\MissingPerson;
use App\Models\SosAlert;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

         $this->call([
            PermissionSeeder::class,

            RolesSeeder::class,

            IncidentCategoriesSeeder::class,

            IncidentTypesSeeder::class,

            AgencySeeder::class,
            CountriesSeeder::class,

            SuperAdminSeeder::class,
            LocationSeeder::class,
            SettingSeeder::class,

        ]);

        User::updateOrCreate(

            [
                'email' => 'admin@croviasentinel.com'
            ],

            [
                'first_name' => 'Crovia',
                'last_name' => 'Administrator',

                'phone' => '655766497',

                'password' => Hash::make('Admin@2026'),

                'status' => 'active',

                'email_verified_at' => now(),
            ]
        );



        User::factory(100)->create();

        Incident::factory(500)->create();

        SosAlert::factory(50)->create();

        MissingPerson::factory(20)->create();
    }
}
