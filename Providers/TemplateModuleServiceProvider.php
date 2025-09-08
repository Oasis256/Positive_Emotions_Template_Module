<?php

namespace Modules\Plugins\TemplateModule\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Gate;
use Modules\Plugins\TemplateModule\Models\TemplateItem;
use Modules\Plugins\TemplateModule\Policies\TemplateItemPolicy;
use Modules\Plugins\TemplateModule\Services\TemplateService;

class TemplateModuleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Register the service
        $this->app->singleton(TemplateService::class, function ($app) {
            return new TemplateService();
        });

        // Register console commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Modules\Plugins\TemplateModule\Console\Commands\TemplateProcessCommand::class,
            ]);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load module routes
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../Routes/api.php');

        // Load module views
        $this->loadViewsFrom(__DIR__ . '/../Resources/Views', 'template');

        // Load module migrations
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');

        // Load module translations
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'template');

        // Register policies
        Gate::policy(TemplateItem::class, TemplateItemPolicy::class);

        // Publish assets
        $this->publishes([
            __DIR__ . '/../Resources/Assets' => public_path('modules/template'),
        ], 'template-assets');

        // Publish config
        $this->publishes([
            __DIR__ . '/../Config/template.php' => config_path('template.php'),
        ], 'template-config');

        // Register middleware
        Route::middlewareGroup('template', [
            \Modules\Plugins\TemplateModule\Http\Middleware\TemplateAccessMiddleware::class,
        ]);

        // Register event listeners
        $this->registerEventListeners();
    }

    /**
     * Register event listeners
     */
    private function registerEventListeners(): void
    {
        // Event listeners are typically registered in the EventServiceProvider
        // but for module-specific events, we can register them here
    }
}