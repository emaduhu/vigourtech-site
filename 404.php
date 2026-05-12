<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

http_response_code(404);

$path = current_path();
$isSwahili = $path === '/sw' || str_starts_with($path, '/sw/');

render_header(
    $site,
    $isSwahili ? 'Ukurasa Haupatikani' : 'Page Not Available',
    $isSwahili
        ? 'Ukurasa uliouomba haupo au umehamishwa.'
        : 'The page you requested is not available or may have moved.',
    $isSwahili ? 'sw' : 'en',
    'noindex, follow'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow"><?= htmlspecialchars($isSwahili ? 'Haipatikani' : 'Not Available') ?></span>
        <h1><?= htmlspecialchars($isSwahili ? 'Ukurasa huu haupatikani.' : 'This page is not available.') ?></h1>
        <p class="page-intro"><?= htmlspecialchars($isSwahili ? 'Kiungo kinaweza kuwa kimebadilika, kimeondolewa, au kimeandikwa vibaya. Tumia navigation kurudi kwenye huduma zetu.' : 'The link may have changed, been removed, or been typed incorrectly. Use the navigation to return to the site.') ?></p>
        <div class="hero-actions">
            <a class="button" href="<?= htmlspecialchars($isSwahili ? '/sw' : '/') ?>"><?= htmlspecialchars($isSwahili ? 'Rudi Mwanzo' : 'Go Home') ?></a>
            <a class="button-secondary" href="<?= htmlspecialchars($isSwahili ? '/sw/contact' : '/contact') ?>"><?= htmlspecialchars($isSwahili ? 'Wasiliana Nasi' : 'Contact Us') ?></a>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
