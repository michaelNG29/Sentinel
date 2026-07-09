<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NationalAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::create([

            'first_name' => 'national',

            'last_name' => 'admin',

            'phone' => '65129071',
            'gender' => 'male',

            'email' => 'national@crovia.com',

            'password' => bcrypt('Password123'),
            'status' => 'active',
        ]);

        $user->assignRole('national_admin');
    }
}
