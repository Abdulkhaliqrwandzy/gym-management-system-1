<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure role exists
        Role::findOrCreate('admin');

        // Create/update default admin user (keep credentials consistent)
        $admin = User::withTrashed()->updateOrCreate(
            ['email' => 'admin@gym.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
                'join_date' => now(),
            ]
        );

        if (method_exists($admin, 'trashed') && $admin->trashed()) {
            $admin->restore();
        }

        // Force correct role even if user existed with another role
        $admin->syncRoles(['admin']);
    }
}
