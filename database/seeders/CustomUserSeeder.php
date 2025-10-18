<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CustomUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'user_fname' => 'John',
                'user_lname' => 'Doe',
                'user_login' => 'john.doe',
                'user_password' => Hash::make('password123'),
                'user_create_datetime' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_fname' => 'Jane',
                'user_lname' => 'Smith',
                'user_login' => 'jane.smith',
                'user_password' => Hash::make('password123'),
                'user_create_datetime' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_fname' => 'Admin',
                'user_lname' => 'User',
                'user_login' => 'admin',
                'user_password' => Hash::make('admin123'),
                'user_create_datetime' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
