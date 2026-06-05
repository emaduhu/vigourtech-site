<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Website, Software and IT Support Project Examples',
    'View representative VigourTech project categories across business websites, internal software systems, IT support improvements, and digital operations.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Projects</span>
        <h1>Representative project types we can deliver.</h1>
        <p class="page-intro">This page presents the kinds of work VigourTech is positioned to take on, from customer-facing websites to internal operations tools and managed support improvements.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">Corporate Website</span>
                    <h3>Professional service website launch</h3>
                    <p>Modern company website with service pages, contact capture, strong messaging, mobile responsiveness, and fast cPanel deployment.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Business System</span>
                    <h3>Internal workflow dashboard</h3>
                    <p>Admin-facing portal for tracking operations, tasks, customer activity, and status reporting in one structured interface.</p>
                </div>
            </article>
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">IT Support</span>
                    <h3>Support and cleanup engagement</h3>
                    <p>Performance reviews, account cleanup, backup setup, hosting fixes, and technical issue resolution for teams under pressure.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Digital Operations</span>
                    <h3>Multi-tool business setup</h3>
                    <p>Business email, domain routing, web hosting, content setup, and basic process digitization for growing firms.</p>
                </div>
            </article>
            <article class="card project-card reveal">
                <div>
                    <span class="project-tag">Web Platform</span>
                    <h3>Service booking or enquiry flow</h3>
                    <p>Lead capture, request forms, appointment handling, and clear call-to-action journeys for service-based organizations.</p>
                </div>
            </article>
            <article class="card project-card reveal reveal-delay">
                <div>
                    <span class="project-tag">Ongoing Partnership</span>
                    <h3>Retained support arrangement</h3>
                    <p>Regular updates, maintenance, troubleshooting, advisory support, and staged improvements over time.</p>
                </div>
            </article>
        </div>
    </div>
</section>
<?php
render_nearest_technician_cta();
render_footer($site);
?>
