<?php

namespace App\Services\Admin;

use App\Models\Media;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaManager
{
    /**
     * Allowed safe raster image MIME types mapped to safe extensions.
     * SVG is intentionally excluded for security.
     *
     * @var array<string, string>
     */
    private const ALLOWED_MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public function __construct(private readonly ActivityLogger $logger) {}

    public function upload(User $actor, UploadedFile $file, ?string $altText = null): Media
    {
        $mime = $file->getMimeType() ?? '';

        if (! array_key_exists($mime, self::ALLOWED_MIME_EXTENSIONS)) {
            abort(422, 'Unsupported image type. Allowed types: JPEG, PNG, WebP, GIF.');
        }

        $extension = self::ALLOWED_MIME_EXTENSIONS[$mime];
        $folder = 'media/'.now()->format('Y/m');
        $uuid = Str::uuid()->toString();
        $fileName = $uuid.'.'.$extension;
        $dimensions = @getimagesize($file->getRealPath());
        $width = $dimensions[0] ?? null;
        $height = $dimensions[1] ?? null;
        $sizeBytes = $file->getSize() ?: 0;

        // Auto-optimize JPEG/PNG/WebP to resized WebP when PHP GD WebP support is available.
        $optimized = $this->tryConvertToWebp($file->getRealPath(), $mime, 1000, 78);
        if ($optimized !== null) {
            $extension = 'webp';
            $mime = 'image/webp';
            $fileName = $uuid.'.webp';
            $width = $optimized['width'];
            $height = $optimized['height'];
            $sizeBytes = strlen($optimized['binary']);
            Storage::disk('public')->put($folder.'/'.$fileName, $optimized['binary']);
        } else {
            Storage::disk('public')->putFileAs($folder, $file, $fileName);
        }

        $media = Media::query()->create([
            'uploaded_by' => $actor->id,
            'disk' => 'public',
            'folder' => $folder,
            'file_name' => $fileName,
            'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
            'mime_type' => $mime,
            'extension' => $extension,
            'size_bytes' => $sizeBytes,
            'width' => $width,
            'height' => $height,
            'alt_text' => $altText !== null ? trim($altText) : null,
        ]);

        $this->logger->log('media.uploaded', "Uploaded media {$media->original_name}", $media, [], $actor);

        return $media;
    }

    /**
     * Reusable helper to store any uploaded image (banner, affiliate product, etc.)
     * automatically resized & compressed to WebP when GD WebP support is enabled.
     */
    public static function storeOptimizedImage(UploadedFile $file, string $folder, int $maxWidth = 1000, int $quality = 78): string
    {
        $mime = $file->getMimeType() ?? '';
        $ext = self::ALLOWED_MIME_EXTENSIONS[$mime] ?? strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $uuid = Str::uuid()->toString();
        $folder = trim($folder, '/');

        $instance = app(self::class);
        $optimized = $instance->tryConvertToWebp($file->getRealPath(), $mime, $maxWidth, $quality);
        if ($optimized !== null) {
            $path = $folder.'/'.$uuid.'.webp';
            Storage::disk('public')->put($path, $optimized['binary']);

            return $path;
        }

        $path = $folder.'/'.$uuid.'.'.$ext;
        Storage::disk('public')->putFileAs($folder, $file, $uuid.'.'.$ext);

        return $path;
    }

    /**
     * @return array{binary: string, width: int, height: int}|null
     */
    private function tryConvertToWebp(string|false $realPath, string $mime, int $maxWidth = 1000, int $quality = 78): ?array
    {
        if (! $realPath || ! function_exists('imagewebp') || ! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($realPath),
            'image/png' => @imagecreatefrompng($realPath),
            'image/webp' => @imagecreatefromwebp($realPath),
            default => false,
        };

        if (! $source) {
            return null;
        }

        $origW = imagesx($source);
        $origH = imagesy($source);

        if ($origW > $maxWidth && $origH > 0) {
            $newW = $maxWidth;
            $newH = (int) round(($origH * $maxWidth) / $origW);
            $canvas = imagecreatetruecolor($newW, $newH);
            if ($mime === 'image/png') {
                imagealphablending($canvas, false);
                imagesavealpha($canvas, true);
            }
            imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($source);
            $source = $canvas;
            $origW = $newW;
            $origH = $newH;
        } elseif ($mime === 'image/png') {
            imagepalettetotruecolor($source);
            imagealphablending($source, true);
            imagesavealpha($source, true);
        }

        ob_start();
        $ok = imagewebp($source, null, $quality);
        $binary = (string) ob_get_clean();
        imagedestroy($source);

        if (! $ok || $binary === '') {
            return null;
        }

        return [
            'binary' => $binary,
            'width' => $origW,
            'height' => $origH,
        ];
    }

    public function updateAlt(User $actor, Media $media, ?string $altText): Media
    {
        $media->update([
            'alt_text' => $altText !== null ? trim($altText) : null,
        ]);

        $this->logger->log('media.updated', "Updated alt text for media #{$media->id}", $media, [], $actor);

        return $media;
    }

    public function delete(User $actor, Media $media): void
    {
        $path = $media->relativePath();

        if (Storage::disk($media->disk)->exists($path)) {
            Storage::disk($media->disk)->delete($path);
        }

        $name = $media->original_name;
        $media->delete();

        $this->logger->log('media.deleted', "Deleted media {$name}", null, [], $actor);
    }
}
