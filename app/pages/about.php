<?php $intro = 'We develop websites and provide computer support for small businesses and individuals.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container about-introduction">
        <div class="section-heading"><h2>Company Background</h2><p>Six people founded CCJNKR IT Solutions. We work on business websites, online stores and custom systems, as well as everyday computer hardware and software problems.</p></div>
        <img class="detail-image" width="1200" height="800" src="<?= e(site('assets/web-development.webp')) ?>" alt="A website displayed on a laptop and phone" loading="lazy">
    </div>
</section>
<section class="section section-light motion-section">
    <div class="container about-principles">
        <article class="panel"><h2>Our Mission</h2><p>Help clients run their businesses online and keep their computers working, with clear advice on their technology options.</p></article>
        <article class="panel"><h2>Our Vision</h2><p>Become a company that small businesses and individuals can turn to for website development and computer support.</p></article>
        <article class="panel"><h2>Company Objectives</h2><ul><li>Build websites and systems that meet each client’s requirements.</li><li>Diagnose and resolve computer issues with clear explanations.</li><li>Set expectations for scope, cost, and delivery before work starts.</li></ul></article>
        <article class="panel"><h2>Company Goals</h2><ul><li>Help more small businesses establish an online presence.</li><li>Help clients maintain and improve their computer equipment.</li><li>Use client feedback to improve our services.</li></ul></article>
    </div>
</section>
<section class="section motion-section">
    <div class="container advantage-layout">
        <div class="section-heading"><h2>Core Values</h2></div>
        <dl class="advantage-list">
            <div><dt>Integrity</dt><dd>Be clear about what we can do and what it will cost.</dd></div>
            <div><dt>Reliability</dt><dd>Keep our commitments and test our work before delivery.</dd></div>
            <div><dt>Customer Focus</dt><dd>Ask about each client’s needs before recommending website features or computer upgrades.</dd></div>
            <div><dt>Continuous Learning</dt><dd>Keep learning about the tools and technologies our clients use.</dd></div>
        </dl>
    </div>
</section>
<section class="section section-light motion-section">
    <div class="container founder-layout">
        <div class="section-heading"><h2>Meet Our Founders</h2><a class="link-arrow" href="<?= e(pageUrl('organization')) ?>">View Our Organization <?php icon('arrow'); ?></a></div>
        <?php require dirname(__DIR__) . '/partials/founders.php'; ?>
    </div>
</section>
