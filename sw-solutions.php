<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Suluhisho za Software, Tovuti na IT Support',
    'Angalia namna VigourTech hupanga utekelezaji kupitia discovery, design, development, deployment, na IT support endelevu.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Suluhisho</span>
        <h1>Utekelezaji uliopangwa kwa software, tovuti, na IT ya biashara.</h1>
        <p class="page-intro">Tunapanga kazi za kiufundi katika hatua zilizo wazi ili biashara ielewe kinachojengwa, namna kitakavyozinduliwa, na jinsi support itaendelea baada ya hapo.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="metrics-grid">
            <div class="metric-strip reveal">
                <strong>1. Discovery</strong>
                <span>Kufafanua malengo, watumiaji, vikwazo, na changamoto za mchakato uliopo.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>2. Solution Design</strong>
                <span>Kupanga structure ya tovuti, workflow, integrations, na njia ya deployment.</span>
            </div>
            <div class="metric-strip reveal">
                <strong>3. Build & Test</strong>
                <span>Kujenga kwa kuzingatia responsiveness, uwazi, na uwezo wa kutunzwa.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>4. Launch & Support</strong>
                <span>Kudeploy, kufuatilia, kuboresha, na kuhakikisha mfumo unaendelea kuwa wa kuaminika.</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <h2>Inafaa kwa taasisi zinazokua</h2>
            <p>VigourTech inafaa kwa biashara zinazohitaji muonekano bora kwa umma, support ya michakato ya ndani, au uendeshaji wa kiufundi wa kila siku unaotegemeka zaidi.</p>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Njia rahisi za ushirikiano</h2>
            <p>Miradi inaweza kutekelezwa kama kazi moja, maboresho ya hatua kwa hatua, au mpango wa support endelevu kulingana na mahitaji na bajeti ya biashara.</p>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
