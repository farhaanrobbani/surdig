<?php

namespace App\Support;

class SignatureImageTrimmer
{
    private const ALPHA_TRANSPARENT = 120;

    private const LUMINANCE_THRESHOLD = 245;

    public static function trim(string $absolutePath): bool
    {
        if (! is_file($absolutePath) || ! function_exists('imagecreatefromstring')) {
            return false;
        }

        $data = @file_get_contents($absolutePath);

        if ($data === false) {
            return false;
        }

        $image = @imagecreatefromstring($data);

        if ($image === false) {
            return false;
        }

        try {
            if (! imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            $width = imagesx($image);
            $height = imagesy($image);

            if ($width < 2 || $height < 2) {
                return false;
            }

            $bounds = self::contentBounds($image, $width, $height);

            if ($bounds === null) {
                return false;
            }

            [$minX, $minY, $maxX, $maxY] = $bounds;

            $padding = max(6, (int) round(max($width, $height) * 0.02));
            $minX = max(0, $minX - $padding);
            $minY = max(0, $minY - $padding);
            $maxX = min($width - 1, $maxX + $padding);
            $maxY = min($height - 1, $maxY + $padding);

            $cropWidth = $maxX - $minX + 1;
            $cropHeight = $maxY - $minY + 1;

            if ($cropWidth >= $width - 2 && $cropHeight >= $height - 2) {
                return false;
            }

            $cropped = imagecreatetruecolor($cropWidth, $cropHeight);
            imagealphablending($cropped, false);
            imagesavealpha($cropped, true);
            imagefilledrectangle(
                $cropped,
                0,
                0,
                $cropWidth - 1,
                $cropHeight - 1,
                imagecolorallocatealpha($cropped, 0, 0, 0, 127)
            );
            imagecopy($cropped, $image, 0, 0, $minX, $minY, $cropWidth, $cropHeight);

            $result = self::save($cropped, $absolutePath);
            imagedestroy($cropped);

            return $result;
        } finally {
            imagedestroy($image);
        }
    }

    /**
     * @return array{0:int,1:int,2:int,3:int}|null
     */
    private static function contentBounds(\GdImage $image, int $width, int $height): ?array
    {
        $minX = $width;
        $minY = $height;
        $maxX = -1;
        $maxY = -1;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $color = imagecolorat($image, $x, $y);
                $alpha = ($color >> 24) & 0x7F;

                if ($alpha >= self::ALPHA_TRANSPARENT) {
                    continue;
                }

                $red = ($color >> 16) & 0xFF;
                $green = ($color >> 8) & 0xFF;
                $blue = $color & 0xFF;

                if (($red + $green + $blue) / 3 >= self::LUMINANCE_THRESHOLD) {
                    continue;
                }

                if ($x < $minX) {
                    $minX = $x;
                }
                if ($x > $maxX) {
                    $maxX = $x;
                }
                if ($y < $minY) {
                    $minY = $y;
                }
                if ($y > $maxY) {
                    $maxY = $y;
                }
            }
        }

        return $maxX < 0 ? null : [$minX, $minY, $maxX, $maxY];
    }

    private static function save(\GdImage $image, string $absolutePath): bool
    {
        $extension = strtolower(pathinfo($absolutePath, PATHINFO_EXTENSION));

        ob_start();

        $encoded = match ($extension) {
            'png' => imagepng($image),
            'jpg', 'jpeg' => imagejpeg($image, null, 90),
            'webp' => imagewebp($image, null, 90),
            default => false,
        };

        $output = ob_get_clean();

        if ($encoded === false || $output === '') {
            return false;
        }

        return file_put_contents($absolutePath, $output) !== false;
    }
}
