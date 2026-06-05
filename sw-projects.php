<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Mifano ya Miradi ya Tovuti, Software na IT',
    'Tazama aina za miradi ambayo VigourTech inaweza kutekeleza kwenye tovuti, mifumo ya ndani, support, na digital operations.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Miradi</span>
        <h1>Aina za miradi tunayoweza kutekeleza.</h1>
        <p class="page-intro">Ukurasa huu unaonyesha aina za kazi ambazo VigourTech inaweza kushughulikia, kuanzia tovuti za wateja hadi internal tools na maboresho ya support.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">Tovuti ya Kampuni</span>
                    <h3>Uzinduzi wa tovuti ya huduma za kitaalamu</h3>
                    <p>Tovuti ya kisasa yenye kurasa za huduma, contact capture, ujumbe mzuri, mobile responsiveness, na cPanel deployment ya haraka.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Mfumo wa Biashara</span>
                    <h3>Dashboard ya workflow za ndani</h3>
                    <p>Portal ya admin kwa kufuatilia operations, tasks, customer activity, na status reporting kwenye interface moja.</p>
                </div>
            </article>
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">IT Support</span>
                    <h3>Support na cleanup engagement</h3>
                    <p>Performance reviews, account cleanup, backup setup, hosting fixes, na utatuzi wa matatizo ya kiufundi kwa timu zilizo chini ya presha.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Digital Operations</span>
                    <h3>Usanidi wa zana nyingi za biashara</h3>
                    <p>Business email, domain routing, web hosting, content setup, na digitization ya michakato ya msingi kwa kampuni zinazokua.</p>
                </div>
            </article>
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">Web Platform</span>
                    <h3>Booking au enquiry flow</h3>
                    <p>Lead capture, request forms, appointment handling, na customer journeys zenye call-to-action zilizo wazi.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Ushirikiano Endelevu</span>
                    <h3>Mpango wa support wa muda mrefu</h3>
                    <p>Updates, maintenance, troubleshooting, advisory support, na maboresho ya hatua kwa hatua kadri muda unavyoenda.</p>
                </div>
            </article>
        </div>
    </div>
</section>
<?php
render_nearest_technician_cta('sw');
render_footer($site);
?>
