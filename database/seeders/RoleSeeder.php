<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin Role
        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            [
                'display_name' => 'Administrator',
                'description' => 'Administrator with full access to all features',
                'is_active' => true,
            ]
        );

        // Create User Role
        $userRole = Role::updateOrCreate(
            ['name' => 'user'],
            [
                'display_name' => 'User',
                'description' => 'Regular user with limited access',
                'is_active' => true,
            ]
        );

        // Assign all permissions to Admin role
        $allPermissions = Permission::all();
        $adminRole->permissions()->sync($allPermissions->pluck('id'));

        // Assign default limited permissions to User role
        // User role will have view-only permissions by default
        $userPermissions = Permission::whereIn('slug', [
            'view-dashboard',
            'view-sliders',
            'view-services',
            'view-brands',
            'view-partners',
            'view-advertisements',
            'view-faqs',
            'view-contact',
            'view-pages',
        ])->get();
        
        $userRole->permissions()->sync($userPermissions->pluck('id'));
    }
}
