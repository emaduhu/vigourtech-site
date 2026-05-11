<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'IT Services, Website and Software Development FAQ',
    'Frequently asked questions about VigourTech software development, website design, IT support, cPanel deployment, and project engagement.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">FAQ</span>
        <h1>Common questions about our services and delivery.</h1>
        <p class="page-intro">These answers cover the most typical questions businesses ask before starting a website, software, or IT support engagement with VigourTech.</p>
    </div>
</section>

<section class="section">
    <div class="container faq-grid">
        <article class="faq-item reveal">
            <h3>Do you only build websites?</h3>
            <p>No. We also provide software development, IT assistance, deployment guidance, infrastructure support, and technical consulting.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Can this be hosted on cPanel?</h3>
            <p>Yes. This site package is designed for cPanel deployment, and we can also advise on more advanced hosting when needed.</p>
        </article>
        <article class="faq-item reveal">
            <h3>Do you offer ongoing support?</h3>
            <p>Yes. We can continue with maintenance, content updates, technical support, monitoring, and iterative improvements after launch.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Can you modernize an existing system?</h3>
            <p>Yes, if the current platform is worth improving. We can review it first, then recommend cleanup, redesign, or replacement.</p>
        </article>
        <article class="faq-item reveal">
            <h3>How do projects start?</h3>
            <p>Usually with a short consultation to understand the business goals, required features, timeline, budget, and existing systems.</p>
        </article>
        <article class="faq-item reveal reveal-delay">
            <h3>Can you support internal business tools?</h3>
            <p>Yes. We can build or maintain dashboards, workflow tools, admin portals, and other internal web applications.</p>
        </article>
    </div>
</section>
<?php render_footer($site); ?>
