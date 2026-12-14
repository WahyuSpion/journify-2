<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        user::updateOrCreate(
            ['email' => 'kurikulum@journify.test'],
            [
                'name' => 'Admin Kurikulum',
                'password' => Hash::make('password123'),
                'role'=> 'admin_kurikulum', 
            ]
        );

        User::updateOrCreate(
            ['email' => 'guru@journify.test'],
            [
                'name' => 'Guru Pengajar',
                'password' => Hash::make('password123'),
                'role' => 'guru',
            ]
        );
    }
}
