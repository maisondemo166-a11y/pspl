<?php

declare(strict_types=1);

$routes = [
    '/' => 'home',
    '/about' => 'about',
    '/services' => 'service',
    '/property' => 'property',
    '/contact' => 'contact',
];

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';

$page = $routes[$path] ?? null;

if ($page === null) {
    http_response_code(404);
    $page = '404';
}

$viewFile = __DIR__ . '/views/' . $page . '.php';

require __DIR__ . '/includes/header.php';

if (is_file($viewFile)) {
    require $viewFile;
} else {
    http_response_code(404);
    echo '<main class="mx-auto max-w-7xl px-5 py-24"><h1 class="text-4xl font-bold">404 - Page Not Found</h1></main>';
}

require __DIR__ . '/includes/footer.php';
