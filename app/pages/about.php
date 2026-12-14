<?php $intro = 'CCJNKR IT Solutions helps small businesses and individuals build a presence online and get practical support for their computers.'; require dirname(__DIR__) . '/partials/page-intro.php'; ?>
<section class="section motion-section">
    <div class="container about-introduction">
        <div class="section-heading"><h2>Company Background</h2><p>CCJNKR IT Solutions is an information technology service company founded by six people. Our work focuses on website development and computer and IT support, from planning business websites and custom systems to resolving everyday hardware and software issues.</p></div>
        <img class="detail-image" width="1200" height="800" src="<?= e(site('assets/web-development.webp')) ?>" alt="A website displayed on a laptop and phone" loading="lazy">
    </div>
</section>
<section class="section section-light motion-section">
    <div class="container about-principles">
        <article class="panel"><h2>Our Mission</h2><p>Provide practical website development and computer support that help clients work more effectively and make informed technology decisions.</p></article>
        <article class="panel"><h2>Our Vision</h2><p>Become a trusted technology partner for small businesses and individuals who need dependable, approachable IT services.</p></article>
        <article class="panel"><h2>Company Objectives</h2><ul><li>Build websites and systems around each client’s requirements.</li><li>Diagnose and resolve computer issues with clear explanations.</li><li>Set expectations for scope, cost, and delivery before work starts.</li></ul></article>
        <article class="panel"><h2>Company Goals</h2><ul><li>Help more small businesses establish an online presence.</li><li>Help individuals and businesses get more out of the equipment they use.</li><li>Improve delivery by incorporating client feedback.</li></ul></article>
    </div>
</section>
<section class="section motion-section">
    <div class="container advantage-layout">
        <div class="section-heading"><h2>Core Values</h2></div>
        <dl class="advantage-list">
            <div><dt>Integrity</dt><dd>Communicate clearly about what we can deliver and how much it will cost.</dd></div>
            <div><dt>Reliability</dt><dd>Follow through on agreed commitments and test work before delivery.</dd></div>
            <div><dt>Customer Focus</dt><dd>Listen to the client and choose solutions that meet the client’s needs.</dd></div>
            <div><dt>Continuous Learning</dt><dd>Improve our skills as technology and client needs change.</dd></div>
        </dl>
    </div>
</section>
<section class="section section-light motion-section">
    <div class="container founder-layout">
        <div class="section-heading"><h2>Meet Our Founders</h2><a class="link-arrow" href="<?= e(pageUrl('organization')) ?>">View Our Organization <?php icon('arrow'); ?></a></div>
        <?php require dirname(__DIR__) . '/partials/founders.php'; ?>
    </div>
</section>
