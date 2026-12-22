<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'uploaded_by',
    'disk',
    'folder',
    'file_name',
    'original_name',
    'mime_type',
    'extension',
    'size_bytes',
    'width',
    'height',
    'alt_text',
    'is_active',
])]
class Media extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function relativePath(): string
    {
        return trim($this->folder, '/').'/'.$this->file_name;
    }

    public function url(): string
    {
        return Storage::disk($this->disk)->url($this->relativePath());
    }

    public function humanSize(): string
    {
        $bytes = $this->size_bytes;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }
}
