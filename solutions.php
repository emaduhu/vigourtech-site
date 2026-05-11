<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Software, Website and IT Support Delivery Solutions',
    'See how VigourTech structures software, website, infrastructure, deployment, and ongoing IT support work across discovery, design, build, launch, and support.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Solutions</span>
        <h1>Structured delivery for software, websites, and business IT.</h1>
        <p class="page-intro">We package technical work into clear phases so businesses understand what is being built, how it will be launched, and how support continues afterward.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="metrics-grid">
            <div class="metric-strip reveal">
                <strong>1. Discovery</strong>
                <span>Define objectives, users, constraints, and current process issues.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>2. Solution Design</strong>
                <span>Map the site structure, workflow, integrations, and deployment path.</span>
            </div>
            <div class="metric-strip reveal">
                <strong>3. Build & Test</strong>
                <span>Implement with a focus on responsiveness, clarity, and maintainability.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>4. Launch & Support</strong>
                <span>Deploy, monitor, refine, and keep the system dependable after release.</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Ideal for growing organizations</h2>
            <p>VigourTech works well for businesses that need sharper public presentation, internal process support, or more dependable day-to-day technical operations.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Flexible engagement models</h2>
            <p>Projects can be delivered as one-off builds, staged improvements, or recurring support arrangements depending on business needs and budget.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
