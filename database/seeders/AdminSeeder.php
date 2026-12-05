<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Find the admin by email, or start a new one if it doesn't exist
        $admin = User::firstOrNew(['email' => 'admin@example.com']);

        $admin->name = 'Admin';
        $admin->password = 'Admin@123';   // hashed automatically by the User model
        $admin->role = 'admin';

        $admin->save();
    }
}