<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapStorageService
{
    /**
     * Get the active storage disk configured for rekap files.
     */
    public function activeDisk(): string
    {
        return (string) (config('services.rekap_api.disk') ?: 'local');
    }

    /**
     * Store an uploaded file inside a structured year/month archive directory.
     *
     * @return array{path: string, name: string, size: int, mime_type: ?string, disk: string}
     */
    public function storeFile(UploadedFile $file, string $category, ?string $disk = null): array
    {
        $targetDisk = $disk ?: $this->activeDisk();
        $directory = sprintf('rekap/%s/%s', $category, now()->format('Y/m'));
        $storedPath = $file->store($directory, $targetDisk);

        if ($storedPath === false) {
            throw new RuntimeException("Failed to store {$category} file on disk [{$targetDisk}].");
        }

        return [
            'path' => $storedPath,
            'name' => $file->getClientOriginalName(),
            'size' => (int) ($file->getSize() ?: 0),
            'mime_type' => $file->getClientMimeType(),
            'disk' => $targetDisk,
        ];
    }

    /**
     * Download a stored file or abort with 404 when missing.
     */
    public function download(string $disk, ?string $path, string $fallbackName): StreamedResponse
    {
        abort_if(! is_string($path) || $path === '' || ! Storage::disk($disk)->exists($path), 404);

        return Storage::disk($disk)->download($path, $fallbackName);
    }

    /**
     * Delete one or more stored paths if present.
     *
     * @param  array<int, string|null>  $paths
     */
    public function deleteFiles(string $disk, array $paths): void
    {
        $validPaths = array_values(array_filter(
            $paths,
            static fn (?string $path): bool => is_string($path) && $path !== '',
        ));

        if ($validPaths !== []) {
            Storage::disk($disk)->delete($validPaths);
        }
    }
}
