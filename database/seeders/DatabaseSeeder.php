<?php

namespace Database\Seeders;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            'manage users',
            'assign roles',
            'view reports',
        ];
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $editorRole = Role::firstOrCreate(['name' => 'editor']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Assign all permissions to admin
        $adminRole->syncPermissions($permissions);
        // Assign some permissions to manager
        $managerRole->syncPermissions([
            'view projects',
            'create projects',
            'edit projects',
            'view reports',
        ]);
        // Assign permissions to editor
        $editorRole->syncPermissions([
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
        ]);
        // Assign basic permission to user
        $userRole->syncPermissions(['view projects']);

        // Create super admin user
        $adminUser = User::firstOrCreate([
            'email' => 'admin@vcs.com'
        ], [
            'name' => 'Super Admin',
            'password' => bcrypt('admin'),
        ]);
        $adminUser->assignRole($adminRole);
    }
}
