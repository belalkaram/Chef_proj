<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if admin already exists
        $existingAdmin = User::where('email', 'admin@recipevault.com')->first();
        
        if ($existingAdmin) {
            // Update existing user to be admin
            $existingAdmin->update([
                'role' => 'admin',
                'is_active' => true
            ]);
            $this->command->info('Updated existing user to admin: ' . $existingAdmin->email);
        } else {
            // Create new admin user
            $admin = User::create([
                'name' => 'Admin',
                'email' => 'admin@recipevault.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]);
            $this->command->info('Created new admin user: ' . $admin->email);
        }
        
        $this->command->info('Admin credentials:');
        $this->command->info('Email: admin@recipevault.com');
        $this->command->info('Password: admin123');
    }
}
