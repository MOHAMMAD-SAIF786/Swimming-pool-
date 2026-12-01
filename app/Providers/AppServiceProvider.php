<?php

namespace App\Providers;

use App\Database\Connectors\NeonPostgresConnector;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', NeonPostgresConnector::class);
    }

    public function boot(): void
    {
        if (Schema::hasTable('settings')) {
            // Single row uthane ke liye first() use karein, aur array me convert karein
            $settings = Setting::first();
            $siteSettings = $settings ? $settings->toArray() : [];

            View::share('siteSettings', $siteSettings);
        }
    }
}
