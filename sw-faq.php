<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Maswali Kuhusu IT Services, Tovuti na Software',
    'Maswali ya kawaida kuhusu huduma za VigourTech, support, deployment, na namna tunavyoanza miradi.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Maswali</span>
        <h1>Maswali ya kawaida kuhusu huduma na utekelezaji wetu.</h1>
        <p class="page-intro">Majibu haya yanashughulikia maswali ambayo biashara huuliza kabla ya kuanza kazi ya tovuti, software, au IT support na VigourTech.</p>
    </div>
</section>

<section class="section">
    <div class="container faq-grid">
        <article class="faq-item reveal">
            <h3>Je, mnajenga tovuti pekee?</h3>
            <p>Hapana. Tunatoa pia software development, IT assistance, deployment guidance, infrastructure support, na technical consulting.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Je, tovuti inaweza kuhostiwa kwenye cPanel?</h3>
            <p>Ndiyo. Site package hii imeandaliwa kwa cPanel deployment, na tunaweza pia kushauri hosting ya juu zaidi inapohitajika.</p>
        </article>
        <article class="faq-item reveal">
            <h3>Je, mnatoa support endelevu?</h3>
            <p>Ndiyo. Tunaweza kuendelea na maintenance, content updates, technical support, monitoring, na maboresho baada ya launch.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Je, mnaweza kuboresha mfumo uliopo?</h3>
            <p>Ndiyo, kama platform iliyopo ina thamani ya kuboreshwa. Tunaweza kuikagua kwanza, kisha kupendekeza cleanup, redesign, au replacement.</p>
        </article>
        <article class="faq-item reveal">
            <h3>Miradi huanzaje?</h3>
            <p>Mara nyingi huanza na consultation fupi kuelewa malengo ya biashara, features, muda, bajeti, na mifumo iliyopo.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Je, mnaweza kusaidia internal business tools?</h3>
            <p>Ndiyo. Tunaweza kujenga au kutunza dashboards, workflow tools, admin portals, na internal web applications nyingine.</p>
        </article>
    </div>
</section>
<?php render_footer($site); ?>
