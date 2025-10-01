<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Add columns to users table if they don't exist
        if (!Schema::hasColumn('users', 'role')) {
            DB::statement('ALTER TABLE users ADD COLUMN role VARCHAR(255) DEFAULT "user" AFTER email');
        }

        if (!Schema::hasColumn('users', 'avatar')) {
            DB::statement('ALTER TABLE users ADD COLUMN avatar VARCHAR(255) NULL AFTER password');
        }

        if (!Schema::hasColumn('users', 'phone')) {
            DB::statement('ALTER TABLE users ADD COLUMN phone VARCHAR(255) NULL AFTER avatar');
        }

        if (!Schema::hasColumn('users', 'bio')) {
            DB::statement('ALTER TABLE users ADD COLUMN bio TEXT NULL AFTER phone');
        }

        if (!Schema::hasColumn('users', 'is_active')) {
            DB::statement('ALTER TABLE users ADD COLUMN is_active BOOLEAN DEFAULT 1 AFTER bio');
        }

        // Create admin user if doesn't exist
        $adminExists = DB::table('users')->where('email', 'admin@recipevault.com')->exists();
        
        if (!$adminExists) {
            DB::table('users')->insert([
                'name' => 'Admin User',
                'email' => 'admin@recipevault.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            echo "✅ Admin user created successfully!\n";
            echo "📧 Email: admin@recipevault.com\n";
            echo "🔑 Password: admin123\n";
        } else {
            echo "ℹ️ Admin user already exists.\n";
        }
    }
}
