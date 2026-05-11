<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Terms of Service for Website, Apps and Software Services',
    'Read the VigourTech terms for websites, apps, platforms, software services, and client engagements.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Terms of Service</span>
        <h1>Terms for using VigourTech services.</h1>
        <p class="page-intro">These terms apply to use of the VigourTech website, apps, software platforms, support channels, and general digital services unless a separate written agreement states otherwise.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Acceptance and eligibility</h2>
            <p>By accessing our website, using an app, submitting a form, requesting support, or using a VigourTech platform, you agree to these terms and any applicable project, app, or product-specific terms.</p>
            <p>You must provide accurate information, keep account credentials secure, and use our services only for lawful business or personal purposes.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Apps and platforms</h2>
            <p>Apps and software platforms may require accounts, network access, compatible devices, third-party services, updates, permissions, or store-provider terms. Some features may change as products improve or external dependencies evolve.</p>
            <p>You may not misuse, reverse engineer, disrupt, overload, copy, resell, or access any app, platform, system, or data in an unauthorized way.</p>
        </div>
        <div class="story-card reveal">
            <h2>Client projects</h2>
            <p>Project scope, pricing, timelines, deliverables, acceptance, support, intellectual property, hosting, maintenance, and warranties are governed by separate proposals, statements of work, invoices, or signed agreements.</p>
            <p>Unless otherwise agreed in writing, estimates are not final commitments until scope, dependencies, approvals, and commercial terms are confirmed.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Content and ownership</h2>
            <p>Website content, branding, code, designs, documentation, and service materials are owned by VigourTech or our licensors unless a client agreement transfers specific rights.</p>
            <p>You retain ownership of content you provide to us, but you grant VigourTech the rights needed to host, process, support, troubleshoot, and deliver the requested service.</p>
        </div>
        <div class="story-card reveal">
            <h2>Availability and risk</h2>
            <p>We work to provide reliable services, but websites, apps, hosting, networks, APIs, payment systems, and third-party platforms may experience downtime, interruptions, errors, or security events.</p>
            <p>Services are provided with reasonable skill and care, but no website, app, or digital system can be guaranteed to be uninterrupted, error-free, or suitable for every use case.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Payments and suspension</h2>
            <p>Where fees apply, payment terms are defined in the relevant invoice, proposal, contract, or subscription arrangement. Late or failed payments may result in delayed delivery, suspension, or termination of services.</p>
            <p>You are responsible for reviewing invoices, subscription details, hosting renewals, app-store charges, and third-party service costs connected to your project or account.</p>
        </div>
        <div class="story-card reveal">
            <h2>Limitation of liability</h2>
            <p>To the maximum extent allowed by law, VigourTech is not liable for indirect, incidental, special, consequential, punitive, or loss-of-profit damages arising from use of the website, apps, platforms, or services.</p>
            <p>Nothing in these terms limits liability that cannot legally be limited.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Contact and updates</h2>
            <p>Questions about these terms can be sent to <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a> or raised by phone at <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>.</p>
            <p>We may update these terms as our website, apps, platforms, services, or legal requirements change. Continued use after updates means you accept the revised terms.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
