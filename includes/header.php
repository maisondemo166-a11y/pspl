<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PSPL creates thoughtfully designed homes, buildings and architectural spaces.">
    <title>PSPL | Prateek Seasworth</title>
    <?php
        $cssFile = glob(__DIR__ . '/../dist/assets/main-*.css')[0] ?? null;
        $jsFile = glob(__DIR__ . '/../dist/assets/main-*.js')[0] ?? null;
    ?>
    <?php if ($cssFile): ?>
        <link rel="stylesheet" href="/dist/assets/<?= htmlspecialchars(basename($cssFile)) ?>">
    <?php else: ?>
        <link rel="stylesheet" href="http://localhost:5173/src/css/style.css">
    <?php endif; ?>
    <?php if ($jsFile): ?>
        <script type="module" src="/dist/assets/<?= htmlspecialchars(basename($jsFile)) ?>"></script>
    <?php else: ?>
        <script type="module" src="http://localhost:5173/src/js/main.js"></script>
    <?php endif; ?>
</head>
<body id="top">
    <?php
        $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $currentPath = rtrim($currentPath, '/') ?: '/';
        $isActive = static fn(string $path): string => $currentPath === $path ? ' site-header__link--active' : '';
    ?>
    <header class="site-header">
        <div class="site-header__inner">
            <a href="/" class="pspl-logo" aria-label="PSPL home">
                <img src="/assets/images/PSPL_LOGO.png" alt="PSPL - Prateek Seasworth Pvt Ltd" class="pspl-logo__image" />
            </a>
            <button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <nav id="primary-navigation" class="site-header__nav" aria-label="Primary navigation">
                <a href="/" class="site-header__link<?= $isActive('/') ?>">Home</a>
                <a href="/about" class="site-header__link<?= $isActive('/about') ?>">About Us</a>
                <a href="/services" class="site-header__link<?= $isActive('/services') ?>">Services</a>
                <a href="/property" class="site-header__link<?= $isActive('/property') ?>">Properties</a>
                <a href="#professionals" class="site-header__link">Careers</a>
                <a href="#projects" class="site-header__link">Blogs</a>
            </nav>
        </div>
    </header>
