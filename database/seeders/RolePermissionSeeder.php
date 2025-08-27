<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',
            'manage user roles',

            // Content management
            'view content',
            'create content',
            'edit content',
            'delete content',
            'manage content order',

            // Progress tracking
            'view progress',
            'edit progress',
            'view all progress',

            // Activities
            'view activities',
            'create activities',
            'edit activities',
            'delete activities',
            'start activities',
            'complete activities',

            // Dashboard and analytics
            'view admin dashboard',
            'view user dashboard',
            'view analytics',
            'export data',

            // System settings
            'manage settings',
            'manage permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions

        // Admin role - has all permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Teacher role - can manage content and view progress
        $teacherRole = Role::create(['name' => 'teacher']);
        $teacherRole->givePermissionTo([
            'view users',
            'view content',
            'create content',
            'edit content',
            'manage content order',
            'view all progress',
            'view activities',
            'create activities',
            'edit activities',
            'view admin dashboard',
            'view analytics',
            'export data',
        ]);

        // Student role - basic learning permissions
        $studentRole = Role::create(['name' => 'student']);
        $studentRole->givePermissionTo([
            'view content',
            'view progress',
            'edit progress',
            'view activities',
            'start activities',
            'complete activities',
            'view user dashboard',
        ]);

        // Create default admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@toddlerlearn.com',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create demo admin user
        $demoAdmin = User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@demo.com',
            'password' => Hash::make('admin'),
            'is_active' => true,
        ]);
        $demoAdmin->assignRole('admin');

        // Create demo student user
        $demoStudent = User::create([
            'name' => 'Demo Student',
            'email' => 'demo@demo.com',
            'password' => Hash::make('demo'),
            'is_active' => true,
            'date_of_birth' => now()->subYears(5),
            'gender' => 'other',
        ]);
        $demoStudent->assignRole('student');

        // Create sample teacher user
        $teacher = User::create([
            'name' => 'Teacher Demo',
            'email' => 'teacher@demo.com',
            'password' => Hash::make('teacher'),
            'is_active' => true,
        ]);
        $teacher->assignRole('teacher');

        $this->command->info('Roles and permissions created successfully!');
        $this->command->info('Demo users created:');
        $this->command->info('Admin: admin@demo.com / admin');
        $this->command->info('Teacher: teacher@demo.com / teacher');
        $this->command->info('Student: demo@demo.com / demo');
    }
}
