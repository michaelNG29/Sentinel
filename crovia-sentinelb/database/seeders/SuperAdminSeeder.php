<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([

            'first_name' => 'System',

            'last_name' => 'Administrator',

            'phone' => '651290571',
            'gender' => 'male',

            'email' => 'admin@croviasentinel.com',

            'password' => bcrypt('Password123'),
            'status' => 'active',
        ]);

        $user->assignRole('super_admin');
    }
}
