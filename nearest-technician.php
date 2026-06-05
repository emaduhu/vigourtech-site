<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Download Nearest Technician Android APK',
    'Download the Nearest Technician Android APK from VigourTech for technician service requests and technical support workflows.'
);
?>
<section class="page-hero download-page-hero">
    <div class="container download-page-grid">
        <div class="download-page-copy reveal">
            <span class="eyebrow">Official Android Download</span>
            <h1>Nearest Technician APK.</h1>
            <p class="page-intro">Use the official VigourTech download link to install Nearest Technician on an Android device and move service requests into a faster support workflow.</p>
            <?php render_nearest_technician_download_form(); ?>
            <div class="hero-actions download-secondary-actions">
                <a class="button-secondary" href="/contact">Need Help Installing?</a>
            </div>
            <div class="download-pills" aria-label="Download highlights">
                <span>Android APK</span>
                <span>Official VigourTech Link</span>
                <span>Direct Install</span>
            </div>
        </div>
        <div class="download-showcase reveal reveal-delay" aria-hidden="true">
            <div class="download-orbit">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="phone-frame phone-frame-large">
                <div class="phone-speaker"></div>
                <div class="phone-screen">
                    <span class="app-badge">NT</span>
                    <strong>Nearest Technician</strong>
                    <small>Service request support</small>
                    <div class="request-preview">
                        <span>Request received</span>
                        <strong>Technician matching</strong>
                    </div>
                    <div class="signal-lines">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <span class="eyebrow">Install Steps</span>
            <h2>How to install the APK safely.</h2>
            <ul class="list">
                <li>Tap Download APK on the Android device where you want to install the app.</li>
                <li>Open the downloaded APK file from the browser or file manager.</li>
                <li>If Android asks for permission, allow installation only from the trusted app you used to download it.</li>
                <li>Launch Nearest Technician after installation and continue with your service request workflow.</li>
            </ul>
        </div>
        <div class="quote-card reveal reveal-delay">
            <span class="eyebrow">Security Note</span>
            <h2>Install only from the official VigourTech download link.</h2>
            <p>Direct APK installation can be useful, but the source matters. Use the password-protected button on this page instead of third-party copies or shared links.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
