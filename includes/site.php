<?php

declare(strict_types=1);

$site = [
    'name' => 'VigourTech',
    'domain' => 'https://vigourtech.net',
    'email' => 'support@vigourtech.net',
    'phone' => '+255 752 160 150',
    'tagline' => 'Software development, IT support, website design, infrastructure, and digital operations for growing businesses.',
    'keywords' => 'VigourTech, IT services Tanzania, software development Tanzania, website design Tanzania, IT support, cPanel deployment, business software, digital transformation',
    'downloads' => [
        'nearest_technician_apk' => 'https://nt.vigourtech.net/nearest-technician.apk',
        'nearest_technician_password' => '123456',
    ],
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

function absolute_url(array $site, string $path): string
{
    return $path === '/' ? $site['domain'] : $site['domain'] . $path;
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if ($path === null || $path === '') {
        return '/';
    }

    if (str_ends_with($path, '.php')) {
        $file = basename($path);
        $name = substr($file, 0, -4);

        if ($name === 'index') {
            return '/';
        }

        if (str_starts_with($name, 'sw-')) {
            $name = substr($name, 3);

            return $name === '' ? '/sw' : '/sw/' . $name;
        }

        return '/' . $name;
    }

    return rtrim($path, '/') === '' ? '/' : rtrim($path, '/');
}

function render_header(array $site, string $title, string $description, string $language = 'en', string $robots = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'): void
{
    $path = current_path();
    $canonical = $path === '/' ? $site['domain'] : $site['domain'] . $path;
    $isSwahili = $language === 'sw' || $path === '/sw' || str_starts_with($path, '/sw/');
    $englishPath = '/';
    $swPath = '/sw';

    if ($isSwahili) {
        $englishPath = $path === '/sw' ? '/' : substr($path, 3);
        $englishPath = $englishPath === '' ? '/' : $englishPath;
        $swPath = $path;
    } else {
        $englishPath = $path;
        $swPath = $path === '/' ? '/sw' : '/sw' . $path;
    }

    $absoluteCanonical = absolute_url($site, $path);
    $displayTitle = str_contains($title, $site['name']) ? $title : $title . ' | ' . $site['name'];
    $locale = $isSwahili ? 'sw_TZ' : 'en_US';
    $nav = $isSwahili ? [
        '/sw' => 'Mwanzo',
        '/sw/about' => 'Kuhusu',
        '/sw/services' => 'Huduma',
        '/sw/solutions' => 'Suluhisho',
        '/sw/projects' => 'Miradi',
        '/sw/faq' => 'Maswali',
        '/sw/contact' => 'Mawasiliano',
    ] : $site['nav'];
    $downloadPath = $isSwahili ? '/sw/nearest-technician' : '/nearest-technician';
    $contactPath = $isSwahili ? '/sw/contact' : '/contact';
    ?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($isSwahili ? 'sw' : 'en') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($displayTitle) ?></title>
    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($site['keywords']) ?>">
    <meta name="robots" content="<?= htmlspecialchars($robots) ?>">
    <meta name="author" content="<?= htmlspecialchars($site['name']) ?>">
    <meta name="theme-color" content="#132238">
    <link rel="canonical" href="<?= htmlspecialchars($canonical) ?>">
    <link rel="alternate" hreflang="en" href="<?= htmlspecialchars(absolute_url($site, $englishPath)) ?>">
    <link rel="alternate" hreflang="sw" href="<?= htmlspecialchars(absolute_url($site, $swPath)) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars(absolute_url($site, $englishPath)) ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($site['name']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="<?= htmlspecialchars($locale) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($displayTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($absoluteCanonical) ?>">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= htmlspecialchars($displayTitle) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/site.css">
    <script type="application/ld+json">
<?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        '@id' => $site['domain'] . '/#organization',
        'name' => $site['name'],
        'url' => $site['domain'],
        'email' => $site['email'],
        'telephone' => $site['phone'],
        'description' => $site['tagline'],
        'areaServed' => ['Tanzania', 'East Africa', 'Remote'],
        'knowsAbout' => [
            'Software development',
            'Website design and development',
            'IT support',
            'Hosting and cPanel deployment',
            'Infrastructure and security',
            'Digital transformation',
        ],
        'sameAs' => [],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
    <script type="application/ld+json">
<?= json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        '@id' => $site['domain'] . '/#website',
        'name' => $site['name'],
        'url' => $site['domain'],
        'publisher' => [
            '@id' => $site['domain'] . '/#organization',
        ],
        'inLanguage' => $isSwahili ? 'sw' : 'en',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="/">
                <span class="brand-mark">VT</span>
                <span class="brand-copy">
                    <strong><?= htmlspecialchars($site['name']) ?></strong>
                    <small><?= htmlspecialchars($isSwahili ? 'Huduma za IT za Kuaminika' : 'Reliable IT Services') ?></small>
                </span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
                <span></span>
                <span></span>
            </button>
            <nav id="site-nav" class="site-nav">
                <?php foreach ($nav as $href => $label): ?>
                    <a href="<?= htmlspecialchars($href) ?>"<?= $path === rtrim($href, '/') || ($href === '/' && $path === '/') ? ' class="active"' : '' ?>><?= htmlspecialchars($label) ?></a>
                <?php endforeach; ?>
                <span class="language-switch" aria-label="Language">
                    <a href="<?= htmlspecialchars($englishPath) ?>"<?= !$isSwahili ? ' class="active"' : '' ?>>EN</a>
                    <a href="<?= htmlspecialchars($swPath) ?>"<?= $isSwahili ? ' class="active"' : '' ?>>SW</a>
                </span>
                <a class="button button-sm button-nav-download<?= $path === $downloadPath ? ' active' : '' ?>" href="<?= htmlspecialchars($downloadPath) ?>"><?= htmlspecialchars($isSwahili ? 'Pakua App' : 'Download App') ?></a>
                <a class="button button-sm" href="<?= htmlspecialchars($contactPath) ?>"><?= htmlspecialchars($isSwahili ? 'Omba Ushauri' : 'Request Consultation') ?></a>
            </nav>
        </div>
    </header>
    <main>
<?php
}

function render_nearest_technician_download_form(string $language = 'en'): void
{
    $isSwahili = $language === 'sw';
    $status = $_GET['download'] ?? '';
    $returnTo = current_path();
    ?>
    <form id="nearest-technician-download" class="download-form" method="post" action="/download-nearest-technician">
        <label>
            <span><?= htmlspecialchars($isSwahili ? 'Password ya kupakua' : 'Download password') ?></span>
            <input
                type="password"
                name="download_password"
                inputmode="numeric"
                autocomplete="off"
                required
                placeholder="<?= htmlspecialchars($isSwahili ? 'Weka password' : 'Enter password') ?>"
            >
        </label>
        <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">
        <button class="button button-download" type="submit"><?= htmlspecialchars($isSwahili ? 'Pakua APK' : 'Download APK') ?></button>
        <?php if ($status === 'invalid'): ?>
            <p class="download-feedback" role="alert"><?= htmlspecialchars($isSwahili ? 'Password si sahihi. APK haijapakuliwa.' : 'Incorrect password. The APK was not downloaded.') ?></p>
        <?php endif; ?>
    </form>
<?php
}

function render_nearest_technician_cta(string $language = 'en'): void
{
    $isSwahili = $language === 'sw';
    ?>
    <section class="section app-cta-section">
        <div class="container">
            <div class="app-cta-card reveal">
                <div class="app-cta-copy">
                    <span class="eyebrow"><?= htmlspecialchars($isSwahili ? 'Nearest Technician App' : 'Nearest Technician App') ?></span>
                    <h2><?= htmlspecialchars($isSwahili ? 'Pakua app ya technician bila kuondoka kwenye ukurasa huu.' : 'Download the technician app without leaving this page.') ?></h2>
                    <p><?= htmlspecialchars($isSwahili ? 'Weka password ya kupakua ili kupata APK rasmi ya Android kwa maombi ya huduma na mitiririko ya msaada wa kiufundi.' : 'Enter the download password to get the official Android APK for service requests and support workflows.') ?></p>
                    <?php render_nearest_technician_download_form($language); ?>
                </div>
                <div class="app-cta-points" aria-label="<?= htmlspecialchars($isSwahili ? 'Faida za app' : 'App benefits') ?>">
                    <span><?= htmlspecialchars($isSwahili ? 'Android APK' : 'Android APK') ?></span>
                    <span><?= htmlspecialchars($isSwahili ? 'Inalindwa kwa password' : 'Password-gated') ?></span>
                    <span><?= htmlspecialchars($isSwahili ? 'Msaada wa huduma' : 'Service support') ?></span>
                </div>
            </div>
        </div>
    </section>
<?php
}

function sanitize_download_return_path(string $returnTo): string
{
    $path = parse_url($returnTo, PHP_URL_PATH);
    if (!is_string($path) || $path === '' || !str_starts_with($path, '/') || str_starts_with($path, '//')) {
        return '/nearest-technician';
    }

    $path = rtrim($path, '/') === '' ? '/' : rtrim($path, '/');
    $allowedPaths = [
        '/',
        '/sw',
        '/services',
        '/sw/services',
        '/projects',
        '/sw/projects',
        '/nearest-technician',
        '/sw/nearest-technician',
    ];

    return in_array($path, $allowedPaths, true) ? $path : '/nearest-technician';
}

function redirect_to_download_return_path(string $returnTo, string $status): void
{
    $path = sanitize_download_return_path($returnTo);
    header('Location: ' . $path . '?download=' . rawurlencode($status) . '#nearest-technician-download', true, 303);
    exit;
}

function render_footer(array $site): void
{
    $path = current_path();
    $isSwahili = $path === '/sw' || str_starts_with($path, '/sw/');
    ?>
    </main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <a class="brand brand-footer" href="/">
                    <span class="brand-mark">VT</span>
                    <span class="brand-copy">
                        <strong><?= htmlspecialchars($site['name']) ?></strong>
                        <small><?= htmlspecialchars($isSwahili ? 'Teknolojia ya Kisasa ya Biashara' : 'Modern Business Technology') ?></small>
                    </span>
                </a>
                <p><?= htmlspecialchars($isSwahili ? 'Uundaji wa programu, msaada wa IT, miundombinu, na mifumo ya kidijitali inayosaidia biashara kufanya kazi kwa uhakika.' : $site['tagline']) ?></p>
            </div>
            <div>
                <h3><?= htmlspecialchars($isSwahili ? 'Kurasa' : 'Pages') ?></h3>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/about' : '/about') ?>"><?= htmlspecialchars($isSwahili ? 'Kuhusu' : 'About') ?></a>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/services' : '/services') ?>"><?= htmlspecialchars($isSwahili ? 'Huduma' : 'Services') ?></a>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/projects' : '/projects') ?>"><?= htmlspecialchars($isSwahili ? 'Miradi' : 'Projects') ?></a>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/nearest-technician' : '/nearest-technician') ?>"><?= htmlspecialchars($isSwahili ? 'Pakua App' : 'Download App') ?></a>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/contact' : '/contact') ?>"><?= htmlspecialchars($isSwahili ? 'Mawasiliano' : 'Contact') ?></a>
            </div>
            <div>
                <h3><?= htmlspecialchars($isSwahili ? 'Sheria' : 'Legal') ?></h3>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/privacy' : '/privacy') ?>"><?= htmlspecialchars($isSwahili ? 'Sera ya Faragha' : 'Privacy Policy') ?></a>
                <a href="<?= htmlspecialchars($isSwahili ? '/sw/terms' : '/terms') ?>"><?= htmlspecialchars($isSwahili ? 'Masharti ya Huduma' : 'Terms of Service') ?></a>
            </div>
            <div>
                <h3><?= htmlspecialchars($isSwahili ? 'Mawasiliano' : 'Contact') ?></h3>
                <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a>
                <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>
                <span><?= htmlspecialchars($isSwahili ? 'Tunasaidia biashara kupitia programu, msaada wa kiufundi, na utaalamu wa miundombinu.' : 'Serving businesses with software, support, and infrastructure expertise.') ?></span>
            </div>
        </div>
        <div class="container footer-base">
            <span>&copy; <span id="year"><?= date('Y') ?></span> <?= htmlspecialchars($site['name']) ?>. <?= htmlspecialchars($isSwahili ? 'Haki zote zimehifadhiwa.' : 'All rights reserved.') ?></span>
        </div>
    </footer>
</div>
<script src="/assets/js/site.js"></script>
</body>
</html>
<?php
}

function render_hero(string $eyebrow, string $title, string $body, array $actions, array $stats, string $panelKicker = 'Core Focus', string $panelTitle = 'Elegant digital systems with dependable support behind them.'): void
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
                    <span class="panel-kicker"><?= htmlspecialchars($panelKicker) ?></span>
                    <h2><?= htmlspecialchars($panelTitle) ?></h2>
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
