<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnicalSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_robots_txt_blocks_private_routes_and_points_to_the_canonical_sitemap(): void
    {
        config(['app.url' => 'https://www.example.test']);

        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSeeText('Disallow: /admin')
            ->assertSeeText('Disallow: /login')
            ->assertSeeText('Disallow: /dashboard')
            ->assertSeeText('Allow: /')
            ->assertSeeText('Allow: /build/')
            ->assertSeeText('Allow: /sitemap.xml')
            ->assertSeeText('Sitemap: https://www.example.test/sitemap.xml');
    }

    public function test_sitemap_is_valid_unique_xml_and_includes_public_dynamic_content(): void
    {
        config(['app.url' => 'https://www.example.test']);
        Product::create([
            'name' => 'Swimming Pool Pump',
            'title' => 'Pool Pumps',
            'slug' => 'swimming-pool-pump',
            'description' => 'Pool pump equipment',
            'image' => 'pool-pump.jpg',
        ]);
        Service::create([
            'title' => 'Pool Installation',
            'slug' => 'pool-installation',
            'description' => 'Swimming pool installation service',
        ]);
        Blog::create([
            'title' => 'Pool Care Guide',
            'slug' => 'pool-care-guide',
            'excerpt' => 'A practical pool care guide',
            'content' => 'Pool care information',
        ]);

        $response = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $locations = [];
        foreach ($xml->url as $entry) {
            $locations[] = (string) $entry->loc;
            $this->assertNotFalse(\DateTime::createFromFormat(DATE_ATOM, (string) $entry->lastmod));
        }
        $this->assertCount(count($locations), array_unique($locations));
        $this->assertContains('https://www.example.test/', $locations);
        $this->assertContains('https://www.example.test/products', $locations);
        $this->assertContains('https://www.example.test/products/category/Pool%20Pumps', $locations);
        $this->assertContains('https://www.example.test/products/swimming-pool-pump', $locations);
        $this->assertContains('https://www.example.test/services/pool-installation', $locations);
        $this->assertContains('https://www.example.test/blog-details/pool-care-guide', $locations);
        $this->assertStringContainsString('<lastmod>', $response->getContent());
        foreach ($locations as $location) {
            $this->get(parse_url($location, PHP_URL_PATH))->assertOk();
        }

        Blog::create([
            'title' => 'Second Pool Guide',
            'slug' => 'second-pool-guide',
            'content' => 'Additional pool information',
        ]);
        $this->assertStringContainsString(
            'https://www.example.test/blog-details/second-pool-guide',
            $this->get('/sitemap.xml')->getContent()
        );
    }

    public function test_public_pages_have_unique_sized_metadata_canonicals_and_one_h1(): void
    {
        config(['app.url' => 'https://www.example.test']);
        Product::create([
            'name' => 'Swimming Pool Filter',
            'title' => 'Pool Filters',
            'slug' => 'swimming-pool-filter',
            'description' => str_repeat('Swimming pool filter equipment for clean water. ', 4),
            'image' => 'pool-filter.jpg',
        ]);
        Service::create([
            'title' => 'Swimming Pool Maintenance',
            'slug' => 'swimming-pool-maintenance',
            'description' => str_repeat('Swimming pool maintenance and water care service. ', 4),
        ]);
        Blog::create([
            'title' => 'Swimming Pool Care Guide',
            'slug' => 'swimming-pool-care-guide',
            'excerpt' => str_repeat('Helpful swimming pool care advice for homeowners. ', 4),
            'content' => '<h2>Pool care</h2><p>Keep pool water clean.</p>',
        ]);

        $paths = [
            '/',
            '/about-us',
            '/contact-us',
            '/terms-and-conditions',
            '/privacy-policy',
            '/products',
            '/products/category/Pool%20Filters',
            '/products/swimming-pool-filter',
            '/services',
            '/services/swimming-pool-maintenance',
            '/blogs',
            '/blog-details/swimming-pool-care-guide',
            '/videos',
            '/gallery',
        ];
        $titles = [];
        $descriptions = [];

        foreach ($paths as $path) {
            $response = $this->get($path)->assertOk();
            $html = $response->getContent();

            preg_match('/<title>(.*?)<\/title>/s', $html, $titleMatches);
            preg_match('/<meta name="description" content="([^"]*)"/', $html, $descriptionMatches);
            preg_match('/<link rel="canonical" href="([^"]*)"/', $html, $canonicalMatches);

            $this->assertNotEmpty($titleMatches[1] ?? null, $path . ' has a page title');
            $this->assertGreaterThanOrEqual(50, mb_strlen(html_entity_decode($titleMatches[1])), $path . ' title length');
            $this->assertLessThanOrEqual(65, mb_strlen(html_entity_decode($titleMatches[1])), $path . ' title length');
            $this->assertNotEmpty($descriptionMatches[1] ?? null, $path . ' has a description');
            $this->assertGreaterThanOrEqual(130, mb_strlen(html_entity_decode($descriptionMatches[1])));
            $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($descriptionMatches[1])));
            $this->assertSame('https://www.example.test' . ($path === '/' ? '/' : $path), html_entity_decode($canonicalMatches[1] ?? ''));
            $this->assertSame(1, substr_count($html, 'rel="canonical"'));
            $this->assertMatchesRegularExpression('/<link rel="icon" href="[^"]*\/favicon\.ico" sizes="any">/', $html);
            $this->assertSame(1, substr_count($html, '<h1'));
            $this->assertStringContainsString('property="og:title"', $html);
            $this->assertStringContainsString('property="og:description"', $html);
            $this->assertStringContainsString('property="og:url"', $html);
            $this->assertStringContainsString('property="og:image"', $html);
            $this->assertStringContainsString('property="og:type"', $html);
            $this->assertStringContainsString('name="twitter:card"', $html);
            $this->assertStringContainsString('name="twitter:title"', $html);
            $this->assertStringContainsString('name="twitter:description"', $html);
            $this->assertStringContainsString('name="twitter:image"', $html);
            $this->assertStringContainsString('name="robots" content="index, follow"', $html);

            preg_match('#<script type="application/ld\+json">\s*(.*?)\s*</script>#s', $html, $schemaMatches);
            $schema = json_decode($schemaMatches[1] ?? '', true);
            $this->assertSame(JSON_ERROR_NONE, json_last_error(), $path . ' has valid JSON-LD');
            $this->assertSame('HomeAndConstructionBusiness', $schema['@type'] ?? null);
            $this->assertSame('https://www.example.test/', $schema['url'] ?? null);
            $this->assertSame(['Ranchi', 'Jharkhand', 'Bihar'], array_column($schema['areaServed'] ?? [], 'name'));
            $this->assertNotEmpty($schema['image'] ?? null);
            $this->assertStringStartsWith('https://', $schema['image']);
            $this->assertStringNotContainsString(':null', json_encode($schema));

            $titles[] = html_entity_decode($titleMatches[1]);
            $descriptions[] = html_entity_decode($descriptionMatches[1]);

            $previousLibxmlSetting = libxml_use_internal_errors(true);
            $document = new \DOMDocument();
            $document->loadHTML($html);
            foreach ($document->getElementsByTagName('img') as $image) {
                $this->assertNotSame('', trim($image->getAttribute('alt')), $path . ' image has alt text');
                $this->assertGreaterThan(0, (int) $image->getAttribute('width'), $path . ' image has width');
                $this->assertGreaterThan(0, (int) $image->getAttribute('height'), $path . ' image has height');
                $this->assertContains($image->getAttribute('loading'), ['eager', 'lazy'], $path . ' image has loading priority');
            }
            $xpath = new \DOMXPath($document);
            $headings = $xpath->query('//main//*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6]');
            $previousHeadingLevel = 0;
            foreach ($headings as $heading) {
                $headingLevel = (int) substr($heading->tagName, 1);
                if ($previousHeadingLevel > 0) {
                    $this->assertLessThanOrEqual($previousHeadingLevel + 1, $headingLevel, $path . ' heading hierarchy');
                }
                $previousHeadingLevel = $headingLevel;
            }
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxmlSetting);
        }

        $this->assertCount(count($titles), array_unique($titles));
        $this->assertCount(count($descriptions), array_unique($descriptions));

        $this->get('/products?page=2&utm_source=campaign')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://www.example.test/products?page=2">', false);
    }

    public function test_admin_login_page_is_noindex(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }
}
