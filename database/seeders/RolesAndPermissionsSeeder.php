<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Permissions
        $permissions = [
            'manage-users',
            'manage-roles',
            'manage-universities',
            'manage-faculties',
            'manage-departments',
            'manage-programs',
            'manage-settings',
            'view-dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin']);
        $departmentHeadRole = Role::firstOrCreate(['name' => 'department_head']);
        $doctorRole = Role::firstOrCreate(['name' => 'doctor']);
        $studentRole = Role::firstOrCreate(['name' => 'student']);

        // Assign all permissions to super admin role
        $superAdminRole->syncPermissions(Permission::all());

        // Create super admin user
        $superAdmin = User::firstOrCreate([
            'email' => 'admin@qs.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $superAdmin->assignRole($superAdminRole);
    }
}
