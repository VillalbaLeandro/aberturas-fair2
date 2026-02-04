<?php
// convert_and_cleanup.php

$directory = __DIR__ . '/imagenes';
ini_set('memory_limit', '-1');
$quality = 80;

function convertToWebP($source, $destination, $quality)
{
    $info = @getimagesize($source);
    if (!$info)
        return false;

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

    if (function_exists('imagewebp')) {
        $result = imagewebp($image, $destination, $quality);
        imagedestroy($image);
        return $result;
    }

    return false;
}

function processDirectory($dir, $quality)
{
    if (!is_dir($dir))
        return;

    $files = scandir($dir);
    echo "Scanning directory: $dir\n";

    foreach ($files as $file) {
        if ($file === '.' || $file === '..')
            continue;

        $path = $dir . '/' . $file;

        if (is_dir($path)) {
            processDirectory($path, $quality);
        } else {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                $webpPath = substr($path, 0, -strlen($ext)) . 'webp';

                // If WebP doesn't exist, create it
                if (!file_exists($webpPath)) {
                    echo "Converting: $path -> $webpPath ... ";
                    if (convertToWebP($path, $webpPath, $quality)) {
                        echo "OK. Deleting original... ";
                        if (unlink($path)) {
                            echo "Deleted.\n";
                        } else {
                            echo "Failed to delete.\n";
                        }
                    } else {
                        echo "FAILED to convert.\n";
                    }
                } else {
                    // WebP exists, just delete original
                    echo "WebP exists. Deleting original: $path ... ";
                    if (unlink($path)) {
                        echo "Deleted.\n";
                    } else {
                        echo "Failed to delete.\n";
                    }
                }
            }
        }
    }
}

echo "Starting WebP conversion and cleanup...\n";
if (!function_exists('imagewebp')) {
    die("Error: This PHP installation does not support imagewebp function.\n");
}

processDirectory($directory, $quality);
echo "All done.\n";
