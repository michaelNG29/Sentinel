<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [

            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',

            'agencies.view',
            'agencies.create',
            'agencies.update',
            'agencies.delete',

            'incidents.view',
            'incidents.create',
            'incidents.update',
            'incidents.delete',
            'incidents.verify',
            'incidents.assign',
            'incidents.resolve',

            'sos.view',
            'sos.create',
            'sos.assign',
            'sos.resolve',

            'missing_persons.view',
            'missing_persons.create',
            'missing_persons.verify',
            'missing_persons.resolve',

            'medical.view',
            'medical.create',
            'medical.assign',
            'medical.resolve',

            'notifications.view',
            'notifications.send',

            'dashboard.view',
            'dashboard.national',
            'dashboard.regional',
            'dashboard.local',
        ];

        foreach ($permissions as $permission) {

            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }
    }
}
