<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class ImageUploadService
{
    public const MAX_BYTES = 700 * 1024; // 700 KB ceiling

    public const MIN_BYTES = 400 * 1024; // avoid over-compressing below ~400 KB when possible

    public const MAX_DIMENSION = 1920;

    /**
     * Store an uploaded image under the given storage directory.
     * Images already ≤ 700 KB are stored as-is.
     * Larger images are resized/compressed to land under 700 KB,
     * without over-crushing below ~400 KB when quality allows.
     *
     * @return string Basename of the stored file
     */
    public function store(UploadedFile $file, string $directory): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        if (! str_starts_with($directory, 'public/')) {
            $directory = 'public/' . ltrim($directory, '/');
        }

        $size = $file->getSize() ?: 0;

        if ($size > 0 && $size <= self::MAX_BYTES) {
            return $this->storeOriginal($file, $directory);
        }

        try {
            $optimized = $this->optimizeToTarget($file);
            if ($optimized === null) {
                return $this->storeOriginal($file, $directory);
            }

            [$binary, $extension] = $optimized;
            $filename = Str::random(40) . '.' . $extension;
            $storagePath = $directory . '/' . $filename;
            $written = Storage::put($storagePath, $binary);

            if (! $written || ! Storage::exists($storagePath)) {
                Log::warning('Optimized image write failed, storing original instead');

                return $this->storeOriginal($file, $directory);
            }

            return $filename;
        } catch (Throwable $e) {
            Log::warning('Image optimize failed, storing original: ' . $e->getMessage());

            return $this->storeOriginal($file, $directory);
        }
    }

    /**
     * Store the uploaded file as-is and return its basename.
     */
    protected function storeOriginal(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory);

        if (! $path || ! Storage::exists($path)) {
            throw new \RuntimeException('Failed to store uploaded image.');
        }

        return basename($path);
    }

    /**
     * @return array{0: string, 1: string}|null [binary, extension]
     */
    protected function optimizeToTarget(UploadedFile $file): ?array
    {
        if (! extension_loaded('gd')) {
            return null;
        }

        $sourcePath = $file->getRealPath();
        if (! $sourcePath || ! is_readable($sourcePath)) {
            return null;
        }

        $mime = $file->getMimeType() ?: '';
        $image = $this->createImageResource($sourcePath, $mime);
        if ($image === false) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        if ($width < 1 || $height < 1) {
            imagedestroy($image);

            return null;
        }

        $maxSide = max($width, $height);
        if ($maxSide > self::MAX_DIMENSION) {
            $scale = self::MAX_DIMENSION / $maxSide;
            $newW = max(1, (int) round($width * $scale));
            $newH = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newW, $newH);
            if ($resized === false) {
                imagedestroy($image);

                return null;
            }

            if (in_array($mime, ['image/png', 'image/webp'], true)) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefilledrectangle($resized, 0, 0, $newW, $newH, $transparent);
            }

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);
            imagedestroy($image);
            $image = $resized;
            $width = $newW;
            $height = $newH;
        }

        // Prefer JPEG for photos (much smaller). Keep PNG/WebP when source had alpha.
        $preferJpeg = ! in_array($mime, ['image/png', 'image/webp'], true)
            || ! $this->hasTransparency($image);

        $bestUnderMax = null;
        $bestUnderMaxSize = PHP_INT_MAX;
        $bestAboveMin = null;
        $bestAboveMinSize = PHP_INT_MAX;

        if ($preferJpeg) {
            foreach ([85, 80, 75, 70, 65, 60, 55, 50] as $quality) {
                $binary = $this->encodeJpeg($image, $quality);
                if ($binary === null) {
                    continue;
                }
                $bytes = strlen($binary);

                if ($bytes <= self::MAX_BYTES && $bytes >= self::MIN_BYTES) {
                    // Ideal band: ≤700KB and ≥400KB — take first (highest quality) hit
                    imagedestroy($image);

                    return [$binary, 'jpg'];
                }

                if ($bytes <= self::MAX_BYTES && $bytes < $bestUnderMaxSize) {
                    $bestUnderMax = $binary;
                    $bestUnderMaxSize = $bytes;
                }

                if ($bytes > self::MAX_BYTES && $bytes < $bestAboveMinSize) {
                    $bestAboveMin = $binary;
                    $bestAboveMinSize = $bytes;
                }
            }
        } else {
            foreach ([9, 8, 7, 6, 5] as $compression) {
                $binary = $this->encodePng($image, $compression);
                if ($binary === null) {
                    continue;
                }
                $bytes = strlen($binary);

                if ($bytes <= self::MAX_BYTES && $bytes >= self::MIN_BYTES) {
                    imagedestroy($image);

                    return [$binary, 'png'];
                }

                if ($bytes <= self::MAX_BYTES && $bytes < $bestUnderMaxSize) {
                    $bestUnderMax = $binary;
                    $bestUnderMaxSize = $bytes;
                    $preferJpeg = false;
                }
            }

            // If PNG still too large, fall back to JPEG
            if ($bestUnderMax === null) {
                foreach ([80, 70, 60, 50] as $quality) {
                    $binary = $this->encodeJpeg($image, $quality);
                    if ($binary === null) {
                        continue;
                    }
                    $bytes = strlen($binary);
                    if ($bytes <= self::MAX_BYTES) {
                        if ($bytes >= self::MIN_BYTES) {
                            imagedestroy($image);

                            return [$binary, 'jpg'];
                        }
                        if ($bytes < $bestUnderMaxSize) {
                            $bestUnderMax = $binary;
                            $bestUnderMaxSize = $bytes;
                            $preferJpeg = true;
                        }
                    }
                }
            }
        }

        imagedestroy($image);

        // Prefer staying under 700KB even if under 400KB (must meet ceiling)
        if ($bestUnderMax !== null) {
            return [$bestUnderMax, $preferJpeg ? 'jpg' : 'png'];
        }

        // Still over 700KB — try one more aggressive dimension shrink
        return $this->aggressiveDownscale($file, $mime);
    }

    protected function aggressiveDownscale(UploadedFile $file, string $mime): ?array
    {
        $sourcePath = $file->getRealPath();
        $image = $this->createImageResource($sourcePath, $mime);
        if ($image === false) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);

        foreach ([1600, 1400, 1200, 1000, 800] as $maxSide) {
            $scale = min(1, $maxSide / max($width, $height));
            $newW = max(1, (int) round($width * $scale));
            $newH = max(1, (int) round($height * $scale));
            $resized = imagecreatetruecolor($newW, $newH);
            if ($resized === false) {
                continue;
            }
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newW, $newH, $width, $height);

            foreach ([75, 65, 55, 45] as $quality) {
                $binary = $this->encodeJpeg($resized, $quality);
                if ($binary !== null && strlen($binary) <= self::MAX_BYTES) {
                    imagedestroy($resized);
                    imagedestroy($image);

                    return [$binary, 'jpg'];
                }
            }
            imagedestroy($resized);
        }

        imagedestroy($image);

        return null;
    }

    /**
     * @return \GdImage|false
     */
    protected function createImageResource(string $path, string $mime)
    {
        return match (true) {
            str_contains($mime, 'jpeg'), str_contains($mime, 'jpg') => @imagecreatefromjpeg($path),
            str_contains($mime, 'png') => @imagecreatefrompng($path),
            str_contains($mime, 'webp') && function_exists('imagecreatefromwebp') => @imagecreatefromwebp($path),
            str_contains($mime, 'gif') => @imagecreatefromgif($path),
            default => @imagecreatefromstring((string) file_get_contents($path)),
        };
    }

    /**
     * @param  \GdImage  $image
     */
    protected function hasTransparency($image): bool
    {
        if (! function_exists('imagecolortransparent')) {
            return false;
        }

        if (imagecolortransparent($image) >= 0) {
            return true;
        }

        // Sample corners for alpha
        $w = imagesx($image);
        $h = imagesy($image);
        foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as [$x, $y]) {
            $rgba = imagecolorat($image, $x, $y);
            $alpha = ($rgba & 0x7F000000) >> 24;
            if ($alpha > 0) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  \GdImage  $image
     */
    protected function encodeJpeg($image, int $quality): ?string
    {
        ob_start();
        $ok = imagejpeg($image, null, $quality);
        $data = ob_get_clean();

        return $ok && is_string($data) ? $data : null;
    }

    /**
     * @param  \GdImage  $image
     */
    protected function encodePng($image, int $compression): ?string
    {
        ob_start();
        $ok = imagepng($image, null, $compression);
        $data = ob_get_clean();

        return $ok && is_string($data) ? $data : null;
    }

    public static function hintText(): string
    {
        return 'Max upload size after optimize: 700 KB. Files under 700 KB are kept as-is; larger files are auto-resized in your browser toward 400–700 KB. You will see the file size before you submit. Accepted: JPG, PNG, WebP, GIF.';
    }

    public static function maxUploadKb(): int
    {
        // Allow selecting larger source files; we compress on save.
        return 10240; // 10 MB input ceiling
    }
}
