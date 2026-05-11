<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Masharti ya Huduma kwa Tovuti, Apps na Software',
    'Soma masharti ya VigourTech kwa tovuti, apps, platforms, software services, na kazi za wateja.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Masharti ya Huduma</span>
        <h1>Masharti ya kutumia huduma za VigourTech.</h1>
        <p class="page-intro">Masharti haya yanahusu matumizi ya tovuti ya VigourTech, apps, software platforms, support channels, na huduma za kidijitali isipokuwa kama makubaliano mengine ya maandishi yanasema tofauti.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Kukubali na ustahiki</h2>
            <p>Kwa kutumia tovuti, app, kutuma form, kuomba support, au kutumia platform ya VigourTech, unakubali masharti haya na masharti yoyote ya project, app, au product husika.</p>
            <p>Unapaswa kutoa taarifa sahihi, kulinda account credentials, na kutumia huduma zetu kwa shughuli halali pekee.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Apps na platforms</h2>
            <p>Apps na software platforms zinaweza kuhitaji accounts, internet, devices zinazooana, third-party services, updates, permissions, au store-provider terms. Baadhi ya features zinaweza kubadilika kadri products zinavyoboreshwa.</p>
            <p>Hairuhusiwi kutumia vibaya, reverse engineer, kuvuruga, overload, kunakili, kuuza tena, au kuingia kwenye app, platform, system, au data bila ruhusa.</p>
        </div>
        <div class="story-card reveal">
            <h2>Miradi ya wateja</h2>
            <p>Scope, bei, timelines, deliverables, acceptance, support, intellectual property, hosting, maintenance, na warranties huongozwa na proposal, statement of work, invoice, au signed agreement husika.</p>
            <p>Isipokuwa imekubaliwa kwa maandishi, estimates si final commitments mpaka scope, dependencies, approvals, na commercial terms zithibitishwe.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Content na ownership</h2>
            <p>Website content, branding, code, designs, documentation, na service materials ni mali ya VigourTech au licensors wetu isipokuwa client agreement imehamisha haki maalum.</p>
            <p>Unaendelea kumiliki content unayotupa, lakini unatuwezesha kuihost, kuichakata, kuisupport, kuitroubleshoot, na kutoa huduma uliyoomba.</p>
        </div>
        <div class="story-card reveal">
            <h2>Upatikanaji na risk</h2>
            <p>Tunajitahidi kutoa huduma za kuaminika, lakini websites, apps, hosting, networks, APIs, payment systems, na third-party platforms zinaweza kupata downtime, interruptions, errors, au security events.</p>
            <p>Huduma hutolewa kwa ujuzi na uangalifu wa kawaida, lakini hakuna website, app, au digital system inayoweza kuhakikishwa kuwa bila interruption, bila errors, au kufaa kila use case.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Malipo na suspension</h2>
            <p>Pale fees zinapotumika, payment terms hufafanuliwa kwenye invoice, proposal, contract, au subscription arrangement. Malipo kuchelewa au kushindikana yanaweza kusababisha kuchelewa kwa delivery, suspension, au termination.</p>
            <p>Unawajibika kukagua invoices, subscription details, hosting renewals, app-store charges, na gharama za third-party services zinazohusiana na project au account yako.</p>
        </div>
        <div class="story-card reveal">
            <h2>Kikomo cha liability</h2>
            <p>Kwa kiwango cha juu kinachoruhusiwa na sheria, VigourTech haiwajibiki kwa indirect, incidental, special, consequential, punitive, au loss-of-profit damages zinazotokana na matumizi ya tovuti, apps, platforms, au huduma.</p>
            <p>Hakuna sehemu ya masharti haya inayopunguza liability ambayo haiwezi kupunguzwa kisheria.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Mawasiliano na updates</h2>
            <p>Maswali kuhusu masharti haya yanaweza kutumwa kwa <a href="mailto:<?= htmlspecialchars($site['email']) ?>"><?= htmlspecialchars($site['email']) ?></a> au kwa simu <a href="tel:<?= htmlspecialchars(str_replace(' ', '', $site['phone'])) ?>"><?= htmlspecialchars($site['phone']) ?></a>.</p>
            <p>Tunaweza kusasisha masharti haya kadri tovuti, apps, platforms, huduma, au mahitaji ya kisheria yanavyobadilika. Kuendelea kutumia huduma baada ya updates kunamaanisha umekubali masharti yaliyorekebishwa.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
