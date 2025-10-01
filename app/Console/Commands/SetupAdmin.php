<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class SetupAdmin extends Command
{
    protected $signature = 'admin:setup';
    protected $description = 'Setup admin system by adding required columns and creating admin user';

    public function handle()
    {
        $this->info('🚀 Setting up admin system...');
        $this->newLine();

        // Add columns if they don't exist
        $this->addColumnsIfNotExist();
        
        // Create admin user
        $this->createAdminUser();
        
        $this->newLine();
        $this->info('✅ Setup completed successfully!');
        $this->info('🌐 Admin URL: http://localhost:8000/admin/login');
        
        return 0;
    }

    private function addColumnsIfNotExist()
    {
        $columns = [
            'role' => ['type' => 'string', 'default' => 'user', 'after' => 'email'],
            'phone' => ['type' => 'string', 'nullable' => true, 'after' => 'password'],
            'is_active' => ['type' => 'boolean', 'default' => true, 'after' => 'phone']
        ];

        foreach ($columns as $columnName => $config) {
            if (!Schema::hasColumn('users', $columnName)) {
                try {
                    Schema::table('users', function ($table) use ($columnName, $config) {
                        $column = null;
                        
                        switch ($config['type']) {
                            case 'string':
                                $column = $table->string($columnName);
                                break;
                            case 'text':
                                $column = $table->text($columnName);
                                break;
                            case 'boolean':
                                $column = $table->boolean($columnName);
                                break;
                        }
                        
                        if (isset($config['nullable']) && $config['nullable']) {
                            $column->nullable();
                        }
                        
                        if (isset($config['default'])) {
                            $column->default($config['default']);
                        }
                        
                        if (isset($config['after'])) {
                            $column->after($config['after']);
                        }
                    });
                    
                    $this->info("✅ Added column: {$columnName}");
                } catch (\Exception $e) {
                    $this->error("⚠️ Error adding column {$columnName}: " . $e->getMessage());
                }
            } else {
                $this->comment("ℹ️ Column already exists: {$columnName}");
            }
        }
    }

    private function createAdminUser()
    {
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
            
            $this->newLine();
            $this->info('🎉 Admin user created successfully!');
            $this->info('📧 Email: admin@recipevault.com');
            $this->info('🔑 Password: admin123');
        } else {
            $this->comment('ℹ️ Admin user already exists.');
        }
    }
}
