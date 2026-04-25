<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // limpa cache de permissões
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ======================
        // PERMISSIONS
        // ======================
        $permissions = [
            'ticket.create',
            'ticket.view',
            'ticket.update',
            'ticket.delete',
            'ticket.assign',
            'ticket.close',
            'user.create',
            'user.delete',
            'user.update',
            'user.assign',
            'user.view'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ======================
        // ROLES
        // ======================

        // admin
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $user = Role::firstOrCreate(['name' => 'internal_client']);
        $user->givePermissionTo(['ticket.view', 'ticket.create']);

        $god = Role::firstOrCreate(['name' => 'god']);
        $god->givePermissionTo(Permission::all());
    }
}
