<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

$status = null;
$errors = [];
$form = [
    'name' => '',
    'email' => '',
    'company' => '',
    'service' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $key => $value) {
        $form[$key] = trim((string) ($_POST[$key] ?? ''));
    }

    if ($form['name'] === '') {
        $errors[] = 'Name is required.';
    }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required.';
    }
    if ($form['message'] === '') {
        $errors[] = 'Please include a short description of your needs.';
    }

    if ($errors === []) {
        $subject = 'New enquiry from VigourTech website';
        $body = "Name: {$form['name']}\n"
            . "Email: {$form['email']}\n"
            . "Company: {$form['company']}\n"
            . "Service: {$form['service']}\n\n"
            . "Message:\n{$form['message']}\n";
        $headers = [
            'From: ' . $site['email'],
            'Reply-To: ' . $form['email'],
            'Content-Type: text/plain; charset=UTF-8',
        ];

        $sent = @mail('support@vigourtech.net', $subject, $body, implode("\r\n", $headers));
        $status = $sent ? 'success' : 'error';

        if ($sent) {
            $form = array_map(static fn (): string => '', $form);
        } else {
            $errors[] = 'The message could not be sent from this server. If your cPanel server does not allow PHP mail(), connect this form to SMTP before production use.';
        }
    }
}

render_header(
    $site,
    'Contact VigourTech for IT Services and Software Development',
    'Contact VigourTech for software development, IT support, website design, cPanel deployment, infrastructure help, and business technology consulting.'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Contact</span>
        <h1>Tell us what you need built, fixed, or improved.</h1>
        <p class="page-intro">Reach out for website delivery, custom software, IT support, infrastructure help, or a broader digital improvement discussion.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-card reveal">
            <h2>Start the conversation</h2>
            <p>We can scope a new project, review an existing platform, or help stabilize current operations.</p>
            <div class="contact-points">
                <div class="contact-point">
                    <strong>Email</strong>
                    <p><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></p>
                </div>
                <div class="contact-point">
                    <strong>Phone</strong>
                    <p><a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a></p>
                </div>
                <div class="contact-point">
                    <strong>Coverage</strong>
                    <p>Software builds, IT assistance, website delivery, deployment help, and technical advisory support.</p>
                </div>
            </div>
        </div>
        <div class="contact-card reveal reveal-delay">
            <h2>Request a consultation</h2>
            <?php if ($status === 'success'): ?>
                <div class="form-alert success">Your message was sent successfully. We will respond as soon as possible.</div>
            <?php endif; ?>
            <?php if ($errors !== []): ?>
                <div class="form-alert error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
            <?php endif; ?>
            <form method="post" action="/contact">
                <div class="field-row">
                    <label>
                        Full Name
                        <input type="text" name="name" value="<?= htmlspecialchars($form['name']) ?>" required>
                    </label>
                    <label>
                        Email Address
                        <input type="email" name="email" value="<?= htmlspecialchars($form['email']) ?>" required>
                    </label>
                </div>
                <div class="field-row">
                    <label>
                        Company
                        <input type="text" name="company" value="<?= htmlspecialchars($form['company']) ?>">
                    </label>
                    <label>
                        Service Needed
                        <select name="service">
                            <option value="">Select a service</option>
                            <option value="Software Development"<?= $form['service'] === 'Software Development' ? ' selected' : '' ?>>Software Development</option>
                            <option value="Website Design & Development"<?= $form['service'] === 'Website Design & Development' ? ' selected' : '' ?>>Website Design & Development</option>
                            <option value="IT Assistance"<?= $form['service'] === 'IT Assistance' ? ' selected' : '' ?>>IT Assistance</option>
                            <option value="Hosting & Deployment"<?= $form['service'] === 'Hosting & Deployment' ? ' selected' : '' ?>>Hosting & Deployment</option>
                            <option value="Consulting"<?= $form['service'] === 'Consulting' ? ' selected' : '' ?>>Consulting</option>
                        </select>
                    </label>
                </div>
                <label>
                    Project Details
                    <textarea name="message" required><?= htmlspecialchars($form['message']) ?></textarea>
                </label>
                <div class="note">If your cPanel server does not allow PHP <code>mail()</code>, connect this form to SMTP before production use.</div>
                <button class="button" type="submit">Send Enquiry</button>
            </form>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
