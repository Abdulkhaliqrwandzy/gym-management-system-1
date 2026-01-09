<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Trainer permissions
            'view trainers',
            'create trainers',
            'edit trainers',
            'delete trainers',

            // Course permissions
            'view courses',
            'create courses',
            'edit courses',
            'delete courses',
            'enroll courses',

            // Schedule permissions
            'view schedules',
            'create schedules',
            'edit schedules',
            'delete schedules',

            // Membership permissions
            'view memberships',
            'create memberships',
            'edit memberships',
            'delete memberships',

            // Subscription Plan permissions
            'view subscription plans',
            'create subscription plans',
            'edit subscription plans',
            'delete subscription plans',

            // Payment permissions
            'view payments',
            'create payments',
            'edit payments',
            'delete payments',

            // Attendance permissions
            'view attendance',
            'create attendance',
            'edit attendance',
            'delete attendance',

            // Report permissions
            'view reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $trainerRole = Role::firstOrCreate(['name' => 'trainer']);
        $trainerRole->givePermissionTo([
            'view users',
            'view trainers',
            'view courses',
            'view schedules',
            'view attendance',
            'create attendance',
            'edit attendance',
        ]);

        $memberRole = Role::firstOrCreate(['name' => 'member']);
        $memberRole->givePermissionTo([
            'view courses',
            'enroll courses',
            'view schedules',
            'view memberships',
            'view payments',
            'create payments',
            'view attendance',
        ]);
    }
}
