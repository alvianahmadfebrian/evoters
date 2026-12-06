<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Save and optimize an uploaded image inside public/{subDir}, resizing if larger than $maxWidth.
     * Falls back to moving the raw file if GD cannot decode it.
     */
    public function storeOptimized(UploadedFile $file, string $subDir, int $maxWidth = 1400, int $quality = 82, int $randLength = 5): string
    {
        $targetDir = public_path($subDir);
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = time() . '_' . Str::random($randLength) . '.' . $ext;
        $destination = $targetDir . DIRECTORY_SEPARATOR . $filename;

        if (!function_exists('imagecreatetruecolor')) {
            $file->move($targetDir, $filename);
            return trim($subDir, '/') . '/' . $filename;
        }

        $tmpPath = $file->getRealPath();
        $info = $tmpPath ? @getimagesize($tmpPath) : false;
        if (!$info || empty($info[0]) || empty($info[1])) {
            $file->move($targetDir, $filename);
            return trim($subDir, '/') . '/' . $filename;
        }

        [$srcW, $srcH, $type] = $info;
        $srcImg = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($tmpPath),
            IMAGETYPE_PNG => @imagecreatefrompng($tmpPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
            default => false,
        };

        if (!$srcImg) {
            $file->move($targetDir, $filename);
            return trim($subDir, '/') . '/' . $filename;
        }

        if ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmpPath);
            if (!empty($exif['Orientation'])) {
                $srcImg = match ((int) $exif['Orientation']) {
                    3 => imagerotate($srcImg, 180, 0) ?: $srcImg,
                    6 => imagerotate($srcImg, -90, 0) ?: $srcImg,
                    8 => imagerotate($srcImg, 90, 0) ?: $srcImg,
                    default => $srcImg,
                };
                $srcW = imagesx($srcImg);
                $srcH = imagesy($srcImg);
            }
        }

        $targetImg = $srcImg;
        if ($srcW > $maxWidth) {
            $newW = $maxWidth;
            $newH = (int) round(($srcH / $srcW) * $newW);
            $resized = imagecreatetruecolor($newW, $newH);

            if ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
                $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
                imagefill($resized, 0, 0, $transparent);
            }

            imagecopyresampled($resized, $srcImg, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);
            imagedestroy($srcImg);
            $targetImg = $resized;
        } elseif ($type === IMAGETYPE_PNG || $type === IMAGETYPE_WEBP) {
            imagealphablending($targetImg, false);
            imagesavealpha($targetImg, true);
        }

        $saved = match ($type) {
            IMAGETYPE_JPEG => @imagejpeg($targetImg, $destination, $quality),
            IMAGETYPE_PNG => @imagepng($targetImg, $destination, 7),
            IMAGETYPE_WEBP => function_exists('imagewebp') ? @imagewebp($targetImg, $destination, $quality) : false,
            default => false,
        };

        imagedestroy($targetImg);

        if (!$saved) {
            $file->move($targetDir, $filename);
        }

        return trim($subDir, '/') . '/' . $filename;
    }
}
