<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'role_name' => 'Super Admin',
                'description' => 'Full system administrator with all permissions'
            ],
            [
                'role_name' => 'Admin',
                'description' => 'System administrator with management permissions'
            ],
            [
                'role_name' => 'Manager',
                'description' => 'Manager with limited administrative access'
            ],
            [
                'role_name' => 'User',
                'description' => 'Standard user with basic access'
            ],
            [
                'role_name' => 'Analyst',
                'description' => 'Data analyst with access to reports and analytics'
            ],
            [
                'role_name' => 'Viewer',
                'description' => 'Read-only access to system data'
            ]
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['role_name' => $roleData['role_name']], // Check by role_name
                $roleData // Create with all data
            );
        }

        $this->command->info('✓ Created ' . count($roles) . ' roles successfully');
    }
}