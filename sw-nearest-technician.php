<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Pakua Nearest Technician Android APK',
    'Pakua Nearest Technician Android APK kutoka VigourTech kwa maombi ya technician na mtiririko wa msaada wa kiufundi.',
    'sw'
);
?>
<section class="page-hero download-page-hero">
    <div class="container download-page-grid">
        <div class="download-page-copy reveal">
            <span class="eyebrow">Upakuaji Rasmi wa Android</span>
            <h1>Nearest Technician APK.</h1>
            <p class="page-intro">Tumia link rasmi ya VigourTech kusakinisha Nearest Technician kwenye kifaa cha Android na kuendesha maombi ya huduma kwa mtiririko wa haraka zaidi.</p>
            <?php render_nearest_technician_download_form('sw'); ?>
            <div class="hero-actions download-secondary-actions">
                <a class="button-secondary" href="/sw/contact">Unahitaji Msaada?</a>
            </div>
            <div class="download-pills" aria-label="Download highlights">
                <span>Android APK</span>
                <span>Link Rasmi ya VigourTech</span>
                <span>Sakinisha Moja kwa Moja</span>
            </div>
        </div>
        <div class="download-showcase reveal reveal-delay" aria-hidden="true">
            <div class="download-orbit">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="phone-frame phone-frame-large">
                <div class="phone-speaker"></div>
                <div class="phone-screen">
                    <span class="app-badge">NT</span>
                    <strong>Nearest Technician</strong>
                    <small>Msaada wa maombi ya huduma</small>
                    <div class="request-preview">
                        <span>Ombi limepokelewa</span>
                        <strong>Kutafuta technician</strong>
                    </div>
                    <div class="signal-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <span class="eyebrow">Hatua za Kusakinisha</span>
            <h2>Namna ya kusakinisha APK kwa usalama.</h2>
            <ul class="list">
                <li>Bonyeza Pakua APK kwenye kifaa cha Android unachotaka kusakinisha app.</li>
                <li>Fungua file ya APK iliyopakuliwa kupitia browser au file manager.</li>
                <li>Android ikiomba ruhusa, ruhusu installation kutoka kwenye app uliyoitumia kupakua tu.</li>
                <li>Fungua Nearest Technician baada ya installation na endelea na mtiririko wa maombi ya huduma.</li>
            </ul>
        </div>
        <div class="quote-card reveal reveal-delay">
            <span class="eyebrow">Tahadhari ya Usalama</span>
            <h2>Sakinisha kupitia link rasmi ya VigourTech pekee.</h2>
            <p>Direct APK installation inaweza kusaidia, lakini chanzo ni muhimu. Tumia button yenye password kwenye ukurasa huu badala ya nakala kutoka sehemu nyingine au shared links.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
