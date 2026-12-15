<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('services.journify.admin_email') ?: 'kurikulum@journify.test'],
            [
                'name' => 'Admin Kurikulum',
                'password' => Hash::make(config('services.journify.admin_password') ?: 'password123'),
                'role' => 'admin_kurikulum',
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@journify.test'],
            [
                'name' => 'Guru Pengajar',
                'password' => Hash::make(config('services.journify.guru_password') ?: 'password123'),
                'role' => 'guru',
            ]
        );
    }
}