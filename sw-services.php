<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Huduma za Software, Tovuti na IT Support',
    'Tazama huduma za VigourTech ikiwemo software development, utengenezaji wa tovuti, IT support, hosting, cPanel deployment, na ushauri wa teknolojia.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Huduma</span>
        <h1>Huduma kamili za IT kwa uendeshaji na ukuaji wa biashara.</h1>
        <p class="page-intro">Tunatoa huduma za kiufundi kwa kampuni zinazohitaji utekelezaji wa kuaminika kwenye programu, tovuti, support, miundombinu, na maboresho ya kidijitali.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <article class="card reveal">
                <h3>Uundaji wa Custom Software</h3>
                <p>Business portals, workflow tools, dashboards, booking systems, na web applications zinazolingana na mahitaji ya uendeshaji.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Usanifu na Uundaji wa Tovuti</h3>
                <p>Tovuti za kampuni, landing pages, product sites, na service pages zinazojenga uaminifu, kupakia haraka, na kuleta leads.</p>
            </article>
            <article class="card reveal">
                <h3>Msaada wa IT na Helpdesk</h3>
                <p>Msaada kwa watumiaji, troubleshooting, maintenance, software setup, performance reviews, na incident response.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Hosting na Deployment Support</h3>
                <p>cPanel deployment, domain configuration, DNS updates, backups, SSL setup, na release guidance kwa shared hosting.</p>
            </article>
            <article class="card reveal">
                <h3>Miundombinu na Usalama</h3>
                <p>Access management, ushauri wa hardening, backup routines, environment configuration, na kupunguza risk kwa vitendo.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Ushauri wa Teknolojia</h3>
                <p>Kupanga requirements, kutathmini vendors, modernization planning, na ushauri uliopangwa kwa miradi ya kidijitali.</p>
            </article>
        </div>
    </div>
</section>
<?php
render_nearest_technician_cta('sw');
render_footer($site);
?>
