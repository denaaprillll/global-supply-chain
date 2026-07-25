<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;

class ActivityLogSeeder extends Seeder
{
    public function run()
    {
        // Get existing users or create a test user
        $users = User::all();
        if ($users->isEmpty()) {
            $user = User::create([
                'name' => 'Admin User',
                'email' => 'admin@daisyrisk.com',
                'password' => bcrypt('password'),
                'role' => 'admin'
            ]);
            $users = collect([$user]);
        }

        $activities = [];
        
        // User login activities
        foreach ($users as $user) {
            $activities[] = [
                'user_id' => $user->id,
                'action' => 'login',
                'description' => $user->name . ' logged into the system',
                'model_type' => null,
                'model_id' => null,
                'ip_address' => '192.168.1.' . rand(10, 250),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(rand(1, 1440)),
                'updated_at' => Carbon::now()->subMinutes(rand(1, 1440)),
            ];

            $activities[] = [
                'user_id' => $user->id,
                'action' => 'viewed',
                'description' => $user->name . ' accessed admin dashboard',
                'model_type' => 'App\\Models\\User',
                'model_id' => $user->id,
                'ip_address' => '192.168.1.' . rand(10, 250),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(rand(1, 1440)),
                'updated_at' => Carbon::now()->subMinutes(rand(1, 1440)),
            ];
        }

        // System activities
        $systemActivities = [
            [
                'user_id' => null,
                'action' => 'created',
                'description' => 'System created new risk assessment report',
                'model_type' => 'App\\Models\\Country',
                'model_id' => rand(1, 50),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'created_at' => Carbon::now()->subHours(rand(1, 24)),
                'updated_at' => Carbon::now()->subHours(rand(1, 24)),
            ],
            [
                'user_id' => null,
                'action' => 'updated',
                'description' => 'System updated exchange rates from external API',
                'model_type' => 'App\\Models\\ExchangeRate',
                'model_id' => rand(1, 100),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'created_at' => Carbon::now()->subHours(rand(1, 12)),
                'updated_at' => Carbon::now()->subHours(rand(1, 12)),
            ],
            [
                'user_id' => null,
                'action' => 'created',
                'description' => 'System synchronized weather data for high-risk regions',
                'model_type' => 'App\\Models\\Weather',
                'model_id' => rand(1, 20),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'created_at' => Carbon::now()->subHours(rand(1, 6)),
                'updated_at' => Carbon::now()->subHours(rand(1, 6)),
            ]
        ];

        // User management activities
        foreach ($users as $user) {
            $userActivities = [
                [
                    'user_id' => $user->id,
                    'action' => 'updated',
                    'description' => $user->name . ' updated user profile settings',
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $user->id,
                    'ip_address' => '192.168.1.' . rand(10, 250),
                    'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)',
                    'created_at' => Carbon::now()->subHours(rand(2, 48)),
                    'updated_at' => Carbon::now()->subHours(rand(2, 48)),
                ],
                [
                    'user_id' => $user->id,
                    'action' => 'viewed',
                    'description' => $user->name . ' viewed risk assessment reports',
                    'model_type' => 'App\\Models\\Country',
                    'model_id' => rand(1, 50),
                    'ip_address' => '192.168.1.' . rand(10, 250),
                    'user_agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36',
                    'created_at' => Carbon::now()->subHours(rand(1, 24)),
                    'updated_at' => Carbon::now()->subHours(rand(1, 24)),
                ],
                [
                    'user_id' => $user->id,
                    'action' => 'created',
                    'description' => $user->name . ' added new contact message response',
                    'model_type' => 'App\\Models\\ContactMessage',
                    'model_id' => rand(1, 10),
                    'ip_address' => '192.168.1.' . rand(10, 250),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:91.0)',
                    'created_at' => Carbon::now()->subHours(rand(3, 72)),
                    'updated_at' => Carbon::now()->subHours(rand(3, 72)),
                ]
            ];
            
            $activities = array_merge($activities, $userActivities);
        }

        $activities = array_merge($activities, $systemActivities);

        // Add recent activities for today
        $todayActivities = [];
        foreach ($users as $user) {
            $todayActivities[] = [
                'user_id' => $user->id,
                'action' => 'login',
                'description' => $user->name . ' logged in this morning',
                'model_type' => null,
                'model_id' => null,
                'ip_address' => '192.168.1.' . rand(10, 250),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::today()->addHours(rand(8, 10)),
                'updated_at' => Carbon::today()->addHours(rand(8, 10)),
            ];
            
            $todayActivities[] = [
                'user_id' => $user->id,
                'action' => 'viewed',
                'description' => $user->name . ' reviewed today\'s risk alerts',
                'model_type' => 'App\\Models\\Country',
                'model_id' => rand(1, 50),
                'ip_address' => '192.168.1.' . rand(10, 250),
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subHours(rand(1, 4)),
                'updated_at' => Carbon::now()->subHours(rand(1, 4)),
            ];
        }

        $activities = array_merge($activities, $todayActivities);

        // Insert all activities
        foreach (array_chunk($activities, 50) as $chunk) {
            ActivityLog::insert($chunk);
        }
    }
}
