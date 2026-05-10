<?php

declare(strict_types=1);

$site = [
    'name' => 'VigourTech',
    'domain' => 'https://vigourtech.net',
    'email' => 'support@vigourtech.net',
    'phone' => '+255 752 160 150',
    'tagline' => 'Software development, IT support, infrastructure, and digital operations that keep businesses moving.',
    'nav' => [
        '/' => 'Home',
        '/about' => 'About',
        '/services' => 'Services',
        '/solutions' => 'Solutions',
        '/projects' => 'Projects',
        '/faq' => 'FAQ',
        '/contact' => 'Contact',
    ],
];

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path === null || $path === '') {
        return '/';
    }

    return rtrim($path, '/') === '' ? '/' : rtrim($path, '/');
}

function render_header(array $site, string $title, string $description): void
{
    $path = current_path();
    $canonical = $path === '/' ? $site['domain'] : $site['domain'] . $path;
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?> | <?= htmlspecialchars($site['name']) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/site.css">
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/">
                <span class="brand-mark">VT</span>
                <span class="brand-copy">
                    <strong><?= htmlspecialchars($site['name']) ?></strong>
                    <small>Reliable IT Services</small>
                </span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span></span>
                <span></span>
            </button>
            <nav id="site-nav" class="site-nav">
                <?php foreach ($site['nav'] as $href => $label): ?>
                    <a href="<?= htmlspecialchars($href) ?>"<?= $path === rtrim($href, '/') || ($href === '/' && $path === '/') ? ' class="active"' : '' ?>><?= htmlspecialchars($label) ?></a>
                <?php endforeach; ?>
                <a class="button button-sm" href="/contact">Request Consultation</a>
            </nav>
        </div>
    </header>
    <main>
<?php
}

function render_footer(array $site): void
{
    ?>
    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="brand brand-footer" href="/">
                    <span class="brand-mark">VT</span>
                    <span class="brand-copy">
                        <strong><?= htmlspecialchars($site['name']) ?></strong>
                        <small>Modern Business Technology</small>
                    </span>
                </a>
                <p><?= htmlspecialchars($site['tagline']) ?></p>
            </div>
            <div>
                <h3>Pages</h3>
                <a href="/about">About</a>
                <a href="/services">Services</a>
                <a href="/projects">Projects</a>
                <a href="/contact">Contact</a>
            </div>
            <div>
                <h3>Legal</h3>
                <a href="/privacy">Privacy Policy</a>
                <a href="/terms">Terms of Service</a>
            </div>
            <div>
                <h3>Contact</h3>
                <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>
                <span>Serving businesses with software, support, and infrastructure expertise.</span>
            </div>
        </div>
        <div class="container footer-base">
            <span>&copy; <span id="year"><?= date('Y') ?></span> <?= htmlspecialchars($site['name']) ?>. All rights reserved.</span>
        </div>
    </footer>
</div>
<script src="/assets/js/site.js"></script>
</body>
</html>
<?php
}

function render_hero(string $eyebrow, string $title, string $body, array $actions, array $stats): void
{
    ?>
    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-copy reveal">
                <span class="eyebrow"><?= htmlspecialchars($eyebrow) ?></span>
                <h1><?= htmlspecialchars($title) ?></h1>
                <p class="hero-text"><?= htmlspecialchars($body) ?></p>
                <div class="hero-actions">
                    <?php foreach ($actions as $action): ?>
                        <a class="<?= htmlspecialchars($action['class']) ?>" href="<?= htmlspecialchars($action['href']) ?>"><?= htmlspecialchars($action['label']) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="hero-panel reveal reveal-delay">
                <div class="panel-card">
                    <span class="panel-kicker">Core Focus</span>
                    <h2>Elegant digital systems with dependable support behind them.</h2>
                    <div class="stat-grid">
                        <?php foreach ($stats as $stat): ?>
                            <div class="stat-card">
                                <strong><?= htmlspecialchars($stat['value']) ?></strong>
                                <span><?= htmlspecialchars($stat['label']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
}
