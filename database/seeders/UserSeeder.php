<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get role IDs
        $adminRole = Role::where('role_name', 'Admin')->first();
        $userRole = Role::where('role_name', 'User')->first();

        // Create default users
        $users = [
            // Admin account
            [
                'role_id' => $adminRole?->id,
                'name' => 'Admin DaisyRisk',
                'email' => 'admin@daisyrisk.com',
                'email_verified_at' => now(),
                'password' => Hash::make('admin123'),
                'company_name' => 'DaisyRisk',
                'position' => 'Administrator',
                'phone' => '+62-812-3456-7890',
                'status' => 'active',
            ],
            // User account
            [
                'role_id' => $userRole?->id,
                'name' => 'User DaisyRisk',
                'email' => 'user@daisyrisk.com',
                'email_verified_at' => now(),
                'password' => Hash::make('user123'),
                'company_name' => 'Test Company',
                'position' => 'User',
                'phone' => '+62-812-9876-5432',
                'status' => 'active',
            ],
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']], // Check by email
                $userData // Create with all data
            );
        }

        $this->command->info('✓ Created ' . count($users) . ' default users successfully');
        $this->command->info('  Admin: admin@daisyrisk.com / admin123');
        $this->command->info('  User:  user@daisyrisk.com / user123');
    }
}
