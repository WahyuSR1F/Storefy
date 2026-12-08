<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoService
{
    /**
     * Upload a photo to local public storage.
     */
    public function upload(UploadedFile $file): string
    {
        $filename = Str::random(40).'.'.$file->getClientOriginalExtension();

        return $file->storeAs('inventory', $filename, 'public');
    }

    /**
     * Delete a photo from local public storage.
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }

        return false;
    }

    /**
     * Get the public URL of a photo.
     */
    public function getUrl(string $path): string
    {
        return Storage::disk('public')->url($path);
    }

    /**
     * Get the thumbnail URL of a photo.
     */
    public function getThumbnailUrl(string $path, int $width = 200, int $height = 200): string
    {
        return $this->getUrl($path);
    }

    /**
     * Validate photo file.
     */
    public function validate(UploadedFile $file): bool
    {
        $maxSize = config('inventory.photo.max_size');
        $allowedTypes = config('inventory.photo.allowed_types');

        if ($file->getSize() > $maxSize) {
            return false;
        }

        if (! in_array($file->getMimeType(), $allowedTypes)) {
            return false;
        }

        return true;
    }
}
