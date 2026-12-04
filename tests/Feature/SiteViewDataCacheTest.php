<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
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
}
