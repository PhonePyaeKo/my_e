<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allPermissions = Permission::all();

        // Give all permissions to Administrator only.
        // Manager and Staff get no permissions by default — assign via the Roles UI.
        $adminRole = Role::where('name', 'Administrator')->where('guard_name', 'web')->firstOrFail();
        $adminRole->givePermissionTo($allPermissions);
    }
}
