<?php

namespace App\Providers;

use App\Database\Connectors\NeonPostgresConnector;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', NeonPostgresConnector::class);
        $this->app->scoped('siteSettings', function () {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Setting::query()->first()?->toArray() ?? [];
        });
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            $view->with('siteSettings', $this->app->make('siteSettings'));
        });
    }
}
