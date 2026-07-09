<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Citizen',
            'responder',
            'dispatcher',
            'agency_manager',
            'district_admin',
            'city_admin',
            'regional_admin',
            'national_admin',
            'super_admin'
        ];
        foreach ($roles as $role){
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }
        // Give all permissions to super admin role if it exists
        if ($super = Role::where('name', 'super_admin')->first()) {
            $super->givePermissionTo(Permission::all());
        }
        Role::findByName('national_admin')
            ->givePermissionTo([

                'dashboard.national',

                'incidents.view',
                'incidents.assign',
                'incidents.resolve',

                'sos.view',
                'sos.assign',

                'users.view',

                'agencies.view',
            ]);
    }
}
