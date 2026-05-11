<?php

declare(strict_types=1);

require __DIR__ . '/includes/site.php';

render_header(
    $site,
    'Kuhusu VigourTech Kampuni ya IT na Software',
    'Jifunze kuhusu VigourTech, kampuni ya huduma za IT na uundaji wa programu inayolenga utekelezaji wa vitendo na msaada wa kuaminika.',
    'sw'
);
?>
<section class="page-hero">
    <div class="container reveal">
        <span class="eyebrow">Kuhusu Sisi</span>
        <h1>Teknolojia ya vitendo, inayotekelezwa kwa nidhamu.</h1>
        <p class="page-intro">VigourTech husaidia biashara kupitia uundaji wa programu, msaada wa IT, usanidi wa miundombinu, na utekelezaji wa kidijitali. Tunazingatia uwazi, kasi, na matokeo ya kuaminika.</p>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div class="reveal">
            <h2>Tunachosimamia</h2>
            <p>Biashara hazinufaiki na mifumo migumu isiyoweza kutunzwa. Kazi yetu inalenga kutengeneza teknolojia rahisi kutumia, inayolingana na uendeshaji, na inayoweza kuhostiwa na kusaidiwa kwa uhalisia.</p>
            <ul class="list">
                <li>Implementation safi zenye thamani ya biashara kwenye kila kipengele kikubwa.</li>
                <li>Mawasiliano ya haraka na usimamizi wa scope ulio wazi.</li>
                <li>Architecture inayoweza kusaidiwa kulingana na hosting na uwezo wa uendeshaji.</li>
            </ul>
        </div>
        <div class="story-card reveal reveal-delay">
            <h2>Namna tunavyofanya kazi</h2>
            <p>Tunaanza kwa kuelewa hitaji halisi, kisha tunalioanisha na kiwango sahihi cha design, development, na IT support. Inaweza kuwa tovuti ya haraka ya kampuni, internal portal, au ushirikiano wa muda mrefu wa miundombinu na msaada.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Maadili Yetu</span>
            <h2>Viwango vinavyoongoza utoaji wetu wa huduma.</h2>
        </div>
        <div class="card-grid">
            <article class="card reveal">
                <h3>Uwazi</h3>
                <p>Tunarahisisha maamuzi kupitia mawasiliano ya moja kwa moja, ushauri unaoeleweka, na mipango makini.</p>
            </article>
            <article class="card reveal reveal-delay">
                <h3>Uaminifu</h3>
                <p>Mifumo inapaswa kuwa thabiti, taarifa ziwe sahihi, na msaada upatikane wakati biashara inautegemea.</p>
            </article>
            <article class="card reveal">
                <h3>Ubora</h3>
                <p>Kazi ya kisasa ya kidijitali inapaswa kuonekana vizuri bila kuwa ngumu kupita kiasi au kusumbua kuitunza.</p>
            </article>
        </div>
    </div>
</section>
<?php render_footer($site); ?>
