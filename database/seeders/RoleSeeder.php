<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('roles')->insert([
        [
            'role_name' => 'Admin',
            'description' => 'Administrator Sistem',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'role_name' => 'Manager',
            'description' => 'Manajer Perusahaan',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'role_name' => 'Analyst',
            'description' => 'Analis Risiko',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'role_name' => 'Operator',
            'description' => 'Operator Sistem',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'role_name' => 'User',
            'description' => 'Pengguna Biasa',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);
    }
}
