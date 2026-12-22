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
        $fileName = Str::uuid()->toString().'.'.$extension;
        $dimensions = @getimagesize($file->getRealPath());

        Storage::disk('public')->putFileAs($folder, $file, $fileName);

        $media = Media::query()->create([
            'uploaded_by' => $actor->id,
            'disk' => 'public',
            'folder' => $folder,
            'file_name' => $fileName,
            'original_name' => Str::limit($file->getClientOriginalName(), 255, ''),
            'mime_type' => $mime,
            'extension' => $extension,
            'size_bytes' => $file->getSize() ?: 0,
            'width' => $dimensions[0] ?? null,
            'height' => $dimensions[1] ?? null,
            'alt_text' => $altText !== null ? trim($altText) : null,
        ]);

        $this->logger->log('media.uploaded', "Uploaded media {$media->original_name}", $media, [], $actor);

        return $media;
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
