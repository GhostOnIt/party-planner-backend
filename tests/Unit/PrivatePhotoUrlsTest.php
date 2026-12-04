<?php

namespace Tests\Unit;

use App\Helpers\StorageHelper;
use App\Models\Photo;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class PrivatePhotoUrlsTest extends TestCase
{
    private function disk(string $base): FilesystemAdapter
    {
        config(['filesystems.disks.s3.cdn_url' => null]);
        $disk = Mockery::mock(FilesystemAdapter::class);
        Storage::shouldReceive('disk')->with('s3')->andReturn($disk);
        $disk->shouldReceive('url')->with('__photo_url_base__')->andReturn($base . '__photo_url_base__');

        return $disk;
    }

    public function test_serialization_signs_both_images_without_mutating_stored_urls(): void
    {
        $disk = $this->disk('https://party-pictures.s3.eu-west-3.amazonaws.com/');
        $disk->shouldReceive('temporaryUrl')->twice()
            ->with('events/id/photos/photo.jpeg', Mockery::type(\DateTimeInterface::class))
            ->andReturn('https://signed.example/photo');
        $raw = 'https://party-pictures.s3.eu-west-3.amazonaws.com/events/id/photos/photo.jpeg';
        $photo = new Photo;
        $photo->setRawAttributes(['url' => $raw, 'thumbnail_url' => $raw], true);

        $data = $photo->toArray();

        $this->assertSame('https://signed.example/photo', $data['url']);
        $this->assertSame('https://signed.example/photo', $data['thumbnail_url']);
        $this->assertSame($raw, $photo->getRawOriginal('url'));
        $this->assertSame($raw, $photo->getRawOriginal('thumbnail_url'));
        $this->assertFalse($photo->isDirty());
    }

    public function test_foreign_hosts_non_photo_keys_and_traversal_are_not_signed(): void
    {
        $disk = $this->disk('https://party-pictures.s3.eu-west-3.amazonaws.com/');
        $disk->shouldNotReceive('temporaryUrl');
        foreach ([
            'https://foreign.example/events/id/photos/photo.jpeg',
            'https://party-pictures.s3.eu-west-3.amazonaws.com/activity-logs/log.json',
            'https://party-pictures.s3.eu-west-3.amazonaws.com/events/id/photos/../../../secret',
            'https://party-pictures.s3.eu-west-3.amazonaws.com/events/id/photos/%2e%2e/secret',
        ] as $url) {
            $this->assertSame($url, StorageHelper::photoReadUrl($url));
        }
        $this->assertNull(StorageHelper::photoReadUrl(null));
        $this->assertSame('', StorageHelper::photoReadUrl(''));
    }

    public function test_path_style_only_signs_the_configured_bucket_and_refreshes_old_signatures(): void
    {
        $disk = $this->disk('https://s3.eu-west-3.amazonaws.com/party-pictures/');
        $disk->shouldReceive('temporaryUrl')->once()
            ->with('events/id/photos/photo.jpeg', Mockery::type(\DateTimeInterface::class))
            ->andReturn('https://signed.example/fresh');
        $url = 'https://s3.eu-west-3.amazonaws.com/party-pictures/events/id/photos/photo.jpeg?old=signature';
        $this->assertSame('https://signed.example/fresh', StorageHelper::photoReadUrl($url));
        $foreign = 'https://s3.eu-west-3.amazonaws.com/another-bucket/events/id/photos/photo.jpeg';
        $this->assertSame($foreign, StorageHelper::photoReadUrl($foreign));
    }
}
