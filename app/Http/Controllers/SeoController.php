<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Support\SeoMetadata;
use Carbon\Carbon;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $content = implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /dashboard',
            'Allow: /',
            'Allow: /assets/',
            'Allow: /build/',
            'Allow: /css/',
            'Allow: /fonts/',
            'Allow: /images/',
            'Allow: /js/',
            'Allow: /storage/',
            'Allow: /uploads/',
            'Allow: /sitemap.xml',
            'Sitemap: ' . $baseUrl . '/sitemap.xml',
            '',
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemap(): Response
    {
        $baseUrl = rtrim((string) config('app.url'), '/');
        $xml = Cache::remember(
            SeoMetadata::sitemapCacheKey(),
            now()->addMinutes(10),
            fn (): string => $this->renderSitemap($baseUrl)
        );

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function renderSitemap(string $baseUrl): string
    {
        $pages = [
            ['path' => '/', 'view' => 'welcome'],
            ['path' => '/about-us', 'view' => 'about'],
            ['path' => '/contact-us', 'view' => 'contact'],
            ['path' => '/terms-and-conditions', 'view' => 'terms-and-conditions'],
            ['path' => '/privacy-policy', 'view' => 'privacy-policy'],
            ['path' => '/products', 'view' => 'products.index'],
            ['path' => '/services', 'view' => 'services.index'],
            ['path' => '/blogs', 'view' => 'blogs.index'],
            ['path' => '/videos', 'view' => 'videos.index'],
            ['path' => '/gallery', 'view' => 'gallery.index'],
        ];

        $urls = collect($pages)->map(fn (array $page): array => [
            'loc' => $baseUrl . $page['path'],
            'lastmod' => $this->viewLastModified($page['view']),
        ]);

        $categoryLastModified = Product::query()
            ->selectRaw('LOWER(TRIM(title)) AS normalized_title, MAX(updated_at) AS last_modified')
            ->groupByRaw('LOWER(TRIM(title))')
            ->pluck('last_modified', 'normalized_title');
        $categoryRecordLastModified = ProductCategory::query()
            ->selectRaw('LOWER(TRIM(title)) AS normalized_title, MAX(updated_at) AS last_modified')
            ->groupByRaw('LOWER(TRIM(title))')
            ->pluck('last_modified', 'normalized_title');
        $categories = Product::query()->distinct()->pluck('title')
            ->filter(fn ($title): bool => is_string($title) && trim($title) !== '')
            ->unique(fn ($title): string => Str::lower(trim($title)));

        foreach ($categories as $title) {
            $normalizedTitle = Str::lower(trim($title));
            $lastModified = max(
                (string) ($categoryLastModified[$normalizedTitle] ?? ''),
                (string) ($categoryRecordLastModified[$normalizedTitle] ?? '')
            );
            $urls->push([
                'loc' => $baseUrl . route('products.category', ['title' => $title], false),
                'lastmod' => $this->formatLastModified($lastModified !== '' ? $lastModified : null),
            ]);
        }

        $this->appendModels($urls, Product::query()->select(['slug', 'updated_at', 'created_at'])->get(), 'products.show', 'slug');
        $this->appendModels($urls, Service::query()->select(['slug', 'updated_at', 'created_at'])->get(), 'services.show', 'slug');
        $this->appendModels($urls, Blog::query()->select(['slug', 'updated_at', 'created_at'])->get(), 'blogs.show', 'slug');

        return view('seo.sitemap', ['urls' => $urls->unique('loc')->values()])->render();
    }

    private function appendModels(Collection $urls, Collection $models, string $routeName, string $key): void
    {
        foreach ($models as $model) {
            $urls->push([
                'loc' => rtrim((string) config('app.url'), '/') . route($routeName, [$model->{$key}], false),
                'lastmod' => $this->formatLastModified($model->updated_at ?? $model->created_at),
            ]);
        }
    }

    private function viewLastModified(string $view): string
    {
        $path = resource_path('views/' . str_replace('.', DIRECTORY_SEPARATOR, $view) . '.blade.php');

        return $this->formatLastModified(file_exists($path) ? Carbon::createFromTimestamp(filemtime($path)) : now());
    }

    private function formatLastModified(mixed $value): string
    {
        return ($value instanceof Carbon ? $value : Carbon::parse($value ?? now()))->toAtomString();
    }
}
