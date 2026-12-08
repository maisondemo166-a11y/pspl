<?php

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

$file = realpath(__DIR__ . $path);
$assetsDirectory = realpath(__DIR__ . '/assets');
$distDirectory = realpath(__DIR__ . '/dist');

$isPublicFile = static function (string $file, string|false $directory): bool {
    return $directory !== false && str_starts_with($file, $directory . DIRECTORY_SEPARATOR);
};

if (
    $file !== false &&
    is_file($file) &&
    (
        $isPublicFile($file, $assetsDirectory) ||
        $isPublicFile($file, $distDirectory)
    )
) {
    return false;
}

require __DIR__ . '/index.php';
