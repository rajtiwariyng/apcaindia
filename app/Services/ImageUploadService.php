<?php

namespace App\Services;

use App\Exceptions\ImageUploadException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Centralised admin upload handling (images, videos, PDFs), used by every admin module.
 *
 * Legacy rules kept:
 *  - If the submitted image name equals the existing path, keep the existing file (no new upload).
 *  - Images: jpg, jpeg, png; must be < 2,048,000 bytes (the forms check the same in the browser).
 *  - Stored as uniqid() . '_' . name in public/assets/upload/{subDir}/.
 *  - Failures throw ImageUploadException with a message the form shows.
 *
 * Checks added 2026-12-07:
 *  - Extensions are compared case-insensitively (photo.JPG from phones was refused).
 *  - The file must really be what its extension says: a JPG/PNG image (read with getimagesize) or a PDF
 *    (starts with %PDF). A renamed non-image is refused.
 *  - The stored name is made URL-safe ("My Photo (1).JPG" -> "<uniqid>_my-photo-1.jpg").
 *  - No file chosen -> a message instead of a server error.
 *  - Images and PDFs are stored exactly as uploaded: NO resizing and NO re-compression (owner request 2026-12-09,
 *    image quality must not drop). An optimising step added on 2026-12-07 was removed.
 */
class ImageUploadService
{
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png'];

    /**
     * Resolve the filename to persist for an image field.
     *
     * @throws ImageUploadException
     */
    public function resolve(?UploadedFile $file, ?string $imageName, ?string $imagePath, string $subDir): string
    {
        // Unchanged image: keep the existing filename, no upload performed.
        if ($imageName === $imagePath) {
            return (string) $imageName;
        }

        if ($file === null || ! $file->isValid()) {
            throw new ImageUploadException('Please choose an image (jpg or png, less than 2mb).');
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, self::IMAGE_EXTENSIONS, true)) {
            throw new ImageUploadException('Upload only jpeg,jpg or png file');
        }

        if ($file->getSize() >= 2048000) {
            throw new ImageUploadException('Image size should be less than 2mb');
        }

        $this->assertRealImage($file);

        $filename = $this->safeName($file);

        $this->moveUploaded($file, $subDir, $filename, 'Unable to upload image, please try again');

        return $filename;
    }

    /**
     * Generic validate-and-store for arbitrary file types (image, video, pdf).
     *
     * The caller decides the allowed extensions, max byte size and the exact
     * user-facing messages, so each legacy endpoint keeps its original wording.
     *
     * @param  string[]  $allowedExtensions
     * @param  array{ext:string,size:string,move:string}  $messages
     *
     * @throws ImageUploadException
     */
    public function store(UploadedFile $file, string $subDir, array $allowedExtensions, int $maxBytes, array $messages): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $allowed = array_map('strtolower', $allowedExtensions);

        if (! in_array($extension, $allowed, true)) {
            throw new ImageUploadException($messages['ext']);
        }

        if ($file->getSize() >= $maxBytes) {
            throw new ImageUploadException($messages['size']);
        }

        $isImage = in_array($extension, self::IMAGE_EXTENSIONS, true);
        if ($isImage) {
            $this->assertRealImage($file);
        } elseif ($extension === 'pdf' && ! $this->looksLikePdf($file)) {
            throw new ImageUploadException('This file is not a valid PDF.');
        }

        $filename = $this->safeName($file);

        if ($isImage) {
            $this->moveUploaded($file, $subDir, $filename, $messages['move']);
        } else {
            try {
                $file->move(public_path('assets/upload/'.$subDir), $filename);
            } catch (\Throwable $e) {
                throw new ImageUploadException($messages['move']);
            }
        }

        return $filename;
    }

    /**
     * Store an image: a lighter copy written straight to its place when worth it, otherwise the original moved.
     * (Writing a new file instead of replacing one avoids file locks.)
     *
     * @throws ImageUploadException
     */
    private function moveUploaded(UploadedFile $file, string $subDir, string $filename, string $failMessage): void
    {
        $dir = public_path('assets/upload/'.$subDir);
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        try {
            $file->move($dir, $filename);
        } catch (\Throwable $e) {
            throw new ImageUploadException($failMessage);
        }
    }

    /** "My Photo (1).JPG" -> "<uniqid>_my-photo-1.jpg" */
    private function safeName(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $base = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'file';

        return uniqid().'_'.Str::limit($base, 80, '').'.'.$extension;
    }

    /** @throws ImageUploadException */
    private function assertRealImage(UploadedFile $file): void
    {
        $info = @getimagesize($file->getRealPath());
        $extension = strtolower($file->getClientOriginalExtension());
        $expected = $extension === 'png' ? IMAGETYPE_PNG : IMAGETYPE_JPEG;

        if ($info === false || ! in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
            throw new ImageUploadException('This file is not a valid JPG or PNG image.');
        }
        if ($info[2] !== $expected) {
            throw new ImageUploadException('This image is a '.($info[2] === IMAGETYPE_PNG ? 'PNG' : 'JPG').' but its name ends in .'.$extension.'. Please rename it or save it again as '.strtoupper($extension).'.');
        }
    }

    private function looksLikePdf(UploadedFile $file): bool
    {
        $h = @fopen($file->getRealPath(), 'rb');
        if (! $h) {
            return false;
        }
        $head = (string) fread($h, 1024);
        fclose($h);

        return str_contains($head, '%PDF');
    }
}
