<?php require __DIR__ . '/head.php'; ?>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header site-header-public">
    <div class="container nav-inner">
        <a class="brand" href="<?= e(pageUrl()) ?>">
            <picture>
                <source type="image/webp" media="(prefers-reduced-motion: no-preference)" srcset="<?= e(assetUrl('brand-loop.webp')) ?>">
                <img src="<?= e(assetUrl('brand-mark.png')) ?>" alt="CCJNKR IT Solutions" width="576" height="216">
            </picture>
        </a>
        <button class="menu-button" type="button" aria-expanded="false" aria-controls="navigation" hidden><?php icon('menu'); ?> Menu</button>
        <nav class="navigation" id="navigation" aria-label="Main navigation">
            <a href="<?= e(pageUrl()) ?>" <?= $page === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
            <a href="<?= e(pageUrl('services')) ?>" <?= in_array($page, ['services', 'service'], true) ? 'aria-current="page"' : '' ?>>Services</a>
            <a href="<?= e(pageUrl('projects')) ?>" <?= in_array($page, ['projects', 'sample-projects', 'project'], true) ? 'aria-current="page"' : '' ?>>Projects</a>
            <div class="nav-about">
                <button type="button" class="about-toggle<?= in_array($page, ['about', 'organization'], true) ? ' section-current' : '' ?>" aria-expanded="false" aria-controls="about-menu" hidden>About Us <span aria-hidden="true"></span></button>
                <div class="about-menu" id="about-menu">
                    <a href="<?= e(pageUrl('about')) ?>" <?= $page === 'about' ? 'aria-current="page"' : '' ?>>
                        <span><strong>About Us</strong><small>Our company and what we stand for</small></span><?php icon('arrow'); ?>
                    </a>
                    <a href="<?= e(pageUrl('organization')) ?>" <?= $page === 'organization' ? 'aria-current="page"' : '' ?>>
                        <span><strong>Our Organization</strong><small>Meet the six founders</small></span><?php icon('arrow'); ?>
                    </a>
                </div>
            </div>
            <a href="<?= e(pageUrl('contact')) ?>" <?= $page === 'contact' ? 'aria-current="page"' : '' ?>>Contact</a>
            <a class="button button-primary nav-quote" href="<?= e(pageUrl('contact')) ?>#inquiry">Request a Quote <?php icon('arrow'); ?></a>
        </nav>
    </div>
</header>
<main id="main" class="public-page <?= $page === 'home' ? 'home-page' : 'inner-page' ?>" data-page="<?= e($page) ?>">
