<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Huduma za IT, Utengenezaji wa Software na Tovuti Tanzania',
    'VigourTech hutoa huduma za utengenezaji wa software, tovuti, msaada wa IT, cPanel deployment, miundombinu, na maboresho ya kidijitali kwa biashara Tanzania na nje.',
    'sw'
);

render_hero(
    'Teknolojia iliyo wazi, ya kuaminika, na tayari kukuza biashara',
    'Huduma za kisasa za IT kwa biashara zenye malengo makubwa.',
    'VigourTech hutengeneza mifumo ya biashara, husaidia shughuli za kila siku, huboresha miundombinu, na kusaidia timu kukua kwa maamuzi sahihi ya teknolojia.',
    [
        ['href' => '/sw/contact', 'label' => 'Anza Mradi', 'class' => 'button'],
        ['href' => '/sw/services', 'label' => 'Tazama Huduma', 'class' => 'button-secondary'],
    ],
    [
        ['value' => '24/7', 'label' => 'upatikanaji wa msaada wa IT'],
        ['value' => '6+', 'label' => 'maeneo ya utoaji huduma'],
        ['value' => 'Haraka', 'label' => 'utekelezaji wa tovuti'],
        ['value' => 'cPanel', 'label' => 'tayari kwa deployment'],
    ],
    'Tunachozingatia',
    'Mifumo mizuri ya kidijitali yenye msaada wa kuaminika nyuma yake.'
);
?>
<section class="section download-section">
    <div class="container">
        <div class="download-banner reveal">
            <div class="download-copy">
                <span class="eyebrow">Nearest Technician App</span>
                <h2>Pakua app ya Android kwa maombi ya technician kwa haraka.</h2>
                <p>Sakinisha Nearest Technician APK moja kwa moja kutoka VigourTech ili kuunganisha maombi ya huduma na mtiririko wa msaada wa kiufundi.</p>
                <?php render_nearest_technician_download_form('sw'); ?>
                <div class="hero-actions download-secondary-actions">
                    <a class="button-secondary" href="/sw/nearest-technician">Tazama Maelezo</a>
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
            <span class="eyebrow">Tunachofanya</span>
            <h2>Huduma za teknolojia zinazotatua changamoto za uendeshaji wa biashara.</h2>
            <p>Tunafanya kazi na kampuni zinazohitaji utekelezaji wa kuaminika kwenye programu, msaada wa kiufundi, tovuti, mifumo ya biashara, na shughuli za IT. Matokeo yake ni mtiririko mzuri wa kazi, uzoefu bora kwa wateja, na muda mdogo kupotea kwenye matatizo yanayoweza kuzuilika.</p>
        </div>
        <div class="card-grid">
            <article class="card reveal">
                <div class="card-icon">01</div>
                <h3>Uundaji wa Programu</h3>
                <p>Mifumo ya web, portal za wateja, dashboards, na application za biashara zinazojengwa kulingana na namna timu yako inavyofanya kazi.</p>
            </article>
            <article class="card reveal reveal-delay">
                <div class="card-icon">02</div>
                <h3>Msaada wa IT</h3>
                <p>Utatuzi wa matatizo, msaada wa mifumo, msaada kwa watumiaji, matengenezo, na ushauri wa kiufundi wakati biashara inahitaji kuendelea kufanya kazi.</p>
            </article>
            <article class="card reveal">
                <div class="card-icon">03</div>
                <h3>Miundombinu na Usalama</h3>
                <p>Usanidi wa domains, hosting, backups, udhibiti wa access, na uimarishaji wa mifumo muhimu ya biashara.</p>
            </article>
        </div>
    </div>
</section>

<section class="accent-band">
    <div class="container">
        <div class="split-grid">
            <div class="reveal">
                <span class="eyebrow">Kwa Nini VigourTech</span>
                <h2>Uwasilishaji safi, mawasiliano ya moja kwa moja, na mifumo unayoweza kuendelea kuitumia baada ya launch.</h2>
                <p>Tunaepuka ugumu usiohitajika. Kila kazi inalenga uelewa wa biashara, implementation inayoweza kutunzwa, na deployment inayofaa mazingira yako, ikiwemo cPanel hosting inapohitajika.</p>
            </div>
            <div class="card-grid">
                <div class="card reveal">
                    <h3>Utekelezaji unaoanza na biashara</h3>
                    <p>Mahitaji hubadilishwa kuwa mifumo inayofanya kazi kwa vipaumbele vilivyo wazi na scope halisi.</p>
                </div>
                <div class="card reveal reveal-delay">
                    <h3>Msaada baada ya delivery</h3>
                    <p>Tunabaki kupatikana kwa maboresho, matukio ya dharura, mafunzo, na matengenezo endelevu.</p>
                </div>
                <div class="card reveal">
                    <h3>Muonekano wa kisasa</h3>
                    <p>Tovuti za biashara hutengenezwa ziwe za kuaminika, za kisasa, na zenye uwezo wa kuleta leads.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Maeneo Muhimu</span>
            <h2>Tunajenga kwa mahitaji ya timu za kisasa.</h2>
        </div>
        <div class="metrics-grid">
            <div class="metric-strip reveal">
                <strong>Tovuti za Biashara</strong>
                <span>Tovuti zenye kuaminika, kasi, ujumbe ulio wazi, na muundo wa kupokea mawasiliano ya wateja.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>Mifumo ya Ndani</strong>
                <span>Dashboards, mtiririko wa data, na admin systems zinazopunguza kazi za mikono.</span>
            </div>
            <div class="metric-strip reveal">
                <strong>Support Operations</strong>
                <span>Msaada wa moja kwa moja kwa wafanyakazi, mifumo, na miundombinu ya biashara.</span>
            </div>
            <div class="metric-strip reveal reveal-delay">
                <strong>Ushauri wa Deployment</strong>
                <span>Hosting, backups, na release process zinazofaa mazingira ya biashara ndogo na za kati.</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="story-card reveal">
            <span class="eyebrow">Mchakato Wetu</span>
            <h2>Kutoka wazo la awali hadi launch bila kupoteza muda.</h2>
            <ul class="list">
                <li>Kuelewa biashara, vipaumbele, na changamoto za uendeshaji.</li>
                <li>Kupanga suluhisho lenye scope inayoendana na bajeti.</li>
                <li>Kusanifu na kujenga kwa kuzingatia matengenezo, ujumbe, na deployment.</li>
                <li>Kuzindua, kupima, kuandika maelekezo, na kutoa msaada baada ya makabidhiano.</li>
            </ul>
        </div>
        <div class="quote-card reveal reveal-delay">
            <span class="eyebrow">Unahitaji pa kuanzia?</span>
            <h2>Tunaweza kusaidia kama unahitaji tovuti, custom software, au msaada wa kila siku wa IT.</h2>
            <p>Baadhi ya wateja huanza na tovuti ya kampuni. Wengine huhitaji support desk, admin tools, hosting setup, business email, au kusafisha mifumo iliyopo. Kazi inaweza kuwa ndogo au kukua kuwa roadmap kubwa ya kidijitali.</p>
            <a class="button" href="/sw/contact">Eleza Mahitaji Yako</a>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
