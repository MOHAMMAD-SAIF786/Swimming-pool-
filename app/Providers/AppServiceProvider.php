<?php

namespace App\Providers;

use App\Database\Connectors\NeonPostgresConnector;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Blog;
use App\Models\Setting;
use App\Support\SeoMetadata;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    private const SITE_VIEW_DATA_CACHE_KEY = 'site-view-data';

    public function register(): void
    {
        $this->app->bind('db.connector.pgsql', NeonPostgresConnector::class);

        $this->app->scoped('siteViewData', function (): array {
            return Cache::remember(self::SITE_VIEW_DATA_CACHE_KEY, now()->addMinutes(15), function (): array {
                $hasTable = fn (string $table): bool => $this->app->environment('production')
                    || Schema::hasTable($table);

                $settings = $hasTable('settings')
                    ? Setting::query()->first()?->toArray() ?? []
                    : [];
                $products = $hasTable('products');
                $services = $hasTable('services');

                $navCategories = $products
                    ? Product::query()->select('title')->distinct()->get()
                    : collect();
                $mainServices = $services
                    ? Service::query()->whereNull('parent_id')->with('children')->get()
                    : collect();
                $footerProducts = $products
                    ? Product::query()->whereNull('parent_id')->latest()->take(6)->get()
                    : collect();
                $footerServices = $mainServices->sortByDesc('created_at')->take(6)->values();

                if ($footerProducts->isEmpty() && $products) {
                    $footerProducts = Product::query()->latest()->take(6)->get();
                }

                $featuredProducts = $products
                    ? Product::query()->whereIn('id', function ($query) {
                        $query->selectRaw('MIN(id)')
                            ->from('products')
                            ->whereIn('title', ['Pool Fittings', 'Pool Pumps', 'Pool Filters'])
                            ->groupBy('title');
                    })->get()
                    : collect();

                return [
                    'siteSettings' => $settings,
                    'navCategories' => $navCategories,
                    'mainServices' => $mainServices,
                    'footerProducts' => $footerProducts,
                    'footerServices' => $footerServices,
                    'featuredServices' => $mainServices->sortByDesc('created_at')->take(6)->values(),
                    'featuredProducts' => $featuredProducts,
                ];
            });
        });
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        $forgetSiteViewData = static function ($model): void {
            Cache::forget(self::SITE_VIEW_DATA_CACHE_KEY);
        };

        foreach ([Setting::class, Product::class, Service::class] as $model) {
            $model::saved($forgetSiteViewData);
            $model::deleted($forgetSiteViewData);
        }

        $forgetSitemap = static function (): void {
            Cache::forget(SeoMetadata::sitemapCacheKey());
        };
        foreach ([Blog::class, Product::class, ProductCategory::class, Service::class] as $model) {
            $model::saved($forgetSitemap);
            $model::deleted($forgetSitemap);
        }

        View::composer(['layouts.app', 'welcome'], function ($view) {
            $view->with($this->app->make('siteViewData'));
        });
    }
}
