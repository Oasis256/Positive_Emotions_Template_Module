<?php

namespace Modules\Plugins\TemplateModule;

use Modules\Registry\ModuleInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;

class TemplateModule implements ModuleInterface
{
    public function getName(): string
    {
        return 'TemplateModule';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function install(): bool
    {
        try {
            Log::info('TemplateModule: Starting installation...');
            
            // 1. Run migrations
            $this->runMigrations();
            
            // 2. Seed initial data
            $this->seedInitialData();
            
            // 3. Create default configurations
            $this->createDefaultConfigurations();
            
            // 4. Register permissions
            $this->registerPermissions();
            
            Log::info('TemplateModule: Installation completed successfully');
            return true;
            
        } catch (\Exception $e) {
            Log::error('TemplateModule: Installation failed - ' . $e->getMessage());
            return false;
        }
    }

    public function uninstall(): bool
    {
        try {
            Log::info('TemplateModule: Starting uninstallation...');
            
            // 1. Drop tables (be careful with this in production!)
            $this->dropTables();
            
            // 2. Remove configurations
            $this->removeConfigurations();
            
            // 3. Remove permissions
            $this->removePermissions();
            
            Log::info('TemplateModule: Uninstallation completed successfully');
            return true;
            
        } catch (\Exception $e) {
            Log::error('TemplateModule: Uninstallation failed - ' . $e->getMessage());
            return false;
        }
    }

    public function enable(): bool
    {
        try {
            Log::info('TemplateModule: Enabling module...');
            
            // 1. Enable service providers
            $this->enableServiceProviders();
            
            // 2. Register routes
            $this->registerRoutes();
            
            // 3. Enable scheduled jobs
            $this->enableScheduledJobs();
            
            Log::info('TemplateModule: Module enabled successfully');
            return true;
            
        } catch (\Exception $e) {
            Log::error('TemplateModule: Enable failed - ' . $e->getMessage());
            return false;
        }
    }

    public function disable(): bool
    {
        try {
            Log::info('TemplateModule: Disabling module...');
            
            // 1. Disable service providers
            $this->disableServiceProviders();
            
            // 2. Unregister routes
            $this->unregisterRoutes();
            
            // 3. Disable scheduled jobs
            $this->disableScheduledJobs();
            
            Log::info('TemplateModule: Module disabled successfully');
            return true;
            
        } catch (\Exception $e) {
            Log::error('TemplateModule: Disable failed - ' . $e->getMessage());
            return false;
        }
    }

    public function getPermissions(): array
    {
        return [
            [
                'name' => 'template.create',
                'description' => 'Create template items',
                'category' => 'template',
                'required_role' => 'admin',
                'is_critical' => false
            ],
            [
                'name' => 'template.read',
                'description' => 'View template items',
                'category' => 'template',
                'required_role' => 'user',
                'is_critical' => false
            ],
            [
                'name' => 'template.update',
                'description' => 'Update template items',
                'category' => 'template',
                'required_role' => 'admin',
                'is_critical' => false
            ],
            [
                'name' => 'template.delete',
                'description' => 'Delete template items',
                'category' => 'template',
                'required_role' => 'admin',
                'is_critical' => true
            ],
            [
                'name' => 'template.export',
                'description' => 'Export template data',
                'category' => 'template',
                'required_role' => 'manager',
                'is_critical' => false
            ]
        ];
    }

    public function getDependencies(): array
    {
        return [
            'Customer' => '1.0.0',  // Requires Customer module
            'Settings' => '1.0.0'   // Requires Settings module
        ];
    }

    public function getModuleInfo(): array
    {
        return [
            'name' => 'TemplateModule',
            'version' => '1.0.0',
            'description' => 'A comprehensive template module demonstrating all module system features',
            'author' => 'System Developer',
            'website' => 'https://example.com',
            'documentation' => 'https://docs.example.com/template-module',
            'support' => 'support@example.com',
            'license' => 'MIT',
            'keywords' => ['template', 'example', 'demo', 'comprehensive'],
            'features' => [
                'Console Commands',
                'Database Migrations',
                'Event System',
                'HTTP Controllers',
                'Background Jobs',
                'Models & Relationships',
                'Notifications',
                'Policies',
                'Services',
                'Middleware',
                'API Resources'
            ]
        ];
    }

    public function isCompatible(): bool
    {
        // Check Laravel version
        $laravelVersion = app()->version();
        $requiredVersion = '8.0.0';
        
        if (version_compare($laravelVersion, $requiredVersion, '<')) {
            Log::warning("TemplateModule: Laravel version {$laravelVersion} is below required {$requiredVersion}");
            return false;
        }
        
        // Check PHP version
        $phpVersion = PHP_VERSION;
        $requiredPhpVersion = '7.4.0';
        
        if (version_compare($phpVersion, $requiredPhpVersion, '<')) {
            Log::warning("TemplateModule: PHP version {$phpVersion} is below required {$requiredPhpVersion}");
            return false;
        }
        
        return true;
    }

    public function getRequiredSystemVersion(): string
    {
        return '1.0.0';
    }

    public function getServiceProviders(): array
    {
        return [
            \Modules\Plugins\TemplateModule\Providers\TemplateModuleServiceProvider::class
        ];
    }

    // Private helper methods for installation/uninstallation
    private function runMigrations(): void
    {
        Log::info('TemplateModule: Running migrations...');
        
        // Run migrations for this module
        $migrationPath = base_path('modules/plugins/TemplateModule/Database/Migrations');
        
        try {
            \Artisan::call('migrate', [
                '--path' => $migrationPath,
                '--force' => true
            ]);
            
            Log::info('TemplateModule: Migrations completed successfully');
        } catch (\Exception $e) {
            Log::error('TemplateModule: Migration failed - ' . $e->getMessage());
            throw $e;
        }
    }

    private function seedInitialData(): void
    {
        // This would typically run: php artisan db:seed --class=TemplateModuleSeeder
        Log::info('TemplateModule: Seeding initial data...');
    }

    private function createDefaultConfigurations(): void
    {
        // Create default configuration entries
        try {
            DB::table('template_configurations')->insert([
                'key' => 'default_template_type',
                'value' => 'standard',
                'description' => 'Default template type for new items',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            Log::info('TemplateModule: Created default configurations');
        } catch (\Exception $e) {
            Log::error('TemplateModule: Failed to create default configurations - ' . $e->getMessage());
            throw $e;
        }
    }

    private function registerPermissions(): void
    {
        // Permissions are registered by the PermissionManager
        Log::info('TemplateModule: Registering permissions...');
    }

    private function dropTables(): void
    {
        // Drop module-specific tables
        $tables = ['template_items', 'template_configurations', 'template_logs'];
        
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::drop($table);
                Log::info("TemplateModule: Dropped table {$table}");
            }
        }
    }

    private function removeConfigurations(): void
    {
        // Remove configuration entries
        DB::table('template_configurations')->truncate();
        Log::info('TemplateModule: Removed configurations');
    }

    private function removePermissions(): void
    {
        // Permissions are removed by the PermissionManager
        Log::info('TemplateModule: Removing permissions...');
    }

    private function enableServiceProviders(): void
    {
        Log::info('TemplateModule: Enabling service providers...');
    }

    private function registerRoutes(): void
    {
        Log::info('TemplateModule: Registering routes...');
    }

    private function enableScheduledJobs(): void
    {
        Log::info('TemplateModule: Enabling scheduled jobs...');
    }

    private function disableServiceProviders(): void
    {
        Log::info('TemplateModule: Disabling service providers...');
    }

    private function unregisterRoutes(): void
    {
        Log::info('TemplateModule: Unregistering routes...');
    }

    private function disableScheduledJobs(): void
    {
        Log::info('TemplateModule: Disabling scheduled jobs...');
    }
}