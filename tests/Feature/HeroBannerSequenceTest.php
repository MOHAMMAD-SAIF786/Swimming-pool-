<?php

namespace Tests\Feature;

use App\Models\Banner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroBannerSequenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_video_before_images_and_configures_it_to_advance(): void
    {
        Banner::create([
            'title' => 'Empty banner',
            'image' => '',
            'type' => 'video',
        ]);
        Banner::create([
            'title' => 'Banner image one',
            'image' => 'site-media/banners/images/one.jpg',
            'type' => 'image',
        ]);
        Banner::create([
            'title' => 'Banner image two',
            'image' => 'site-media/banners/images/two.jpg',
            'type' => 'image',
        ]);
        Banner::create([
            'title' => 'Banner video',
            'image' => 'site-media/banners/videos/hero.mp4',
            'type' => 'video',
        ]);

        $html = $this->get('/')
            ->assertOk()
            ->getContent();

        $videoPosition = strpos($html, 'Banner video');
        $firstImagePosition = strpos($html, 'Banner image one');
        $secondImagePosition = strpos($html, 'Banner image two');

        $this->assertNotFalse($videoPosition);
        $this->assertNotFalse($firstImagePosition);
        $this->assertNotFalse($secondImagePosition);
        $this->assertTrue($videoPosition < $firstImagePosition);
        $this->assertTrue($firstImagePosition < $secondImagePosition);
        $this->assertStringNotContainsString('Empty banner', $html);
        $this->assertStringContainsString('autoplay muted playsinline preload="auto"', $html);
        $this->assertStringContainsString('poster="', $html);
        $this->assertStringContainsString('@ended="advanceVideo(0)"', $html);
        $this->assertSame(0, preg_match('/<video\b[^>]*\sloop(?:\s|>)/i', $html));
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('video.currentTime = 0', $html);
        $this->assertStringContainsString('HTMLMediaElement.NETWORK_NO_SOURCE', $html);
        $this->assertStringContainsString('video.load()', $html);
        $this->assertStringContainsString('video.play()', $html);
        $this->assertStringContainsString('waitForVideoReady', $html);
        $this->assertStringContainsString("'loadeddata'", $html);
        $this->assertStringContainsString("'canplay'", $html);
        $this->assertStringContainsString('playFailureDelay: 1500', $html);
        $this->assertSame(1, preg_match_all('/<h1\b/', $html));
    }
}
