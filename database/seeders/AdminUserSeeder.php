<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@stockwise.com'],
            [
                'fullname' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'), 
                'user_type' => 1, // 1 = Admin
            ]
        );
    }
}
