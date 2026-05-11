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
        $errors[] = 'Jina linahitajika.';
    }
    if ($form['email'] === '' || !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Barua pepe sahihi inahitajika.';
    }
    if ($form['message'] === '') {
        $errors[] = 'Tafadhali eleza kwa kifupi mahitaji yako.';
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
            $errors[] = 'Ujumbe haukuweza kutumwa kutoka kwenye server hii. Kama cPanel server hairuhusu PHP mail(), unganisha form hii na SMTP kabla ya matumizi ya production.';
        }
    }
}

render_header(
    $site,
    'Wasiliana na VigourTech kwa IT na Software',
    'Wasiliana na VigourTech kwa software development, IT support, website delivery, na ushauri wa teknolojia ya biashara.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Mawasiliano</span>
        <h1>Tuambie unachohitaji kujenga, kurekebisha, au kuboresha.</h1>
        <p class="page-intro">Wasiliana nasi kwa tovuti, custom software, IT support, msaada wa miundombinu, au majadiliano ya maboresho ya kidijitali.</p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="contact-card reveal">
            <h2>Anza mazungumzo</h2>
            <p>Tunaweza kupanga scope ya mradi mpya, kukagua platform iliyopo, au kusaidia kuimarisha shughuli za sasa.</p>
            <div class="contact-points">
                <div class="contact-point">
                    <strong>Email</strong>
                    <p><a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a></p>
                </div>
                <div class="contact-point">
                    <strong>Simu</strong>
                    <p><a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a></p>
                </div>
                <div class="contact-point">
                    <strong>Tunachoshughulikia</strong>
                    <p>Software builds, IT assistance, website delivery, deployment help, na technical advisory support.</p>
                </div>
            </div>
        </div>
        <div class="contact-card reveal reveal-delay">
            <h2>Omba consultation</h2>
            <?php if ($status === 'success'): ?>
                <div class="form-alert success">Ujumbe wako umetumwa. Tutakujibu haraka iwezekanavyo.</div>
            <?php endif; ?>
            <?php if ($errors !== []): ?>
                <div class="form-alert error"><?= htmlspecialchars(implode(' ', $errors)) ?></div>
            <?php endif; ?>
            <form method="post" action="/sw/contact">
                <div class="field-row">
                    <label>
                        Jina Kamili
                        <input type="text" name="name" value="<?= htmlspecialchars($form['name']) ?>" required>
                    </label>
                    <label>
                        Barua Pepe
                        <input type="email" name="email" value="<?= htmlspecialchars($form['email']) ?>" required>
                    </label>
                </div>
                <div class="field-row">
                    <label>
                        Kampuni
                        <input type="text" name="company" value="<?= htmlspecialchars($form['company']) ?>">
                    </label>
                    <label>
                        Huduma Unayohitaji
                        <select name="service">
                            <option value="">Chagua huduma</option>
                            <option value="Software Development"<?= $form['service'] === 'Software Development' ? ' selected' : '' ?>>Software Development</option>
                            <option value="Website Design & Development"<?= $form['service'] === 'Website Design & Development' ? ' selected' : '' ?>>Website Design & Development</option>
                            <option value="IT Assistance"<?= $form['service'] === 'IT Assistance' ? ' selected' : '' ?>>IT Assistance</option>
                            <option value="Hosting & Deployment"<?= $form['service'] === 'Hosting & Deployment' ? ' selected' : '' ?>>Hosting & Deployment</option>
                            <option value="Consulting"<?= $form['service'] === 'Consulting' ? ' selected' : '' ?>>Consulting</option>
                        </select>
                    </label>
                </div>
                <label>
                    Maelezo ya Mradi
                    <textarea name="message" required><?= htmlspecialchars($form['message']) ?></textarea>
                </label>
                <div class="note">Kama cPanel server hairuhusu PHP <code>mail()</code>, unganisha form hii na SMTP kabla ya matumizi ya production.</div>
                <button class="button" type="submit">Tuma Ujumbe</button>
            </form>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
