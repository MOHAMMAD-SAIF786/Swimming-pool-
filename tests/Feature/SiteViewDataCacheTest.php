<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SiteViewDataCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_shared_layout_data_is_cached_and_refreshed_after_model_updates(): void
    {
        $setting = Setting::create(['site_name' => 'Pool Company']);
        $product = Product::create([
            'title' => 'Pool Pumps',
            'name' => 'Pool Pump',
            'slug' => 'pool-pump',
            'description' => 'Pool pump description',
            'image' => 'pool-pump.jpg',
        ]);
        $service = Service::create([
            'title' => 'Pool Construction',
            'slug' => 'pool-construction',
        ]);

        $viewData = app('siteViewData');

        $this->assertSame('Pool Company', $viewData['siteSettings']['site_name']);
        $this->assertSame('Pool Pumps', $viewData['navCategories']->first()->title);
        $this->assertSame($service->id, $viewData['featuredServices']->first()->id);
        $this->assertSame($product->id, $viewData['featuredProducts']->first()->id);
        $this->assertTrue(Cache::has('site-view-data'));
        $this->get('/')->assertOk();
        $this->get(route('about'))->assertOk();

        foreach ([$setting, $product, $service] as $model) {
            Cache::put('site-view-data', ['cached' => true], now()->addMinutes(15));
            $model->save();

            $this->assertFalse(Cache::has('site-view-data'));
        }
    }

    public function test_public_pages_run_only_their_required_queries_when_shared_data_is_warm(): void
    {
        config([
            'app.maintenance.driver' => 'file',
            'cache.default' => 'database',
            'session.driver' => 'cookie',
        ]);

        Product::create([
            'title' => 'Pool Pumps',
            'name' => 'Pool Pump',
            'slug' => 'pool-pump',
            'description' => 'Pool pump description',
            'image' => 'pool-pump.jpg',
        ]);
        Cache::forget('site-view-data');
        app('siteViewData');

        $queries = [];
        DB::listen(function (QueryExecuted $query) use (&$queries): void {
            $queries[] = $query->sql;
        });

        app()->forgetScopedInstances();
        $this->get(route('about'))->assertOk();
        $this->assertCount(4, $queries);

        $queries = [];
        app()->forgetScopedInstances();
        $this->get(route('contact'))->assertOk();
        $this->assertCount(2, $queries);

        $queries = [];
        app()->forgetScopedInstances();
        $this->get(route('products.index'))->assertOk();
        $this->assertCount(3, $queries);
    }
}
