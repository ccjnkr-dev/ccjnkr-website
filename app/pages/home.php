<section class="hero motion-section" aria-labelledby="home-heading">
    <div class="container hero-layout">
        <div class="hero-copy">
            <h1 id="home-heading">Website development <span>and IT support</span></h1>
            <p>We build websites, online stores and booking systems, and troubleshoot computers for businesses and individuals.</p>
            <div class="actions">
                <a class="button button-primary hero-quote" href="<?= e(pageUrl('contact')) ?>#inquiry" data-magnetic-button><span>Request a Quote <?php arrowRelay(); ?></span></a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-frame">
                <img src="<?= e(assetUrl('hero-workbench.webp')) ?>" alt="Illustration of a website on a laptop beside an open desktop computer" width="1440" height="900" fetchpriority="high">
            </div>
            <div class="hero-brand-motion">
                <video aria-hidden="true" muted loop playsinline preload="none" poster="<?= e(assetUrl('hero-video-poster.webp')) ?>">
                    <source src="<?= e(assetUrl('hero-video.mp4')) ?>" type="video/mp4">
                </video>
                <button class="hero-playback" type="button" hidden>Pause animation</button>
            </div>
        </div>
    </div>
</section>
<nav class="home-index" aria-label="Homepage sections">
    <div class="container home-index-inner">
        <span class="home-index-indicator" aria-hidden="true" hidden></span>
        <ul>
            <li><a href="#home-services">Services</a></li>
            <li><a href="#home-advantages">Why CCJNKR</a></li>
            <li><a href="#home-projects">Projects</a></li>
            <li><a href="#home-samples">Sample Projects</a></li>
            <li><a href="#home-founders">Founders</a></li>
            <li><a href="#home-process">Our Process</a></li>
            <li><a href="#home-contact">Get in Touch</a></li>
        </ul>
    </div>
</nav>
<section class="section home-services motion-section" id="home-services" aria-labelledby="services-heading">
    <div class="container">
        <div class="section-heading split">
            <h2 id="services-heading">Our Services</h2>
        </div>
        <div class="service-grid"><?php foreach ($services as $key => $item) require dirname(__DIR__) . '/partials/service-card.php'; ?></div>
    </div>
</section>
<section class="section advantage-section motion-section" id="home-advantages" aria-labelledby="advantages-heading">
    <div class="container advantage-layout">
        <div class="section-heading"><h2 id="advantages-heading">Working with CCJNKR</h2></div>
        <dl class="advantage-list">
            <?php foreach (ADVANTAGES as $name => $description): ?>
                <div><dt><span class="check-icon"><?php icon('check'); ?></span><?= e($name) ?></dt><dd><?= e($description) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
<section class="section home-portfolio motion-section" id="home-projects" aria-labelledby="projects-heading">
    <div class="container">
        <div class="section-heading split"><h2 id="projects-heading">Completed Projects</h2><a class="link-arrow" href="<?= e(pageUrl('projects')) ?>">View Completed Work <?php arrowRelay(); ?></a></div>
        <?php $featured = array_slice(array_filter($projects, static fn(array $item): bool => $item['featured'] && !$item['is_sample']), 0, 3); ?>
        <?php if ($featured): ?><div class="project-grid featured-projects"><?php foreach ($featured as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php else: ?><p class="portfolio-empty">No completed projects listed yet. <a href="<?= e(pageUrl('sample-projects')) ?>">Browse our sample projects.</a></p><?php endif; ?>
    </div>
</section>
<section class="section home-samples motion-section" id="home-samples" aria-labelledby="samples-heading">
    <div class="container">
        <div class="section-heading split"><h2 id="samples-heading">Sample Projects</h2><a class="link-arrow" href="<?= e(pageUrl('sample-projects')) ?>">View All Samples <?php arrowRelay(); ?></a></div>
        <?php $featuredSamples = array_slice(array_reverse(array_filter($projects, static fn(array $item): bool => $item['featured'] && $item['is_sample'])), 0, 3); ?>
        <?php if ($featuredSamples): ?><div class="project-grid featured-projects"><?php foreach ($featuredSamples as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php else: ?><p>No sample projects listed yet.</p><?php endif; ?>
    </div>
</section>
<section class="section home-founders motion-section" id="home-founders" aria-labelledby="founders-heading">
    <div class="container founder-layout">
        <div class="section-heading"><h2 id="founders-heading">Meet Our Founders</h2><a class="link-arrow" href="<?= e(pageUrl('organization')) ?>">Our Organization <?php arrowRelay(); ?></a></div>
        <?php require dirname(__DIR__) . '/partials/founders.php'; ?>
    </div>
</section>
<section class="section home-process motion-section" id="home-process" aria-labelledby="process-heading">
    <div class="container"><div class="section-heading"><h2 id="process-heading">How We Work</h2></div>
        <ol class="process">
            <?php $step = 0; foreach (PROCESS as $name => $description): ?>
                <li><span aria-hidden="true"><?= ++$step ?></span><h3><?= e($name) ?></h3><p><?= e($description) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php require dirname(__DIR__) . '/partials/contact-cta.php'; ?>
