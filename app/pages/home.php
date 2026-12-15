<section class="hero motion-section" aria-labelledby="home-heading">
    <div class="container hero-layout">
        <div class="hero-copy">
            <p class="eyebrow">Website development &amp; IT support</p>
            <h1 id="home-heading">Technology Solutions That <span>Move Your Business Forward.</span></h1>
            <p>Empowering businesses and individuals through professional website development and reliable computer and IT support.</p>
            <div class="actions">
                <a class="button button-primary" href="<?= e(pageUrl('services')) ?>">Explore Our Services <?php icon('arrow'); ?></a>
                <a class="button button-outline" href="<?= e(pageUrl('contact')) ?>#inquiry">Request a Quote</a>
            </div>
        </div>
        <div class="hero-visual">
            <img src="<?= e(site('assets/glass-workstation.webp')) ?>" width="1200" height="900" alt="" fetchpriority="high">
        </div>
    </div>
</section>
<nav class="home-index" aria-label="Homepage sections">
    <div class="container home-index-inner">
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
            <div><p class="eyebrow">Our Services</p><h2 id="services-heading">Build online. Work reliably.</h2></div>
            <p>Build your presence online or get the computers you rely on working properly.</p>
        </div>
        <div class="service-grid"><?php foreach ($services as $key => $item) require dirname(__DIR__) . '/partials/service-card.php'; ?></div>
    </div>
</section>
<section class="section advantage-section motion-section" id="home-advantages" aria-labelledby="advantages-heading">
    <div class="container advantage-layout">
        <div class="section-heading"><p class="eyebrow">Working with CCJNKR</p><h2 id="advantages-heading">Why Choose Us?</h2><p>Get clear answers, practical recommendations, and a solution shaped around your needs.</p></div>
        <dl class="advantage-list">
            <?php foreach (ADVANTAGES as $name => $description): ?>
                <div><dt><span class="check-icon"><?php icon('check'); ?></span><?= e($name) ?></dt><dd><?= e($description) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>
<section class="section home-portfolio motion-section" id="home-projects" aria-labelledby="projects-heading">
    <div class="container">
        <div class="section-heading split"><h2 id="projects-heading">Completed Projects</h2><a class="link-arrow" href="<?= e(pageUrl('projects')) ?>">View Completed Work <?php icon('arrow'); ?></a></div>
        <?php $featured = array_slice(array_filter($projects, static fn(array $item): bool => $item['featured'] && !$item['is_sample']), 0, 3); ?>
        <?php if ($featured): ?><div class="project-grid featured-projects"><?php foreach ($featured as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php else: ?><p>Completed work will be shared here as it becomes available.</p><?php endif; ?>
    </div>
</section>
<section class="section home-samples motion-section" id="home-samples" aria-labelledby="samples-heading">
    <div class="container">
        <div class="section-heading split"><div><h2 id="samples-heading">Sample Projects</h2><p>Explore concepts we can build for your business.</p></div><a class="link-arrow" href="<?= e(pageUrl('sample-projects')) ?>">View All Samples <?php icon('arrow'); ?></a></div>
        <?php $featuredSamples = array_slice(array_reverse(array_filter($projects, static fn(array $item): bool => $item['featured'] && $item['is_sample'])), 0, 3); ?>
        <?php if ($featuredSamples): ?><div class="project-grid"><?php foreach ($featuredSamples as $item) require dirname(__DIR__) . '/partials/project-card.php'; ?></div>
        <?php else: ?><p>Sample concepts will be shared here.</p><?php endif; ?>
    </div>
</section>
<section class="section home-founders motion-section" id="home-founders" aria-labelledby="founders-heading">
    <div class="container founder-layout">
        <div class="section-heading"><h2 id="founders-heading">Meet Our Founders</h2><p>Get to know the six people behind CCJNKR IT Solutions.</p><a class="link-arrow" href="<?= e(pageUrl('organization')) ?>">Our Organization <?php icon('arrow'); ?></a></div>
        <?php require dirname(__DIR__) . '/partials/founders.php'; ?>
    </div>
</section>
<section class="section home-process motion-section" id="home-process" aria-labelledby="process-heading">
    <div class="container"><div class="section-heading"><h2 id="process-heading">How We Work</h2><p>From your first inquiry through testing and delivery.</p></div>
        <ol class="process">
            <?php $step = 0; foreach (PROCESS as $name => $description): ?>
                <li><span aria-hidden="true"><?= ++$step ?></span><h3><?= e($name) ?></h3><p><?= e($description) ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php require dirname(__DIR__) . '/partials/contact-cta.php'; ?>
