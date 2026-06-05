<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Software Development, Website Design & IT Support Services',
    'Explore VigourTech services including custom software development, website design, IT assistance, cPanel hosting support, infrastructure security, and technology consulting.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Services</span>
        <h1>End-to-end IT services for business operations and growth.</h1>
        <p class="page-intro">We provide practical technical services for companies that need dependable delivery across software, websites, support, infrastructure, and digital improvement.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card-grid">
            <article class="card reveal">
                <h3>Custom Software Development</h3>
                <p>Business portals, workflow tools, internal dashboards, booking systems, and custom web applications tailored to operational needs.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Website Design & Development</h3>
                <p>Corporate websites, landing pages, product sites, and service pages built to look credible, load quickly, and convert leads.</p>
            </article>
            <article class="card reveal">
                <h3>IT Assistance & Helpdesk Support</h3>
                <p>User support, troubleshooting, maintenance, software setup, performance reviews, and incident response.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Hosting & Deployment Support</h3>
                <p>cPanel deployment, domain configuration, DNS updates, backups, SSL setup, and release guidance for shared hosting environments.</p>
            </article>
            <article class="card reveal">
                <h3>Infrastructure & Security</h3>
                <p>Access management, hardening advice, backup routines, environment configuration, and practical risk reduction.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Technology Consulting</h3>
                <p>Requirements shaping, vendor evaluation, modernization planning, and structured advice for digital initiatives.</p>
            </article>
        </div>
    </div>
</section>
<?php
render_nearest_technician_cta();
render_footer($site);
?>
