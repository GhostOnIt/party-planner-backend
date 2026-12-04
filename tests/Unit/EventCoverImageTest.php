<?php

namespace Tests\Unit;

use App\Mail\Support\EventCoverImage;
use App\Models\Event;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EventCoverImageTest extends TestCase
{
    private function eventWithCover(?string $url): Event
    {
        $event = new Event;
        $event->setRelation('featuredPhoto', null);
        if ($url) {
            $event->cover_photo_id = 'photo-id';
            $event->setRelation('coverPhoto', new Photo(['url' => $url]));
        }

        return $event;
    }

    public function test_event_without_cover_needs_no_storage_access(): void
    {
        Storage::shouldReceive('disk')->never();
        $this->assertNull(EventCoverImage::forEvent($this->eventWithCover(null)));
    }

    public function test_private_image_is_embedded_as_a_small_jpeg(): void
    {
        Storage::fake('s3');
        config(['filesystems.disks.s3.cdn_url' => 'https://images.example']);
        $image = imagecreatetruecolor(1600, 900);
        ob_start();
        imagepng($image);
        $png = ob_get_clean();
        imagedestroy($image);
        Storage::disk('s3')->put('events/id/photos/cover.png', $png);

        $result = EventCoverImage::forEvent($this->eventWithCover('https://images.example/events/id/photos/cover.png'));
        $this->assertNotNull($result);
        $this->assertSame('image/jpeg', $result['mime']);
        $this->assertSame('event-cover.jpg', $result['filename']);
        $this->assertLessThanOrEqual(1024 * 1024, strlen($result['binary']));
        $size = getimagesizefromstring($result['binary']);
        $this->assertSame(1200, $size[0]);
        $this->assertSame(675, $size[1]);
    }

    public function test_missing_or_invalid_image_does_not_block_invitation(): void
    {
        Storage::fake('s3');
        config(['filesystems.disks.s3.cdn_url' => 'https://images.example']);
        $event = $this->eventWithCover('https://images.example/events/id/photos/missing.png');
        $this->assertNull(EventCoverImage::forEvent($event));
        Storage::disk('s3')->put('events/id/photos/missing.png', 'not an image');
        $this->assertNull(EventCoverImage::forEvent($event));
        $this->assertNull(EventCoverImage::forEvent($this->eventWithCover('https://foreign.example/events/id/photos/missing.png')));
    }
}
