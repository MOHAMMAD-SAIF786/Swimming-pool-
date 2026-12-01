<?php

namespace Tests\Feature;

use App\Support\Media;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class MediaUrlTest extends TestCase
{
    public function test_empty_paths_return_null(): void
    {
        $this->assertNull(Media::url(null));
        $this->assertNull(Media::url(''));
    }

    public function test_external_urls_are_returned_unchanged(): void
    {
        $url = 'https://cdn.example.com/image.webp';

        $this->assertSame($url, Media::url($url));
    }

    public function test_legacy_public_upload_paths_use_a_temporary_public_disk_url(): void
    {
        $path = 'uploads/about/legacy-image.jpg';
        $url = 'https://test-bucket.s3.filebase.io/uploads/about/legacy-image.jpg';
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('temporaryUrl')
            ->once()
            ->with($path, Mockery::type(\DateTimeInterface::class))
            ->andReturnUsing(fn ($path, $expiresAt) => $url);

        Storage::shouldReceive('disk')
            ->once()
            ->with('public')
            ->andReturn($disk);

        $this->assertSame($url, Media::url($path));
    }

    public function test_storage_paths_use_a_temporary_public_disk_url(): void
    {
        $disk = Mockery::mock(FilesystemAdapter::class);
        $disk->shouldReceive('temporaryUrl')
            ->once()
            ->with('blogs/image.jpg', Mockery::type(\DateTimeInterface::class))
            ->andReturn('https://test-bucket.s3.filebase.io/blogs/image.jpg');

        Storage::shouldReceive('disk')
            ->once()
            ->with('public')
            ->andReturn($disk);

        $this->assertSame(
            'https://test-bucket.s3.filebase.io/blogs/image.jpg',
            Media::url('storage/blogs/image.jpg')
        );
    }

    public function test_s3_disk_generates_signed_filebase_urls(): void
    {
        $disk = Storage::build([
            'driver' => 's3',
            'key' => 'test-access-key',
            'secret' => 'test-secret-key',
            'region' => 'auto',
            'bucket' => 'test-bucket',
            'endpoint' => 'https://s3.filebase.io',
            'url' => 'https://test-bucket.s3.filebase.io',
            'use_path_style_endpoint' => false,
        ]);

        $url = $disk->temporaryUrl('site-media/banner.jpg', now()->addMinutes(30));
        $parsed = parse_url($url);

        $this->assertSame('https', $parsed['scheme']);
        $this->assertStringContainsString('site-media/banner.jpg', $parsed['path']);
        $this->assertStringContainsString('X-Amz-Signature=', $parsed['query']);
    }
}
