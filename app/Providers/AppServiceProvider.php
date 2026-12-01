<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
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