<?php

namespace App\Mail\Support;

use App\Helpers\StorageHelper;
use App\Models\Event;
use Illuminate\Support\Facades\Log;

class EventCoverImage
{
    /** @return array{binary: string, mime: string, filename: string}|null */
    public static function forEvent(Event $event): ?array
    {
        try {
            $photo = $event->featured_photo;
            $key = StorageHelper::photoPath($photo?->getRawOriginal('url'));
            if (!$key) {
                return null;
            }

            $disk = StorageHelper::disk();
            $limit = 10 * 1024 * 1024;
            if ($disk->size($key) > $limit) {
                return null;
            }

            $stream = $disk->readStream($key);
            if (!is_resource($stream)) {
                return null;
            }
            try {
                $binary = stream_get_contents($stream, $limit + 1);
            } finally {
                fclose($stream);
            }

            if ($binary === false || strlen($binary) > $limit) {
                return null;
            }

            $size = @getimagesizefromstring($binary);
            if (!$size || $size[0] * $size[1] > 40_000_000
                || !in_array($size['mime'], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)
                || !function_exists('imagecreatefromstring')) {
                return null;
            }

            $memoryLimit = ini_parse_quantity(ini_get('memory_limit'));
            $estimatedMemory = memory_get_usage(true) + $size[0] * $size[1] * 8
                + strlen($binary) * 2 + 16 * 1024 * 1024;
            if ($memoryLimit > 0 && $estimatedMemory > $memoryLimit) {
                return null;
            }

            $source = @imagecreatefromstring($binary);
            if (!$source) {
                return null;
            }

            // Preserve the entire cover, including text on posters; avoid cropping.
            $scale = min(1, 1200 / $size[0], 800 / $size[1]);
            $width = max(1, (int) round($size[0] * $scale));
            $height = max(1, (int) round($size[1] * $scale));
            $canvas = imagecreatetruecolor($width, $height);
            try {
                imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
                imagecopyresampled($canvas, $source, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
                ob_start();
                try {
                    imagejpeg($canvas, null, 80);
                    $jpeg = ob_get_contents();
                } finally {
                    ob_end_clean();
                }
            } finally {
                imagedestroy($source);
                imagedestroy($canvas);
            }

            if (!$jpeg || strlen($jpeg) > 1024 * 1024) {
                return null;
            }

            return ['binary' => $jpeg, 'mime' => 'image/jpeg', 'filename' => 'event-cover.jpg'];
        } catch (\Throwable $exception) {
            // A missing cover must never prevent delivery of the invitation.
            Log::warning('Invitation cover unavailable', [
                'event_id' => $event->id,
                'exception' => $exception::class,
            ]);

            return null;
        }
    }
}
