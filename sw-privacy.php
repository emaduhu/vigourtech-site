<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Sera ya Faragha kwa Tovuti, Apps na Software',
    'Soma sera ya faragha ya VigourTech kwa tovuti, mobile apps, software platforms, na mawasiliano ya wateja.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Sera ya Faragha</span>
        <h1>Jinsi VigourTech inavyoshughulikia taarifa binafsi.</h1>
        <p class="page-intro">Sera hii inaeleza jinsi VigourTech hukusanya, hutumia, huhifadhi, na kulinda taarifa kwenye tovuti, apps, software platforms, support channels, na huduma za wateja.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Taarifa tunazokusanya</h2>
            <p>Tunaweza kukusanya mawasiliano, account details, taarifa za kampuni, billing au project information, ujumbe unaotutumia, na technical information kama device type, browser, IP address, logs, na usage activity.</p>
            <p>Kwa apps na software platforms, tunaweza pia kuchakata profile information, preferences, uploaded content, support requests, diagnostics, na service activity inayohitajika kuendesha product.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Jinsi tunavyotumia taarifa</h2>
            <p>Tunatumia taarifa kujibu enquiries, kutoa huduma, kuendesha apps na platforms, kutoa support, kulinda mifumo, kuboresha performance, kusimamia miradi, kutimiza wajibu wa kisheria, na kuwasiliana kuhusu huduma husika.</p>
            <p>Hatuuzi taarifa binafsi. Tunashare taarifa pale tu inapohitajika na service providers, hosting partners, payment processors, analytics tools, legal advisers, au mamlaka husika.</p>
        </div>
        <div class="story-card reveal">
            <h2>Apps na product data</h2>
            <p>VigourTech inapotoa au kusimamia app kwa mteja, data handling inaweza pia kuongozwa na makubaliano ya mteja, app-specific notices, store listing disclosures, au product settings.</p>
            <p>Watumiaji hawapaswi kutuma sensitive personal data isipokuwa app au huduma imeiomba wazi na kutoa sababu sahihi ya kuikusanya.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Usalama na retention</h2>
            <p>Tunatumia hatua za kiutawala, kiufundi, na kiutendaji kulinda taarifa dhidi ya access isiyoruhusiwa, misuse, loss, na alteration.</p>
            <p>Tunahifadhi taarifa kwa muda unaohitajika kwa service delivery, support, records, legal compliance, dispute resolution, na legitimate business purposes.</p>
        </div>
        <div class="story-card reveal">
            <h2>Chaguo zako</h2>
            <p>Unaweza kuomba access, correction, deletion, restriction, au export ya taarifa zako binafsi pale sheria husika inaporuhusu. Pia unaweza kujitoa kwenye non-essential communications.</p>
            <p>Baadhi ya taarifa zinaweza kubaki pale zinapohitajika kwa usalama, sheria, uhasibu, mikataba, au service continuity.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Wasiliana nasi</h2>
            <p>Kwa maswali ya faragha, data requests, au app privacy support, wasiliana na VigourTech kupitia <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a> au <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>.</p>
            <p>Tunaweza kusasisha sera hii kadri huduma, apps, mahitaji ya kisheria, au namna tunavyofanya kazi vinavyobadilika.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
