<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'IT Services, Software Development & Website Design in Tanzania',
    'VigourTech provides software development, website design, IT support, infrastructure setup, cPanel deployment, and digital transformation services for growing businesses in Tanzania and beyond.'
);

render_hero(
    'Technology that feels clear, reliable, and ready for growth',
    'Modern IT services for ambitious businesses.',
    'VigourTech designs business software, supports daily operations, improves infrastructure, and helps teams scale with practical technology decisions.',
    [
        ['href' => '/contact', 'label' => 'Start a Project', 'class' => 'button'],
        ['href' => '/services', 'label' => 'Explore Services', 'class' => 'button-secondary'],
    ],
    [
        ['value' => '24/7', 'label' => 'IT assistance availability'],
        ['value' => '6+', 'label' => 'service delivery areas'],
        ['value' => 'Fast', 'label' => 'turnaround for web builds'],
        ['value' => 'cPanel', 'label' => 'deployment-ready delivery'],
    ]
);
?>
<section class="section download-section">
    <div class="container">
        <div class="download-banner reveal">
            <div class="download-copy">
                <span class="eyebrow">Nearest Technician App</span>
                <h2>Download the Android app for faster technician requests.</h2>
                <p>Install the Nearest Technician APK directly from VigourTech and use it to connect service requests with technical support workflows.</p>
                <?php render_nearest_technician_download_form(); ?>
                <div class="hero-actions download-secondary-actions">
                    <a class="button-secondary" href="/nearest-technician">View App Details</a>
                </div>
            </div>
            <div class="download-device" aria-hidden="true">
                <div class="phone-frame">
                    <div class="phone-speaker"></div>
                    <div class="phone-screen">
                        <span class="app-badge">NT</span>
                        <strong>Nearest Technician</strong>
                        <small>Android APK</small>
                        <div class="signal-lines">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">What We Do</span>
            <h2>Technology services that solve operational problems, not just technical tasks.</h2>
            <p>We work with companies that need dependable execution across software, support, websites, business systems, and IT operations. The result is cleaner workflows, better customer experiences, and less time lost to avoidable friction.</p>
        </div>
        <div class="card-grid">
            <article class="card reveal">
                <div class="card-icon">01</div>
                <h3>Software Development</h3>
                <p>Custom web systems, client portals, dashboards, and business applications built around how your team actually works.</p>
            </article>
            <article class="card reveal reveal-delay">
                <div class="card-icon">02</div>
                <h3>IT Assistance</h3>
                <p>Issue resolution, systems support, user assistance, maintenance plans, and responsive technical guidance when operations need to stay online.</p>
            </article>
            <article class="card reveal">
                <div class="card-icon">03</div>
                <h3>Infrastructure & Security</h3>
                <p>Domain setup, hosting configuration, backup planning, access control, and practical hardening for business-critical tools.</p>
            </article>
        </div>
    </div>
</section>

<section class="accent-band">
    <div class="container">
        <div class="split-grid">
            <div class="reveal">
                <span class="eyebrow">Why VigourTech</span>
                <h2>Clean delivery, direct communication, and systems you can continue running after launch.</h2>
                <p>We avoid unnecessary complexity. Every engagement focuses on business clarity, maintainable implementation, and deployment choices that fit your actual environment, including standard cPanel hosting where appropriate.</p>
            </div>
            <div class="card-grid">
                <div class="card reveal">
                    <h3>Business-first execution</h3>
                    <p>Requirements are translated into working systems with clear priorities and realistic scope.</p>
                </div>
                <div class="card reveal reveal-delay">
                    <h3>Support after delivery</h3>
                    <p>We stay available for improvements, incident response, training, and ongoing upkeep.</p>
                </div>
                <div class="card reveal">
                    <h3>Modern visual presentation</h3>
                    <p>Public-facing websites are designed to look credible, current, and conversion-focused.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Selected Focus Areas</span>
            <h2>Built for the operational needs of modern teams.</h2>
        </div>
        <div class="metrics-grid">
            <div class="metric-strip reveal">
                <strong>Business Websites</strong>
                <span>High-trust sites with speed, clarity, and lead-generation structure.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>Internal Tools</strong>
                <span>Dashboards, data workflows, and admin systems that reduce manual work.</span>
            </div>
            <div class="metric-strip reveal">
                <strong>Support Operations</strong>
                <span>Hands-on technical support for staff, systems, and business infrastructure.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>Deployment Guidance</strong>
                <span>Practical hosting, backup, and release processes suited to SME environments.</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <span class="eyebrow">Our Process</span>
            <h2>From brief to launch without wasted motion.</h2>
            <ul class="list">
                <li>Understand the business model, priorities, and operational pain points.</li>
                <li>Shape a clear solution with an implementation scope that matches the budget.</li>
                <li>Design and build with maintainability, content clarity, and deployment in mind.</li>
                <li>Launch, test, document, and support the system after handover.</li>
            </ul>
        </div>
        <div class="quote-card reveal reveal-delay">
            <span class="eyebrow">Need a starting point?</span>
            <h2>We can help whether you need a public website, custom software, or day-to-day IT support.</h2>
            <p>Some clients start with a company website. Others need support desks, internal admin tools, hosting setup, business email, or system cleanup. The engagement can stay lightweight or expand into a larger delivery roadmap.</p>
            <a class="button" href="/contact">Discuss Your Requirements</a>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
