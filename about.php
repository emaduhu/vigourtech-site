<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'About VigourTech IT Services and Software Company',
    'Learn about VigourTech, an IT services, software development, website design, and infrastructure support company focused on practical delivery and dependable support.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">About Us</span>
        <h1>Practical technology, delivered with discipline.</h1>
        <p class="page-intro">VigourTech supports businesses with software development, IT assistance, infrastructure setup, and modern digital execution. We focus on clarity, speed, and dependable outcomes rather than inflated process.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="reveal">
            <h2>What we stand for</h2>
            <p>Businesses do not benefit from complicated systems they cannot maintain. Our work aims to create technology that is straightforward to use, aligned with operations, and realistic to host and support.</p>
            <ul class="list">
                <li>Clean implementations with business value attached to every major feature.</li>
                <li>Fast communication and transparent scope management.</li>
                <li>Supportable architecture that fits your hosting and operational maturity.</li>
            </ul>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>How we work</h2>
            <p>We begin by understanding the practical need, then match it with the right level of design, development, and IT support. That may mean a fast brochure website, a custom internal portal, or a longer-term service relationship for infrastructure and assistance.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Core Values</span>
            <h2>The standards behind our delivery.</h2>
        </div>
        <div class="card-grid">
            <article class="card reveal">
                <h3>Clarity</h3>
                <p>We make decisions easy to evaluate through direct communication, plain-language guidance, and deliberate planning.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Reliability</h3>
                <p>Systems should be stable, content should be accurate, and support should be responsive when businesses depend on it.</p>
            </article>
            <article class="card reveal">
                <h3>Elegance</h3>
                <p>Modern digital work should feel polished without becoming unnecessarily complex or difficult to manage.</p>
            </article>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
