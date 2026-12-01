<?php

namespace Tests\Unit;

use App\Support\SignatureImageTrimmer;
use PHPUnit\Framework\TestCase;

class SignatureImageTrimmerTest extends TestCase
{
    public function test_transparent_border_is_trimmed(): void
    {
        $path = $this->makePaddedImage();

        $this->assertTrue(SignatureImageTrimmer::trim($path));

        $size = getimagesize($path);

        $this->assertSame(92, $size[0]);
        $this->assertSame(52, $size[1]);

        unlink($path);
    }

    public function test_image_without_margin_is_left_untouched(): void
    {
        $path = $this->makePaddedImage(false);

        $this->assertFalse(SignatureImageTrimmer::trim($path));

        $size = getimagesize($path);
        $this->assertSame(80, $size[0]);
        $this->assertSame(40, $size[1]);

        unlink($path);
    }

    private function makePaddedImage(bool $padded = true): string
    {
        $width = $padded ? 200 : 80;
        $height = $padded ? 120 : 40;

        $image = imagecreatetruecolor($width, $height);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
        imagefilledrectangle($image, 0, 0, $width - 1, $height - 1, $transparent);

        $black = imagecolorallocate($image, 0, 0, 0);

        if ($padded) {
            imagefilledrectangle($image, 60, 40, 139, 79, $black);
        } else {
            imagefilledrectangle($image, 0, 0, 79, 39, $black);
        }

        $path = tempnam(sys_get_temp_dir(), 'ttd').'.png';
        imagepng($image, $path);
        imagedestroy($image);

        return $path;
    }
}
