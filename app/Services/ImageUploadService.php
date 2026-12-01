<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use Throwable;

class ImageUploadService
{
    /**
     * Upload, resize, and create a thumbnail for an image file.
     */
    public function store(UploadedFile $file, int $maxWidth = 1200, int $maxHeight = 1200): string
    {
        $uploadDir = public_path($this->uploadFolder());
        $thumbDir = $uploadDir . DIRECTORY_SEPARATOR . 'thumb';

        File::ensureDirectoryExists($uploadDir, 0775);
        File::ensureDirectoryExists($thumbDir, 0775);

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $safeBase = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = time() . '-' . Str::random(8) . '-' . Str::limit($safeBase, 40, '') . '.' . $extension;

        try {
            $manager = new ImageManager(new GdDriver());

            $thumb = $manager->read($file->getRealPath());
            $thumb->cover(120, 120);
            $thumb->save($thumbDir . DIRECTORY_SEPARATOR . $filename);

            $main = $manager->read($file->getRealPath());
            $main->scaleDown($maxWidth, $maxHeight);
            $main->save($uploadDir . DIRECTORY_SEPARATOR . $filename);
        } catch (Throwable $e) {
            // Fallback to moving the validated upload directly if GD fails on an edge image.
            $file->move($uploadDir, $filename);
            @copy($uploadDir . DIRECTORY_SEPARATOR . $filename, $thumbDir . DIRECTORY_SEPARATOR . $filename);
        }

        return $filename;
    }

    /**
     * Delete both full-size and thumbnail copies of a stored filename.
     */
    public function delete(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $safeName = basename($filename);
        $uploadDir = public_path($this->uploadFolder());

        File::delete([
            $uploadDir . DIRECTORY_SEPARATOR . $safeName,
            $uploadDir . DIRECTORY_SEPARATOR . 'thumb' . DIRECTORY_SEPARATOR . $safeName,
        ]);
    }

    /**
     * Resolve a public asset URL for an uploaded image if it exists on disk.
     */
    public static function publicUrl(?string $filename, bool $thumb = false): ?string
    {
        if (! $filename) {
            return null;
        }

        $safeName = basename($filename);
        $baseFolder = trim((string) config('app.upload_path', 'uploads'), '/');
        $relative = $baseFolder . ($thumb ? '/thumb/' : '/') . $safeName;

        if (is_file(public_path($relative))) {
            return asset($relative);
        }

        // Fallback to full image if thumbnail is missing, or legacy root upload path.
        if ($thumb && is_file(public_path($baseFolder . '/' . $safeName))) {
            return asset($baseFolder . '/' . $safeName);
        }

        return null;
    }

    private function uploadFolder(): string
    {
        return trim((string) config('app.upload_path', 'uploads'), '/');
    }
}
