<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Shared secure file upload service for images (jpg/jpeg/png/webp, max 2 MB)
 * and resume PDFs (pdf, max 5 MB) stored on the "public" disk.
 */
class FileUploadService
{
    private const IMAGE_MIMES = 'jpg,jpeg,png,webp';
    private const IMAGE_MIMETYPES = 'image/jpeg,image/png,image/webp';
    private const IMAGE_MAX_KB = 2048;

    private const PDF_MIMES = 'pdf';
    private const PDF_MIMETYPES = 'application/pdf';
    private const PDF_MAX_KB = 5120;

    /**
     * @return list<string>
     */
    public static function imageRules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimes:' . self::IMAGE_MIMES,
            'mimetypes:' . self::IMAGE_MIMETYPES,
            'max:' . self::IMAGE_MAX_KB,
        ];
    }

    /**
     * @return list<string>
     */
    public static function pdfRules(bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'file',
            'mimes:' . self::PDF_MIMES,
            'mimetypes:' . self::PDF_MIMETYPES,
            'max:' . self::PDF_MAX_KB,
        ];
    }

    public function replaceImage(?UploadedFile $file, string $folder, ?string $currentPath = null): ?string
    {
        return $this->replace($file, $folder, $currentPath, ['jpg', 'jpeg', 'png', 'webp']);
    }

    public function replacePdf(?UploadedFile $file, string $folder, ?string $currentPath = null): ?string
    {
        return $this->replace($file, $folder, $currentPath, ['pdf']);
    }

    public function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        // Never delete seeded static assets under public/image/ or external URLs
        if (Str::startsWith($path, ['http://', 'https://', '/', 'image/'])) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    /**
     * Store a new file with a cryptographically random name and delete the previous uploaded file.
     *
     * @param  list<string>  $allowedExtensions
     */
    private function replace(?UploadedFile $file, string $folder, ?string $currentPath, array $allowedExtensions): ?string
    {
        if (! $file) {
            return $currentPath;
        }

        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());
        if (! in_array($extension, $allowedExtensions, true)) {
            $extension = $allowedExtensions[0];
        }

        $filename = Str::random(32) . '.' . $extension;
        $directory = 'uploads/' . trim($folder, '/');
        $storedPath = $file->storeAs($directory, $filename, 'public');

        if ($storedPath && $currentPath && $currentPath !== $storedPath) {
            $this->delete($currentPath);
        }

        return $storedPath ?: $currentPath;
    }
}
