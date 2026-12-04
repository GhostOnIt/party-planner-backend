<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class StorageHelper
{
    /**
     * Get the Storage disk for uploads (S3 only).
     *
     * @return \Illuminate\Filesystem\FilesystemAdapter
     */
    public static function disk()
    {
        return Storage::disk('s3');
    }

    /**
     * Get the public URL for a stored file path.
     * Uses CDN_URL when set (e.g. CloudFront), otherwise falls back to S3 direct URL.
     */
    public static function url(string $path): string
    {
        $cdnUrl = config('filesystems.disks.s3.cdn_url');

        if ($cdnUrl) {
            return rtrim($cdnUrl, '/') . '/' . ltrim($path, '/');
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('s3');

        return $disk->url($path);
    }

    /**
     * Authorize reads of event photos without making the S3 bucket public.
     * Sign at serialization time; keep canonical URLs in the database.
     */
    public static function photoReadUrl(?string $url): ?string
    {
        $key = self::photoPath($url);

        return $key ? self::disk()->temporaryUrl($key, now()->addHour()) : $url;
    }

    /** Resolve only event-photo keys belonging to the configured storage. */
    public static function photoPath(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        // S3 validates GetObject keys even when only constructing a URL.
        $probe = '__photo_url_base__';
        $base = parse_url(self::url($probe));
        $source = parse_url($url);
        if (!$base || !$source || empty($base['host']) || empty($source['host'])
            || !in_array($source['scheme'] ?? '', ['http', 'https'], true)
            || strcasecmp($base['host'], $source['host']) !== 0
            || ($base['port'] ?? null) !== ($source['port'] ?? null)) {
            return null;
        }

        // The base path includes the bucket when S3 uses path-style URLs.
        $prefix = substr($base['path'] ?? '', 0, -strlen($probe));
        $path = $source['path'] ?? '';
        if (!str_starts_with($path, $prefix)) {
            return null;
        }

        $key = rawurldecode(substr($path, strlen($prefix)));
        if (!preg_match('#^events/[^/]+/photos/[^/].*#', $key)
            || preg_match('#(^|/)\.{1,2}(/|$)#', $key)) {
            return null;
        }

        return $key;
    }

    /**
     * Convert a stored URL back to the S3 key.
     * Handles CDN URLs, S3 URLs and legacy /storage/ paths (extracts key for delete ops).
     */
    public static function urlToPath(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            $path = parse_url($url, PHP_URL_PATH);
            if ($path) {
                // CDN URL (e.g. CloudFront): https://cdn.net/events/xxx/photos/yyy.jpg -> events/xxx/photos/yyy.jpg
                $cdnUrl = config('filesystems.disks.s3.cdn_url');
                if ($cdnUrl) {
                    $cdnBase = rtrim($cdnUrl, '/');
                    if (str_starts_with($url, $cdnBase)) {
                        return ltrim($path, '/');
                    }
                }

                // S3 virtual-hosted style: path may include bucket
                $bucket = config('filesystems.disks.s3.bucket');
                if ($bucket && str_starts_with($path, '/' . $bucket . '/')) {
                    return ltrim(substr($path, strlen($bucket) + 2), '/');
                }
                $key = ltrim($path, '/');
                return str_starts_with($key, 'events/') ? $key : null;
            }
        }

        return preg_replace('#^/storage/#', '', $url) ?: null;
    }

    /**
     * Get the disk for a file URL (always S3).
     */
    public static function diskForUrl(?string $url)
    {
        return self::disk();
    }
}
