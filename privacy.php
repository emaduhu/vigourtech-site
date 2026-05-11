<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Privacy Policy for Website, Apps and Software Services',
    'Read the VigourTech privacy policy for websites, mobile apps, software platforms, and client enquiries.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Privacy Policy</span>
        <h1>How VigourTech handles personal information.</h1>
        <p class="page-intro">This policy explains how VigourTech collects, uses, stores, and protects information across our website, apps, software platforms, support channels, and client services.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Information we collect</h2>
            <p>We may collect contact details, account details, company information, billing or project information, messages you send to us, and technical information such as device type, browser, IP address, logs, and usage activity.</p>
            <p>For apps and software platforms, we may also process profile information, preferences, uploaded content, support requests, diagnostics, and service activity needed to operate the product.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>How we use information</h2>
            <p>We use information to respond to enquiries, provide services, operate apps and platforms, deliver support, secure our systems, improve performance, manage projects, meet legal obligations, and communicate about relevant service matters.</p>
            <p>We do not sell personal information. We only share it with service providers, hosting partners, payment processors, analytics tools, legal advisers, or authorities when necessary and appropriate.</p>
        </div>
        <div class="story-card reveal">
            <h2>Apps and product data</h2>
            <p>When VigourTech provides or manages an app for a client, data handling may also be governed by the client agreement, app-specific notices, store listing disclosures, or product settings.</p>
            <p>Users should not submit sensitive personal data unless the app or service specifically requests it and provides an appropriate reason for collecting it.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Security and retention</h2>
            <p>We use reasonable administrative, technical, and organizational safeguards to protect information against unauthorized access, misuse, loss, and alteration.</p>
            <p>We retain information only as long as reasonably needed for service delivery, support, records, legal compliance, dispute resolution, and legitimate business purposes.</p>
        </div>
        <div class="story-card reveal">
            <h2>Your choices</h2>
            <p>You may request access, correction, deletion, restriction, or export of your personal information where applicable law allows. You may also opt out of non-essential communications.</p>
            <p>Some information may need to be retained where required for security, legal, accounting, contract, or service continuity reasons.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Contact us</h2>
            <p>For privacy questions, data requests, or app privacy support, contact VigourTech at <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a> or <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>.</p>
            <p>We may update this policy as our services, apps, legal requirements, or operational practices change.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
