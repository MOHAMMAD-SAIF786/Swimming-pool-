<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_the_requested_seo_branding_and_favicons(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('<title>Swimming Pool Contractor in Ranchi | Ready Made Swimming Pool</title>', false)
            ->assertSee(
                '<meta name="description" content="Trusted Readymade &amp; FRP Swimming Pool Contractor in Ranchi, Jharkhand &amp; Bihar. Custom fiberglass, rooftop &amp; inground pool installation, filtration &amp; maintenance.">',
                false
            )
            ->assertSee('<meta property="og:title" content="Ready Made Swimming Pool">', false)
            ->assertSee('<meta property="og:site_name" content="Ready Made Swimming Pool">', false)
            ->assertSee('href="' . asset('favicon-48x48.png') . '"', false)
            ->assertSee('href="' . asset('favicon.ico') . '"', false)
            ->assertSee('href="' . asset('apple-touch-icon.png') . '"', false);

        preg_match('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $response->getContent(), $schemaMatch);
        $schema = json_decode($schemaMatch[1] ?? '', true);

        $this->assertSame('Ready Made Swimming Pool', $schema['name'] ?? null);
    }
}
