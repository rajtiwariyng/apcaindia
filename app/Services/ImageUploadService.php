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
 *  - Large photos are made lighter after upload: wider than MAX_WIDTH px -> scaled down; JPEGs re-saved at
 *    JPEG_QUALITY (phone rotation applied first). A scaled copy is always kept; a re-compressed one only if it really is
 *    smaller; any problem keeps the original file (the upload never fails because of this step).
 */
class ImageUploadService
{
    public const MAX_WIDTH = 2000;

    public const JPEG_QUALITY = 82;

    /** Re-save JPEGs above this size even when they are not too wide. */
    public const RECOMPRESS_ABOVE_BYTES = 400_000;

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

        $this->moveOrOptimise($file, $subDir, $filename, 'Unable to upload image, please try again');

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
            $this->moveOrOptimise($file, $subDir, $filename, $messages['move']);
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
    private function moveOrOptimise(UploadedFile $file, string $subDir, string $filename, string $failMessage): void
    {
        $dir = public_path('assets/upload/'.$subDir);
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        if ($this->optimise((string) $file->getRealPath(), $dir.'/'.$filename)) {
            return;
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

    /**
     * Write a lighter copy of image $path to $dest. Returns false (nothing written) when it is not worth it or
     * anything goes wrong; the caller then stores the original.
     */
    public function optimise(string $path, string $dest): bool
    {
        if (! function_exists('imagecreatetruecolor') || ! is_file($path)) {
            return false;
        }

        try {
            $info = @getimagesize($path);
            if ($info === false) {
                return false;
            }
            [$width, $height, $type] = $info;
            $size = filesize($path);
            $isJpeg = $type === IMAGETYPE_JPEG;
            $tooWide = $width > self::MAX_WIDTH;

            if (! $tooWide && ! ($isJpeg && $size > self::RECOMPRESS_ABOVE_BYTES)) {
                return false;
            }
            // Without EXIF support a re-saved phone photo could end up sideways: leave JPEGs alone then.
            if ($isJpeg && ! function_exists('exif_read_data')) {
                return false;
            }
            // Guard memory: skip very large pixel counts (~40 MP).
            if ($width * $height > 40_000_000) {
                return false;
            }

            $image = $isJpeg ? @imagecreatefromjpeg($path) : @imagecreatefrompng($path);
            if (! $image) {
                return false;
            }

            if ($isJpeg) {
                $orientation = (int) (@exif_read_data($path)['Orientation'] ?? 1);
                $rotated = match ($orientation) {
                    3 => imagerotate($image, 180, 0),
                    6 => imagerotate($image, -90, 0),
                    8 => imagerotate($image, 90, 0),
                    default => null,
                };
                if ($rotated) {
                    imagedestroy($image);
                    $image = $rotated;
                }
            }

            if (imagesx($image) > self::MAX_WIDTH) {
                $newHeight = (int) round(imagesy($image) * self::MAX_WIDTH / imagesx($image));
                $scaled = imagecreatetruecolor(self::MAX_WIDTH, $newHeight);
                if (! $isJpeg) {
                    imagealphablending($scaled, false);
                    imagesavealpha($scaled, true);
                }
                imagecopyresampled($scaled, $image, 0, 0, 0, 0, self::MAX_WIDTH, $newHeight, imagesx($image), imagesy($image));
                imagedestroy($image);
                $image = $scaled;
            } elseif (! $isJpeg) {
                imagesavealpha($image, true);
            }

            $ok = $isJpeg ? imagejpeg($image, $dest, self::JPEG_QUALITY) : imagepng($image, $dest, 9);
            imagedestroy($image);
            clearstatcache(true, $dest);

            // Too wide: always keep the scaled copy. Only re-compressed: keep it only if it is really smaller.
            if ($ok && is_file($dest) && filesize($dest) > 0 && ($tooWide || filesize($dest) < $size)) {
                return true;
            }
            if (is_file($dest)) {
                @unlink($dest);
            }

            return false;
        } catch (\Throwable $e) {
            if (is_file($dest)) {
                @unlink($dest);
            }

            return false;
        }
    }
}
