<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait HandlesFiles
{
    private const PUBLIC_DISK = 'public_uploads';

    private const PRIVATE_DISK = 'local';

    /**
     * Upload a public file and return its legacy relative path (uploads/...).
     */
    public function uploadFile(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $directory = trim($directory, '/');
        $name = ($filename ? Str::slug(pathinfo($filename, PATHINFO_FILENAME)) : date('Ymd_His') . '_' . Str::random(12))
            . '.' . $file->getClientOriginalExtension();

        $key = ($directory !== '' ? $directory . '/' : '') . $name;

        Storage::disk(self::PUBLIC_DISK)->putFileAs($directory, $file, $name, 'public');

        return 'uploads/' . $key;
    }

    /**
     * Upload a sensitive file to private storage and return its storage key.
     */
    public function uploadPrivateFile(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $directory = trim($directory, '/');
        $name = ($filename ? Str::slug(pathinfo($filename, PATHINFO_FILENAME)) : date('Ymd_His') . '_' . Str::random(12))
            . '.' . $file->getClientOriginalExtension();

        $key = ($directory !== '' ? $directory . '/' : '') . $name;

        Storage::disk(self::PRIVATE_DISK)->putFileAs($directory, $file, $name);

        return $key;
    }

    public function deleteFile(?string $path, string $disk = self::PUBLIC_DISK): bool
    {
        if (! $path) {
            return false;
        }

        $storage = Storage::disk($disk);
        $key = $this->normalizeStorageKey($path, $disk);

        if ($storage->exists($key)) {
            return $storage->delete($key);
        }

        // Older assignment files were saved on Laravel's public disk.
        if ($disk === self::PUBLIC_DISK && ! str_starts_with($path, 'uploads/')) {
            $legacyPublicDisk = Storage::disk('public');
            if ($legacyPublicDisk->exists($path)) {
                return $legacyPublicDisk->delete($path);
            }
        }

        // Backward compatibility with files previously written to public_path().
        $legacyPath = public_path($path);
        if (is_file($legacyPath)) {
            return unlink($legacyPath);
        }

        return false;
    }

    public function replaceFile(
        ?UploadedFile $newFile,
        ?string $oldPath,
        string $directory,
        string $disk = self::PUBLIC_DISK
    ): ?string {
        if (! $newFile) {
            return $oldPath;
        }

        $this->deleteFile($oldPath, $disk);

        return $disk === self::PRIVATE_DISK
            ? $this->uploadPrivateFile($newFile, $directory)
            : $this->uploadFile($newFile, $directory);
    }

    public function fileUrl(?string $path, ?string $fallback = null, string $disk = self::PUBLIC_DISK): ?string
    {
        if (! $path) {
            return $fallback;
        }

        if ($disk === self::PUBLIC_DISK && str_starts_with($path, 'uploads/')) {
            return asset($path);
        }

        // Keep URLs for files created before uploads were moved to public/uploads.
        if ($disk === self::PUBLIC_DISK) {
            return asset('storage/' . ltrim($path, '/'));
        }

        return Storage::disk($disk)->url($path);
    }

    public function storagePath(?string $path, string $disk = self::PUBLIC_DISK): ?string
    {
        if (! $path) {
            return null;
        }

        $storage = Storage::disk($disk);
        $key = $this->normalizeStorageKey($path, $disk);

        return $storage->exists($key) ? $storage->path($key) : null;
    }

    public function privateDownloadResponse(?string $path, ?string $name = null): BinaryFileResponse|StreamedResponse
    {
        abort_unless($path && Storage::disk(self::PRIVATE_DISK)->exists($path), 404, 'File not found.');

        return Storage::disk(self::PRIVATE_DISK)->download($path, $name);
    }

    public function privateFileResponse(?string $path): BinaryFileResponse|StreamedResponse
    {
        abort_unless($path && Storage::disk(self::PRIVATE_DISK)->exists($path), 404, 'File not found.');

        return Storage::disk(self::PRIVATE_DISK)->response($path);
    }

    private function normalizeStorageKey(string $path, string $disk): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');

        if ($disk === self::PUBLIC_DISK && str_starts_with($path, 'uploads/')) {
            return substr($path, strlen('uploads/'));
        }

        return $path;
    }
}
