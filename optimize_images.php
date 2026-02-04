<?php
// optimize_images.php

$directory = __DIR__ . '/imagenes';
$quality = 80;

function convertToWebP($source, $destination, $quality)
{
    $info = getimagesize($source);
    $mime = $info['mime'];

    switch ($mime) {
        case 'image/jpeg':
            $image = @imagecreatefromjpeg($source);
            break;
        case 'image/png':
            $image = @imagecreatefrompng($source);
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            break;
        default:
            return false;
    }

    if (!$image) {
        return false;
    }

    // Save as WebP
    // For PHP < 8.1 usually requires gd with webp support. 
    // Laragon 8.1 should have it.
    if (function_exists('imagewebp')) {
        imagewebp($image, $destination, $quality);
        imagedestroy($image);
        return true;
    }

    return false;
}

function scanAndConvert($dir, $quality)
{
    if (!is_dir($dir))
        return;

    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file === '.' || $file === '..')
            continue;

        $path = $dir . '/' . $file;

        if (is_dir($path)) {
            scanAndConvert($path, $quality);
        } else {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $dest = substr($path, 0, -strlen($ext)) . 'webp';

                if (!file_exists($dest)) {
                    echo "Converting: $path -> $dest ... ";
                    if (convertToWebP($path, $dest, $quality)) {
                        echo "OK\n";
                    } else {
                        echo "FAILED\n";
                    }
                } else {
                    echo "Skipping (already exists): $dest\n";
                }
            }
        }
    }
}

echo "Starting WebP conversion...\n";
if (!function_exists('imagewebp')) {
    die("Error: This PHP installation does not support imagewebp function. Enable GD extension with WebP support.\n");
}

scanAndConvert($directory, $quality);
echo "Done.\n";
